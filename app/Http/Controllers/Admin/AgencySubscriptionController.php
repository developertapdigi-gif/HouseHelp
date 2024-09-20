<?php

namespace App\Http\Controllers\Admin;

use App\Models\SubscriptionPlans as Plan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\AgencySubscription;
use Carbon\Carbon;
class AgencySubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $activeSubscription = AgencySubscription::where('agency_id',$user->id)
            ->where('payment_status',1)
            ->whereDate('end_date','>=',Carbon::today()) 
            ->first();
        $expiredSubscription = AgencySubscription::where('agency_id',$user->id)
            ->where('payment_status',1)
            ->whereDate('end_date','<',Carbon::today()) 
            ->first();
        $pendingSubscription = AgencySubscription::where('agency_id',$user->id)
            ->whereNull('start_date')           
            ->first();    
        $plans = Plan::where('status',1)->orderby('id', 'desc')->paginate(10);
        return view('admin.agency.subscription',compact('plans','activeSubscription','expiredSubscription','pendingSubscription'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user    = Auth::user();  
        $plan    = Plan::find($request->id);
        $model   = AgencySubscription::create([            
            'agency_id'=>$user->id,
            'plan_id'=>$request->id,
            'payment_status'=>0,          
            'tradesman_limit'=>0,
            'job_limit'=>0,
            'subscription_type'=>$request->type,
        ]);
        return response()->json([
            'status'=>200,
            'message'=>__('Your subscription has been submitted')
        ]); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
