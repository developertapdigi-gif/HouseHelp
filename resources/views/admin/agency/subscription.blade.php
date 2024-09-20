@extends('admin.layouts.master')
@section('title','My Subscription')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title mobile-page-title">
        <h2 class=""><i class="subscription-black"></i>Subscription</h2>
    </div>
@if($activeSubscription)
    <div class="subscription-detail">
        <div class="row">
            <div class="col-xl-4 col-lg-3 col-md-12">
                <div class="border-sub-block">
                    <b>Current Plan</b>
                    <p class="mt-2">Basic Plan</p>
                    <p>Pending Subscription Limits - <b>{{$activeSubscription->job_limit - $activeSubscription->used_job_qty}}</b></p>
                    <p class="blue-font"><b>Used Subscription Limits - {{$activeSubscription->used_job_qty ?? 0}}</b></p>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5 col-md-12">
                <div class="border-sub-block">
                    <b>Plan Usage</b>
                    <div class="d-flex mt-2" style="position:relative">
                        <div class="half-circle"> </div>
                        <p class="complete-per">50%</p>
                        <div>
                            <p>Bilable session reported</p>
                            <p>Remaining billable sessions</p>
                            <p>All billable sessions</p>

                        </div>
                        <div class="sub-top-price">
                            <p>12,500</p>
                            <p>12,500</p>
                            <p>12,500</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">         
                <b>Need More Workers?</b>
                <p class="mt-2">Upgrade your plan to suit your projects</p>
                <p>Tradesmen Access: View profiles and portfolios of up to {{$activeSubscription->tradesman_limit ?? 0}} tradesmen </p>
                <p><b class="blue-font mt-2">Upgrade Subscription</b></p>                
            </div>
        </div>
        <hr />
        <div class="row">
            <div class="col-12">
                <b>Enable Auto Renew</b> <br />
                <p class="d-inline-block mt-2">Tradesmen Access: View profiles and portfolios of up to {{$activeSubscription->tradesman_limit ?? 0}}
                    tradesmen</p>
                <label class="switch" for="checkbox">
                    <input type="checkbox" id="checkbox" />
                    <div class="slider round"></div>
                </label>
            </div>
        </div>
    </div>
@else
<div class="subscription-detail">
    <div class="row">
        <div class="col-12">
            <h2 class="text-danger">Your Agency don't have a active subscription</h2>
            <p class="d-inline-block mt-2 fw-bold">Please subscribe one of below plan as per your need and get your exclusive benefits today.</p>
        </div>
    </div>
</div>
@endif
<div class="skill-sub-plan">
@php
    $agencySubModel = new \App\Models\AgencySubscription;
    $upgradeAble    = $agencySubModel->isUpgradeAvailable();
