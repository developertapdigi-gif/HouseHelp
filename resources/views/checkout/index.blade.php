@extends('admin.layouts.master')
@section('title','Checkout')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title mobile-page-title">
        <h2 class=""><i class="subscription-black"></i>Checkout</h2>
    </div>
     <div class="subscription-detail2">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card ">
                    <div class="card-body p-5">                      
                        <form id='checkout-form' method='post' action="{{route('stripe.charge')}}">   
                            @csrf             
                            <input type='hidden' name="stripeToken" id="stripe-token-id">                              
                            <input type='hidden' name="amount" value="{{$amount}}">
                            <input type='hidden' name="plan_id" value="{{$plan->id}}">
                            <input type='hidden' name="type" value="{{request()->type}}">                              
                            <label for="card-element" class="mb-5">Please make payment for</label>
                            <br>
                            <div id="card-element" class="form-control" ></div>
                            <button 
                                id='pay-btn'
                                class="btn btn-success mt-3"
                                type="button"
                                style="margin-top: 20px; width: 100%;padding: 7px;"
                                onclick="createToken()">PAY {{$amount}}
                            </button>
                        <form>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>                
@endsection
@section('script')
<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe('pk_test_GV2L0G9f5AtUJiyhO9SqF1oa00yXdJfJhD');
    var elements = stripe.elements();
    var cardElement = elements.create('card');
    cardElement.mount('#card-element');  
    function createToken() {
        document.getElementById("pay-btn").disabled = true;
        stripe.createToken(cardElement).then(function(result) {                   
            if(typeof result.error != 'undefined') {
                document.getElementById("pay-btn").disabled = false;                
                Swal.fire("Error!",result.error.message,"error");
            }              
            if(typeof result.token != 'undefined') {
                document.getElementById("stripe-token-id").value = result.token.id;
                document.getElementById('checkout-form').submit();
            }
        });
    }
</script>
@endsection