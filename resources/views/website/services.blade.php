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
                        <p class="mb-3">At Tradehook, we believe in the power of skilled tradesmen and the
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
                        <p class="mb-3">At Tradehook, we believe in the power of skilled tradesmen and the difference they make in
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

       

        
    </div>
    <div class="mid-content grey-background service-plans">
            <section class="skill-subscriptions"> 
                <h4>Find Skilled Tradespeople Faster. Manage Jobs Smarter. </h4>
                <p>Get access to top-rated tradespeople, streamline job management and grow your business with ease.</p>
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
                
                    <div class="col-md-4">
                        <div class="sub-service">
                            <div class="title"><i class="fas yellow-tag"></i>
                                <h3>Starter Plan</h3>
                            </div>
                            <div class="package-detail yellow-plan-detail">
                            <div> <i class="bi bi-check"></i>Upto 5 job postings</div>
                            <div> <i class="bi bi-check"></i>Gain real-time insights on dashboard </div>
                            <div> <i class="bi bi-check"></i>In-app messaging with trades </div>
                            <div> <i class="bi bi-check"></i>Get a total of 5 best talents matched from the tradehook hiring team.</div>
                            <div> <i class="bi bi-check"></i>Standard customer support.</div>
                            <div> <i class="bi bi-check"></i>Pay-as-you-go for extras.</div>
                            </div>

                            <div class="package-bottom-detail yellow-plan-desc">
                                <b id="monthly_price" class="">$69</b>
                                <b id="yearly_price" class="d-none">$799</b>
                        <!-- <p class="monthly_price">Annually Save 15%</p> -->
                        <p class="">Avail all the features of the starter plan for a year at a discounted rate.</p>
                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>

                            </div>


                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="sub-service">
                            <div class="title"><i class="fas blue-tag"></i>
                                <h3>Growth Plan</h3>
                            </div>
                            <div class="package-detail blue-plan-detail">
                            <div> <i class="bi bi-check"></i>Upto 10 job postings</div>
                            <div> <i class="bi bi-check"></i>Gain real-time insights on dashboard </div>
                            <div> <i class="bi bi-check"></i>In-app messaging with trades</div>
                            <div> <i class="bi bi-check"></i>Get a total of 5 best talents matched from the tradehook hiring team.</div>
                            <div> <i class="bi bi-check"></i>Let Tradehook manage the hire flow of your jobs(from start to completion) at different locations. </div>
                            <div> <i class="bi bi-check"></i>1 banner ad slot for company branding.</div>
                            <div> <i class="bi bi-check"></i>Standard customer support.</div>
                            <div> <i class="bi bi-check"></i>Pay-as-you-go for extras.</div>
                            </div>

                            <div class="package-bottom-detail blue-plan-desc">
                            <b id="monthly_price" class="">$119</b>
                            <b id="yearly_price" class="d-none">$1,399</b>
                        <!-- <p class="monthly_price">Annually Save 15%</p> -->
                        <p class="">Avail all the features of the Growth plan for a year at a discounted rate.</p>
                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>

                            </div>


                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="sub-service">
                            <div class="title"><i class="fas green-tag"></i>
                                <h3>Premium Plan</h3>
                            </div>
                            <div class="package-detail green-plan-detail">
                            <div> <i class="bi bi-check"></i>Unlimited job postings</div>
                            <div><i class="bi bi-check"></i>Gain real-time insights on dashboard</div>
                            <div><i class="bi bi-check"></i>In-app messaging with trades</div>
                            <div><i class="bi bi-check"></i>Get a total of 10 best talents matched from the tradehook hiring team.</div>
                            <div><i class="bi bi-check"></i>Let Tradehook manage the hire flow of your jobs(from start to completion) at different locations.</div>
                            <div><i class="bi bi-check"></i>Optimisation of 5 banner ad slots for company branding.</div>
                            <div><i class="bi bi-check"></i>Free optimization on extra purchase of banner ad slots.</div>
                            <div><i class="bi bi-check"></i>Priority customer support from tradehook.</div>
                            <div><i class="bi bi-check"></i>Pay-as-you-go for extras.</div>
                            </div>

                            <div class="package-bottom-detail green-plan-desc">
                            <b id="monthly_price" class="">$279</b>
                            <b id="yearly_price" class="d-none">$3,299</b>
                        <!-- <p class="monthly_price">Annually Save 15%</p> -->
                        <p class="">Avail all the features of the premium plan for a year at our biggest discounted rate.</p>
                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>

                            </div>


                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="sub-service">
                            <div class="title"><i class="fas brown-tag"></i>
                                <h3>Pay-as-you-go</h3>
                            </div>
                            <div class="package-detail brown-plan-detail">
                            <div> <i class="bi bi-check"></i>Job posting: $5 per job</div>
                            <div> <i class="bi bi-check"></i>Talent matching: $20 per talent</div>
                            <div> <i class="bi bi-check"></i>Optimisation of banner ads: $10 per job</div>
                            </div>

                            <div class="package-bottom-detail brown-plan-desc">
                            
                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>

                            </div>


                        </div>
                    </div>
                </div>
            </section>
        </div>



  <section class="blue-footer mt-0">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-xl-9 col-md-8 ">
            <h3>Start your 7-days free trial today and get access  </h3>
            <p>to all the features at no cost!</p>
        </div>
        <div class="col-xl-3 col-md-4">
         <a href="{{ route('user.register') }}"> <button class="skill-primary-btn white-btn strt-now"><text>Start Now </text><p class="blue-circle"><img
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
        $('.package-bottom-detail #yearly_price').addClass('d-none');
        $('.package-bottom-detail #monthly_price').removeClass('d-none');
    });
    $('#yearly').click(function(){
        $('#yearly').removeClass('white-btn').addClass('blue-button');
        $('#monthly').removeClass('blue-button').addClass('white-btn');
        const elements = document.querySelectorAll('#yearly_price');
        const elements1 = document.querySelectorAll('#monthly_price');
        elements.forEach(element => {
                element.classList.remove('d-none');  // Remove the old class
                elements1.forEach(element1 =>{
                    element1.classList.add('d-none');     // Add the new class
                });
            });
    });
});
</script>
@endsection