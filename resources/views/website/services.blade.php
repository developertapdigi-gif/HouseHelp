@extends('website.layouts.master')

@section('title')

Services

@endsection

@section('content')

<div class="top-content banner-outer">

        <div class="row skill-title text-center">

            <h1>

            Find the Right Help for Your Home
            </h1>
            <h1>Quickly, Safely, and Confidently </h1>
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

                            <img class="overlap-image frst-banner-img img-fluid" src="../images/about-mobile-1.png" />

                        </div>

                    </div>

                </div>

                <div class="col-lg-6 col-xl-7 col-md-12 col-sm-12">

                    <h4> Explore Our Service Categories</h4>



                    <div class="about-detail">

                        <!-- <p class="mb-3">Cleaning Services
                            Daily upkeep, deep cleaning
                            Customizable schedules (morning/evening slots)</p> -->


                        
                        <div class = "service-box">

                            <div class="skill-tiles d-flex">

                            <i class="bi bi-link-45deg"></i>

                            <div>

                                <b class="black-tile-txt">Cleaning Services</b>

                                <p>Daily upkeep, deep cleaning
                            Customizable schedules (morning/evening slots)</p>



                            </div>

                        </div>

                        <div class = "service-box">

                            <div class="skill-tiles d-flex">

                            <i class="bi bi-link-45deg"></i>

                            <div>

                                <b class="black-tile-txt">Cooking Assistance </b>

                                <p>Home-style meals, dietary-specific cooking, festive prep</p>



                            </div>

                        </div>



                        <div class="skill-tiles d-flex">

                            <i class="bi bi-tools"></i>

                            <div>

                                <b class="black-tile-txt">Childcare Support</b>

                                <p>Full-time nannies, part-time babysitters

                                </p>
                                <p>Age-specific experience (infants, toddlers, school-age)</p>



                            </div>

                        </div>



                        <div class="skill-tiles d-flex">

                            <i class="bi bi-phone-fill"></i>

                            <div>

                                <b class="black-tile-txt">Elderly Care </b>

                                <p>Companionship, mobility support, medication reminders
                                Trained caregivers with empathy and patience.</p>



                            </div>

                        </div>

                        <div class="skill-tiles d-flex">

                            <i class="bi bi-phone-fill"></i>

                            <div>

                                <b class="black-tile-txt">Daytime or overnight options</b>

                                <p>Full-Time Maids</p>
                                <p>Live-in or full-day support</p>
                                <p>Multi-tasking across cleaning, cooking, errands</p>



                            </div>

                        </div>

                    </div>



                </div>



            </div>

        </div>





            <div class="row  service-section-margin ">

                <div class="col-lg-6 col-xl-5 col-sm-12 col-md-12">

                    <h4 class="me-lg-5">Effortless Hiring, Exceptional Talent within minutes.</h4>



                    <div class="about-detail me-lg-5">

                        <p class="mb-3"> Finding the right tradespeople for your projects has never been easier. Tradehook makes the hiring faster by providing access to a job ready skilled workforce, job tracking tools and streamlined hiring processes.</p>

                        

                        <div class = "service-box">

                        <div class="skill-tiles d-flex">

                            <i class="bi bi-list-check"></i>

                            <div>

                                <b class="black-tile-txt">Find your right FIT</b>

                                <p>Search through a diverse database of skilled tradies at your fingertips.</p>





                            </div>

                        </div>



                        <div class="skill-tiles d-flex">

                            <i class="bi bi-gear"></i>

                            <div>

                                <b class="black-tile-txt">Hire Faster</b>

                                <p>Easily post jobs and receive applications directly through the platform.</p>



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

                </div>

                <div class="col-lg-6 col-xl-7 col-md-12 col-sm-12">



                    <div class="contact-left-content about-mobile-background">

                        <div class="about-left-banner service-right-sec pe-lg-0">

                            <img class="img-fluid desktop-image" src="../images/about-mobile-background.png" />

                            <img id="scnd-banner-img" class="overlap-image scnd-banner-img img-fluid" src="../images/screen1.png" />

                        </div>

                    </div>







                </div>

            </div>

        </div>



       



        

    </div>

    <section class="blue-footer">

    <div class="container">

      <div class="row align-items-center">

        <div class="col-xl-9 col-md-8 col-8">

            <h3>Start your 14 days free trial today and get access </h3>

            <p>to all the features at no cost!</p>

        </div>

        <div class="col-xl-3 col-md-4 col-4 start-trial">

         <a href="{{ route('user.register') }}"> <button class="skill-primary-btn white-btn strt-now"><text>Start Now </text><p class="blue-circle post-btn"><img

                src="../images/icons/start-now.png" /></p></button></a>



        </div>

      </div>

    </div>



  </section>

    <div class="mid-content grey-background service-plans">

            <section class="skill-subscriptions"> 

                <h4>Find skilled tradespeople faster. Manage jobs smarter.</h4>

                <p>Get access to top-rated tradespeople, streamline job management and grow your business with ease.</p>

                <div class = "plans">

                <button class="subscription-btn blue-button" id="monthly">Monthly</button>

                <button class="subscription-btn white-btn" id="yearly">Yearly</button>

                </div>

                <div class="row equal-height-row  

                d-flex flex-wrap">

                @foreach($plans as $_plan)

                    <div class="col-lg-4 col-md-6">

                        <div class="sub-service">

                            <div class="title"><i class="fas {{$_plan->class_name}}-tag"></i>

                                <h3>{{$_plan->name}}</h3>

                            </div>

                            <div class="package-detail {{$_plan->class_name}}-plan-detail">

                            {!! $_plan->description !!}

                            </div>



                            <div class="package-bottom-detail {{$_plan->class_name}}-plan-desc">

                                <b id="monthly_price" class="">${{$_plan->monthly_price}}</b>

                                <b id="yearly_price" class="d-none">${{$_plan->yearly_price}}</b>

                                    @if($_plan->name == 'Starter Plan' || $_plan->name == 'starter plan')

                                    <p class=""><small>Avail all the features of the {{$_plan->name}} for a year at a discounted rate.</small></p>

                                    @elseif($_plan->name == 'Growth Plan' || $_plan->name == 'growth plan')

                                    <p class=""><small>Avail all the features of the {{$_plan->name}} for a year at a discounted rate.</small></p>

                                    @elseif($_plan->name == 'Premium Plan' || $_plan->name == 'premium plan')

                                    <p class=""><small>Avail all the features of the {{$_plan->name}} for a year at a discounted rate.</small></p>

                                    @endif

                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>



                            </div>



                        </div>

                    </div>

                    @endforeach

                    

                    <div class="col-lg-4 col-md-6">

                        <div class="sub-service">

                            <div class="title"><i class="fas brown-tag"></i>

                                <h3>Pay-as-you-go</h3>

                            </div>

                            <div class="package-detail brown-plan-detail">

                                @foreach($addonplans as $_aplans)

                                <div> <i class="bi bi-check"></i>{{$_aplans->name}}: ${{$_aplans->price}}</div>

                                @endforeach

                            

                            </div>



                            <div class="package-bottom-detail brown-plan-desc">

                            

                               <a href="/subscription"><button class="btn-primary">Choose Plan</button></a>



                            </div>





                        </div>

                    </div>

                </div>

            </section>

        </div>







 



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