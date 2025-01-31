<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlans as Plan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{AgencySubscription,SubscriptionTransaction,PlansAddon,SubscriptionPlans};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Stripe\Stripe;
class CheckoutController extends Controller
{
    /**
     * @return View|Factory|Application
     */
    public function index(Request $request)
    {
        $addon_id =0;
         if($request->addon == 1){
           $addon_id = $request->id;
           $amount = $request->type; 
           $amount = 0;
           foreach(explode(",",$addon_id) as $id){
            $addon_plan = PlansAddon::find($id);
            $amount += $addon_plan->price;
            $plan = '';
           }
        }else{ 
            if(!$request->id){
                return redirect('subscription')->with('error', 'Please choose plan');
            }
            $plan = Plan::find($request->id);
            if(!$plan){
                return redirect('subscription')->with('error', 'Please choose valid plan');
            }
            if($request->type==1){   
                $amount     = $plan->monthly_price;
            }else{           
                $amount     = $plan->yearly_price;
            }
        }
        $user  = Auth::user();
        return view('checkout.index',
        [
            'plan'=>$plan,
            'amount'=>$amount,
            'user'=>$user,
            'addon'=>$request->addon,
            'addon_id'=>$addon_id
    ]);
    }

    /**
     * @return RedirectResponse
     * @throws ApiErrorException
     */
    public function charge(Request $request)
    {     
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'street'=>'required',
            'city'=>'required',
            'state'=>'required',
            'pincode'=>'required',
            'country'=>'required',
        ]);
        $user  = Auth::user();
        if($request->addon_id){
            $amount = $request->amount;
            $plan  = Plan::find(6);
            $plan_name = $plan->name;
        }else{   
        $plan  = Plan::find($request->plan_id);
        $plan_name = $plan->name;
            if($request->type==1){   
                $amount   = $plan->monthly_price;
            }else{           
                $amount   = $plan->yearly_price;
            }
        }
        if($user->payment_cust_id){
            $stripeId = $user->payment_cust_id;
        }else{
            $customer = \Stripe\Customer::create(array(
                'name' => $request->first_name.' '.$request->last_name,
                'description' => $plan_name,
                'email' =>$user->email,
                'source' => $request->stripeToken,
                "address" => [
                    "line1" =>$request->street,   
                    "city" =>$request->city, 
                    "postal_code" =>$request->pincode, 
                    "state" =>$request->state,
                    "country" =>$request->country, 
                ]
            ));
            $stripeId = $customer->id;
            $user->payment_cust_id = $customer->id;            
        }
        $charge = \Stripe\Charge::create(array( 
            'customer' => $stripeId, 
            'amount'   =>$amount*100, 
            'currency' => 'inr', 
            'description' =>'Subscribed plan: '.$plan_name, 
        ));
        if($charge->id && $charge->amount_captured){                         
            $start_date = date('Y-m-d H:i:s');  
            if($request->type==1){           
                $end_date   = date('Y-m-d H:i:s',strtotime("+ 1 months"));
                $amount     = $plan->monthly_price;
            }elseif($request->addon_id){
                $end_date   = date('Y-m-d H:i:s',strtotime("+ 1 day"));
                $amount = $request->amount;
            }else{
                $end_date   = date('Y-m-d H:i:s',strtotime("+ 12 months"));
                $amount     = $plan->yearly_price;
            }                         
            $activeSub = AgencySubscription::where('agency_id',$user->id)
                ->where('payment_status',1)
                ->whereDate('end_date','>=',Carbon::today()) 
                ->first();
            if($activeSub){
                if($request->addon_id){
                    $pay_plan = SubscriptionPlans::find(6);
                    foreach(explode(" ",$request->addon_id) as $addon_id){
                        $checkAddonPlan =PlansAddon::find($addon_id);
                        if($pay_plan)
                        $activeSub->plan_id     = $activeSub->plan_id;
                        if($checkAddonPlan->name == "Job posting")
                        $activeSub->job_limit = $activeSub->job_limit+1;
                    }
                    $activeSub->addon_id     = $request->addon_id;
                }else{
                    $activeSub->tradesman_limit     = $activeSub->tradesman_limit+$plan->tradesman_limit;
                    $activeSub->job_limit           = $activeSub->job_limit+$plan->job_limit;
                    $activeSub->subscription_type   = $request->type;
                    $activeSub->plan_id     = $plan->id;
                }
                $start_date         = date('Y-m-d H:i:s',strtotime($activeSub->end_date.' 1 day'));      
                if($request->type==1){           
                   $end_date   = date('Y-m-d H:i:s',strtotime("$start_date + 1 months")); 
                }else{
                   $end_date   = date('Y-m-d H:i:s',strtotime("$start_date + 12 months")); 
                }
                $activeSub->end_date    = $end_date;
                if($request->addon_id){
                    if($activeSub->end_date < Carbon::today()){
                        $cal_date = date('Y-m-d H:i:s');
                        $activeSub->end_date = date('Y-m-d H:i:s',strtotime("$cal_date + 1 day"));
                    }
                }
                $activeSub->amount      = $amount+$activeSub->amount;
                $activeSub->save();
                if($request->addon_id){
                    $pay_plan = SubscriptionPlans::find(6);
                    SubscriptionTransaction::create([
                        'agency_id'=>$user->id,
                        'plan_id'=>$pay_plan->id,
                        'subscription_id'=>$activeSub->id,
                        'transaction_id'=>$charge->id,
                        'additional_information'=>json_encode($charge),
                    ]);
                }else{
                    SubscriptionTransaction::create([
                        'agency_id'=>$user->id,
                        'plan_id'=>$plan->id,
                        'subscription_id'=>$activeSub->id,
                        'transaction_id'=>$charge->id,
                        'additional_information'=>json_encode($charge),
                    ]);
                }
            }else {  
                if($request->addon_id){
                    $job_limit = 0;
                    if($request->addon_id){
                        foreach(explode(" ",$request->addon_id) as $addon_id){
                            $checkAddonPlan =PlansAddon::find($addon_id);
                            if($checkAddonPlan->name == "Job posting")
                            $job_limit = 1;
                        }
                    }
                    $end_date   = date('Y-m-d H:i:s',strtotime("+ 1 day")); 
                    $addon_id = $request->addon_id;
                    $pay_plan = SubscriptionPlans::find(6);
                    $activeSub = AgencySubscription::create([            
                        'agency_id'=>$user->id,
                        'plan_id'=>$pay_plan->id,
                        'addon_id'=>$addon_id,
                        'payment_status'=>1,          
                        'job_limit'=>$job_limit,
                        'subscription_type'=>$request->type,
                        'amount'=>$amount,
                        'used_job_qty'=>0,
                        'used_tradesman_qty'=>0,
                        'start_date'=>$start_date,
                        'end_date'=>$end_date,
                    ]);
                    SubscriptionTransaction::create([
                        'agency_id'=>$user->id,
                        'plan_id'=>$pay_plan->id,
                        'subscription_id'=>$activeSub->id,
                        'transaction_id'=>$charge->id,
                        'additional_information'=>json_encode($charge),
                    ]);
                }else{
                    $activeSub = AgencySubscription::create([            
                        'agency_id'=>$user->id,
                        'plan_id'=>$plan->id,
                        'payment_status'=>1,          
                        'tradesman_limit'=>$plan->tradesman_limit,
                        'job_limit'=>$plan->job_limit,
                        'subscription_type'=>$request->type,
                        'amount'=>$amount,
                        'used_job_qty'=>0,
                        'used_tradesman_qty'=>0,
                        'start_date'=>$start_date,
                        'end_date'=>$end_date,
                    ]);
                    SubscriptionTransaction::create([
                        'agency_id'=>$user->id,
                        'plan_id'=>$plan->id,
                        'subscription_id'=>$activeSub->id,
                        'transaction_id'=>$charge->id,
                        'additional_information'=>json_encode($charge),
                    ]);
                }  
                
            }
            $user->street = $request->street;
            $user->city = $request->city;
            $user->pincode = $request->pincode;
            $user->state = $request->state;
            $user->country = $request->country;
            $user->save();
            return redirect('subscription')->with('success', 'Your subscription activated now');
        }else{
           return redirect('subscription')->with('error', 'Payment Failed');
        }   

    }
}
/*
https://stackoverflow.com/questions/59282024/export-transactions-require-a-customer-name-and-address-stripe-error
Stripe\Charge Object
(
    [id] => ch_1QDUMvHSfMJ3kIX544T8RwLf
    [object] => charge
    [amount] => 100
    [amount_captured] => 100
    [amount_refunded] => 0
    [application] => 
    [application_fee] => 
    [application_fee_amount] => 
    [balance_transaction] => txn_1QDUMwHSfMJ3kIX5HZPxK1rq
    [billing_details] => Stripe\StripeObject Object
        (
            [address] => Stripe\StripeObject Object
                (
                    [city] => 
                    [country] => 
                    [line1] => 
                    [line2] => 
                    [postal_code] => 12365
                    [state] => 
                )

            [email] => 
            [name] => 
            [phone] => 
        )

    [calculated_statement_descriptor] => Stripe
    [captured] => 1
    [created] => 1729789121
    [currency] => inr
    [customer] => cus_R5fisbGFGpQeas
    [description] => TrueCAD 2021 Premium
    [destination] => 
    [dispute] => 
    [disputed] => 
    [failure_balance_transaction] => 
    [failure_code] => 
    [failure_message] => 
    [fraud_details] => Array
        (
        )

    [invoice] => 
    [livemode] => 
    [metadata] => Stripe\StripeObject Object
        (
        )

    [on_behalf_of] => 
    [order] => 
    [outcome] => Stripe\StripeObject Object
        (
            [network_status] => approved_by_network
            [reason] => 
            [risk_level] => normal
            [risk_score] => 47
            [seller_message] => Payment complete.
            [type] => authorized
        )

    [paid] => 1
    [payment_intent] => 
    [payment_method] => card_1QDUMsHSfMJ3kIX5RSCwjtRX
    [payment_method_details] => Stripe\StripeObject Object
        (
            [card] => Stripe\StripeObject Object
                (
                    [amount_authorized] => 100
                    [authorization_code] => 
                    [brand] => visa
                    [checks] => Stripe\StripeObject Object
                        (
                            [address_line1_check] => 
                            [address_postal_code_check] => pass
                            [cvc_check] => pass
                        )

                    [country] => US
                    [exp_month] => 11
                    [exp_year] => 2030
                    [extended_authorization] => Stripe\StripeObject Object
                        (
                            [status] => disabled
                        )

                    [fingerprint] => XEaJ10ET9JEjoWVs
                    [funding] => credit
                    [incremental_authorization] => Stripe\StripeObject Object
                        (
                            [status] => unavailable
                        )

                    [installments] => 
                    [last4] => 1111
                    [mandate] => 
                    [multicapture] => Stripe\StripeObject Object
                        (
                            [status] => unavailable
                        )

                    [network] => visa
                    [network_token] => 
                    [overcapture] => Stripe\StripeObject Object
                        (
                            [maximum_amount_capturable] => 100
                            [status] => unavailable
                        )

                    [three_d_secure] => 
                    [wallet] => 
                )

            [type] => card
        )

    [receipt_email] => 
    [receipt_number] => 
    [receipt_url] => https://pay.stripe.com/receipts/payment/CAcaFwoVYWNjdF8xRzNpVEZIU2ZNSjNrSVg1KML56bgGMgarlS_QplQ6LBaodPgCOT3aynxbpc1KwutpRD_Gm2QXyNtpzHYXJeG7N9rz6Wq35aMRk0Gx
    [refunded] => 
    [review] => 
    [shipping] => 
    [source] => Stripe\Card Object
        (
            [id] => card_1QDUMsHSfMJ3kIX5RSCwjtRX
            [object] => card
            [address_city] => 
            [address_country] => 
            [address_line1] => 
            [address_line1_check] => 
            [address_line2] => 
            [address_state] => 
            [address_zip] => 12365
            [address_zip_check] => pass
            [brand] => Visa
            [country] => US
            [customer] => cus_R5fisbGFGpQeas
            [cvc_check] => pass
            [dynamic_last4] => 
            [exp_month] => 11
            [exp_year] => 2030
            [fingerprint] => XEaJ10ET9JEjoWVs
            [funding] => credit
            [last4] => 1111
            [metadata] => Stripe\StripeObject Object
                (
                )

            [name] => 
            [tokenization_method] => 
            [wallet] => 
        )

    [source_transfer] => 
    [statement_descriptor] => 
    [statement_descriptor_suffix] => 
    [status] => succeeded
    [transfer_data] => 
    [transfer_group] => 
)

*/