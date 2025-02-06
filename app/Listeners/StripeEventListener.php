<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Laravel\Cashier\Events\WebhookReceived;
use Illuminate\Support\Facades\Log;
use App\Models\SubscriptionPlans as Plan;
use App\Models\{User,AgencySubscription,SubscriptionTransaction,PlansAddon,SubscriptionPlans};
use Carbon\Carbon;
class StripeEventListener
{
   
    /**
     * Handle the event.
     */
    public function handle(WebhookReceived $event): void
    {
        if ($event->payload['type'] === 'invoice.payment_succeeded') {
            try{
                $lineData   = $event->payload['data']['object']['lines']['data'][0];             
                # start and end date 
                $start_date = date('Y-m-d H:i:s',$lineData['period']['start']);
                $end_date   = date('Y-m-d H:i:s',$lineData['period']['end']);
                # get plan details 
                $planData   = $lineData['plan'];
                $productId  = $planData['product'];                
                $stripeId   = $event->payload['data']['object']['customer'];
                $subType    = $planData['interval'] == 'month' ? 1 : 2;

                $plan       = Plan::where('stripe_product_id',$productId)->first();
                $user       = User::where('stripe_id',$stripeId)->first();
                
                $activeSub = AgencySubscription::where('agency_id',$user->id)
                            ->where('payment_status',1)
                            ->whereDate('end_date','>=',Carbon::today()) 
                            ->first();
                 
                if($activeSub){
                    $activeSub->tradesman_limit     = $activeSub->tradesman_limit+$plan->tradesman_limit;
                    $activeSub->job_limit           = $activeSub->job_limit+$plan->job_limit;
                    $activeSub->subscription_type   = $subType;
                    $activeSub->plan_id             = $plan->id;
                    $start_date                     = date('Y-m-d H:i:s',strtotime($activeSub->end_date.' 1 day'));
                    if($subType==1){           
                       $end_date   = date('Y-m-d H:i:s',strtotime("$start_date + 1 months")); 
                    }else{
                       $end_date   = date('Y-m-d H:i:s',strtotime("$start_date + 12 months")); 
                    }
                    $activeSub->end_date    = $end_date;
                    $activeSub->amount      = ($planData['amount']/100)+$activeSub->amount;
                    $activeSub->save();
                }else{
                    $activeSub = AgencySubscription::create([            
                        'agency_id'=>$user->id,
                        'plan_id'=>$plan->id,
                        'payment_status'=>1,          
                        'tradesman_limit'=>$plan->tradesman_limit,
                        'job_limit'=>$plan->job_limit,
                        'subscription_type'=>$subType,
                        'amount'=>($planData['amount']/100),
                        'used_job_qty'=>0,
                        'used_tradesman_qty'=>0,
                        'start_date'=>$start_date,
                        'end_date'=>$end_date,
                    ]);                   
                }
                SubscriptionTransaction::create([
                    'agency_id'=>$user->id,
                    'plan_id'=>$plan->id,
                    'subscription_id'=>$activeSub->id,
                    'transaction_id'=>$event->payload['data']['object']['charge'],
                    'additional_information'=>json_encode($event->payload),
                ]);
            }catch(\Exceptions $e){
               Log::info('Stripe payment_succeeded:', [
                    'status' => 400,
                    'body' =>$e->getMessage(),
                ]); 
            } 
        }else if ($event->payload['object'] === 'checkout.session' && $event->payload['payment_status']=='paid') {
            
        }
    }
}
