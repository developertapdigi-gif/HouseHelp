@extends('website.layouts.master')
@section('title')
Services
@endsection
@section('content')
<div class="top-content banner-outer">
        <div class="row skill-title text-center">
            <h1>
            Elevate your trade career or construction business by connecting with the right
professionals.  
            </h1>
            <h3>  Sign up now and start exploring opportunities!</h3>

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
                <li>Service</li>
            </ul>
        </div>
    </div>

    <div class="service-secnd-section container-fluid">
        <div class="mid-content skill-about-content">
            <div class="row">
                <div class="col-lg-6 col-xl-5 col-sm-12 col-md-12">
                    <div class="contact-left-content about-mobile-background">
                        <div class="about-left-banner pe-0">
                            <img class="img-fluid desktop-image" src="../images/about-mobile-background.png" />
                            <img class="overlap-image img-fluid" src="../images/about-mobile.png" />
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-7 col-md-12 col-sm-12">
                    <h4> A go-to platform designed for plumbers, electricians, carpenters, or any other
                    skilled tradesperson.</h4>

                    <div class="about-detail">
                        <p>At Tradehook, we believe in the power of skilled tradesmen and the
                        difference they make in our daily lives. From crafting beautiful homes to fixing
                        essential utilities, tradesmen are the backbone of our communities. We are
                        dedicated to connecting these talented professionals with the opportunities
                        they deserve and providing clients with access to the best tradesmen for their
                        needs.</p>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-link-45deg"></i>
                            <div>
                                <b class="black-tile-txt">Stay connected </b>
                                <p>Upload high-quality images of your work to attract potential clients, build your network
                                and your reputation with client reviews and ratings.</p>

                            </div>
                        </div>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-tools"></i>
                            <div>
                                <b class="black-tile-txt">Automate routine work</b>
                                <p>Receive tailored job openings based on your skills and location that fit your expertise
                                while managing your project schedules and timelines on the app.
                                </p>

                            </div>
                        </div>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-phone-fill"></i>
                            <div>
                                <b class="black-tile-txt">Mobile- Friendly </b>
                                <p>Access TradeHook on-the-go with our mobile app, ensuring you never miss a job
                                    opportunity.
                                </p>

                            </div>
                        </div>

                    </div>

                </div>
            </div>


            <div class="row  service-section-margin ">
                <div class="col-lg-6 col-xl-5 col-sm-12 col-md-12">
                    <h4 class="me-5">Empowering the community with the tools to thrive in today's Competition</h4>

                    <div class="about-detail me-5">
                        <p>At Tradehook, we believe in the power of skilled tradesmen and the difference they make in
                            our daily lives. From crafting beautiful
                            homes to fixing essential utilities, tradesmen are the backbone of our communities. We are
                            dedicated to connecting these talented
                            professionals with the opportunities they deserve and providing clients with access to the
                            best tradesmen for their needs.</p>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-list-check"></i>
                            <div>
                                <b class="black-tile-txt">Find your right FIT</b>
                                <p>Search through a diverse database of skilled tradesmen at your fingertips.</p>


                            </div>
                        </div>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-gear"></i>
                            <div>
                                <b class="black-tile-txt">Post Job openings</b>
                                <p>Easily post job listings and receive applications directly through the platform.</p>

                            </div>
                        </div>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-person-check-fill"></i>
                            <div>
                                <b class="black-tile-txt">Execute and monitor your jobs</b>
                                <p>Use our web portal to line up trades for your jobs at different locations for better control.
                                </p>

                            </div>
                        </div>


                    </div>
                </div>
                <div class="col-lg-6 col-xl-7 col-md-12 col-sm-12">

                    <div class="contact-left-content about-mobile-background">
                        <div class="about-left-banner service-right-sec pe-0">
                            <img class="img-fluid" src="../images/about-mobile-background.png" />
                            <img class="overlap-image img-fluid" src="../images/screen1.png" />
                        </div>
                    </div>



                </div>
            </div>
        </div>

        <div class="mid-content grey-background">
            <section class="skill-subscriptions"> 
                <h4>Affordable Subscription Plan</h4>
                <p>Purus cursus tincidunt commodo sapien pulvinar purus.</p>
                <!-- @if(request()->type == 'yearly')
                <a href="{{request()->fullUrlWithQuery(['type' => 'monthly'])}}"><button class="subscription-btn white-btn">Monthly</button></a>
                <a href="{{request()->fullUrlWithQuery(['type' => 'yearly'])}}"><button class="subscription-btn blue-button">Yearly</button></a>
                @else
                    <a href="{{request()->fullUrlWithQuery(['type' => 'monthly'])}}"><button class="subscription-btn blue-button">Monthly</button></a>
                    <a href="{{request()->fullUrlWithQuery(['type' => 'yearly'])}}"><button class="subscription-btn white-btn">Yearly</button></a>
                @endif -->
                <button class="subscription-btn blue-button" id="monthly">Monthly</button>
                <button class="subscription-btn white-btn" id="yearly">Yearly</button>
                <div class="row equal-height-row  
                d-flex flex-wrap">
                @foreach($plans as $_plan) 
                    <div class="col-md-4">
                        <div class="sub-service">
                            <div class="title"><i class="bi bi-tag-fill {{$_plan->class_name}}-tag"></i>
                                <h3>{{$_plan->name}}</h3>
                            </div>
                            <div class="package-detail {{$_plan->class_name}}-plan-detail">
                                <div>
                                    <i class="bi bi-check"></i>
                                    <p> Monthly Job Postings: Post up to 5 jobs per month</p>
                                </div>
                                <div>
                                    <i class="bi bi-check"></i>
                                    <p> Tradesmen Access: View profiles and portfolios of up to 20 tradesmen</p>
                                </div>
                                <div>
                                    <i class="bi bi-check"></i>
                                    <p> Communication: In-app messaging
                                        with tradesmen</p>
                                </div>
                                <div>
                                    <i class="bi bi-check"></i>
                                    <p>Support: Standard customer support</p>
                                </div>
                            </div>

                            <div class="package-bottom-detail {{$_plan->class_name}}-plan-desc">
                            @php
                                $twelveMonthFees = $_plan->monthly_price*12;
                                $savingAmount    = (($twelveMonthFees - $_plan->yearly_price) / ($twelveMonthFees)) * 100;
                                
                                    $subscriptionType = 2;
                                    $yearlyprice = number_format($_plan->yearly_price,0);
                                
                                    $subscriptionType = 1;
                                    $price = number_format($_plan->monthly_price,0);
                                
                            @endphp
                               <b id="monthly-price" class="">${{$price}}</b>
                               <b id="yearly-price" class="d-none">${{$yearlyprice}}</b>
                               <p>Annually Save {{ number_format($savingAmount,2) }}%</p>

                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>

                            </div>


                        </div>
                    </div>
                    @endforeach
                    
                </div>
            </section>
        </div>

        
    </div>




  <section class="blue-footer mt-0">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-xl-9 col-md-8 ">
            <h3>Join the growing number of construction companies that  </h3>
            <p>trust Tradehook for their hiring needs.</p>
        </div>
        <div class="col-xl-3 col-md-4">
         <a href="{{ route('user.register') }}"> <button class="skill-primary-btn white-btn strt-now">Start Now <p class="blue-circle"><img
                src="../images/icons/start-now.png" /></p></button></a>

        </div>
      </div>
    </div>

  </section>

@endsection
@section('script')
<script type="text/javascript">
$(document).ready(function() {
    $('#monthly').click(function(){
        $('#monthly').removeClass('white-btn').addClass('blue-button');
        $('#yearly').removeClass('blue-button').addClass('white-btn');
        $('.package-bottom-detail #yearly-price').addClass('d-none');
        $('.package-bottom-detail #monthly-price').removeClass('d-none');
    });
    $('#yearly').click(function(){
        $('#yearly').removeClass('white-btn').addClass('blue-button');
        $('#monthly').removeClass('blue-button').addClass('white-btn');
        $('.package-bottom-detail #yearly-price').removeClass('d-none');
        $('.package-bottom-detail #monthly-price').addClass('d-none');
    });
});
</script>
@endsection