@endphp
    <div class="sub-plan-title">
        <h2>
            @if($upgradeAble)
                Upgrade your subscription plan    
            @elseif($activeSubscription && !$upgradeAble)
                You are already on a heigher plan
            @elseif(!$activeSubscription && $expiredSubscription)        
                Renew your subscription plan   
            @else  
                Subscribe a plan 
            @endif           
        </h2>        
        <div class="sub-plan-btns">
            @if(request()->type == 'yearly')
                <a href="{{request()->fullUrlWithQuery(['type' => 'monthly'])}}"><button class="yearly-button">Monthly</button></a>
                <a href="{{request()->fullUrlWithQuery(['type' => 'yearly'])}}"><button class="monthly-button me-0">Yearly</button></a>
            @else
                <a href="{{request()->fullUrlWithQuery(['type' => 'monthly'])}}"><button class="monthly-button me-0">Monthly</button></a>
                <a href="{{request()->fullUrlWithQuery(['type' => 'yearly'])}}"><button class="yearly-button">Yearly</button></a>
            @endif
        </div>
    </div>
    <div class="row equal-height-row d-flex flex-wrap">  
    @foreach($plans as $_plan)   
        <div class="col-md-4 my-2">
            <div class="sub-service agency-sub-service">
                <div class="title"><i class="bi bi-tag-fill yellow-tag"></i>
                    <h3>{{$_plan->name}}</h3>
                </div>
                <div class="package-detail yellow-plan-detail">
                    <div>
                        <i class="bi bi-check"></i>
                        <p> Monthly Job Postings: Post up to {{$_plan->job_limit}} jobs per month</p>
                    </div>
                    <div>
                        <i class="bi bi-check"></i>
                        <p> Tradesmen Access: View profiles and portfolios of up to {{$_plan->tradesman_limit}} tradesmen</p>
                    </div>
                    <div>
                        <i class="bi bi-check"></i>
                        <p> Communication: In-app messaging with tradesmen</p>
                    </div>
                    <div>
                        <i class="bi bi-check"></i>
                        <p>Support: Standard customer support</p>
                    </div>
                </div>
                <div class="package-bottom-detail yellow-plan-desc">
                    @php
                        $twelveMonthFees = $_plan->monthly_price*12;
                        $savingAmount    = (($twelveMonthFees - $_plan->yearly_price) / ($twelveMonthFees)) * 100;
                        
                        if(request()->type == 'yearly'){
                            $subscriptionType = 2;
                            $price = number_format($_plan->yearly_price,0);
                        }else{
                            $subscriptionType = 1;
                            $price = number_format($_plan->monthly_price,0);
                        }
                    @endphp

                    <b>${{$price}}</b>

                    <p>Annually Save {{ number_format($savingAmount,2) }}%</p>

                    @if($activeSubscription && $_plan->id==$activeSubscription->plan_id && $activeSubscription->subscription_type==$subscriptionType)
                        <button class="btn-primary btn-subscription" id="btn_subscription_{{$_plan->id}}" disabled>Subscribed</button>
                    @elseif($pendingSubscription && $_plan->id==$pendingSubscription->plan_id && $pendingSubscription->payment_status==0)
                        <button class="btn-primary btn-subscription" id="btn_subscription_{{$_plan->id}}" disabled>In Review</button>
                    @elseif($pendingSubscription && $_plan->id==$pendingSubscription->plan_id && $pendingSubscription->payment_status==2)
                         <button class="btn-primary btn-subscription" id="btn_subscription_{{$_plan->id}}" disabled>Rejected</button>
                    @endif
                    
                    @if(!$activeSubscription && !$pendingSubscription)
                        <button class="btn-primary btn-subscription" id="btn_subscription_{{$_plan->id}}" onclick="SubscribeNow({{$_plan->id}})">Choose Plan</button>
                    @elseif($upgradeAble && in_array($_plan->id,$upgradeAble))
                        <button class="btn-primary btn-subscription" id="btn_subscription_{{$_plan->id}}" onclick="SubscribeNow({{$_plan->id}})">Upgrade Plan</button>
                    @endif
                </div>
            </div>
        </div> 
    @endforeach
    </div>
</div>                
@endsection
@section('script')
<script type="text/javascript">
var token = "{{ csrf_token() }}";
function SubscribeNow(id) {
    if (id) {
        Swal.fire({
            text: "{{ __('Are you sure you want to subscribe this plan?') }}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "Yes, Submit",
            cancelButtonText: "No, Cancel",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-secondary",
            },
        }).then((result) => {
            if (result.isConfirmed) { 
                $('.loader').show();    
                let subtype = "{{request()->type}}";    
                var type = 1;
                if(subtype=='yearly'){
                    type = 2;
                }       
                $.ajax({
                    method: "POST",
                    url: "{{route('subscription.store')}}",
                    data: {id: id, _token: token,type:type},
                    success: function(response) {
                        $('.loader').hide();
                        if (response.status==200) {
                           Swal.fire({
                              title: 'Done!',
                              text:response.message,
                              icon: 'success',
                              confirmButtonText: 'ok',
                              showCloseButton: true,
                                willClose: () => {
                                location.reload();
                              }
                            });
                        } else {
                            Swal.fire("Error!", "Please try later");
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                         $('.loader').hide();
                        Swal.fire("Error!", "Error, Please Try Again", "error");
                    }
                });
            }
        });
    }
}   
</script>
@endsection