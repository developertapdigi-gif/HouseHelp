@extends('website.layouts.master')
@section('content')
  <div class="top-content banner-outer">
    <div class="row mt-5  banner">
      <div class="col-md-6 col-sm-12">
        <h1>Connecting skilled trades of Australia with opportunity in construction</h1>
        <h3>Showcase your craft, find jobs and collaborate with Australia’s best tradesmen and companies in construction</h3>
        <div class="d-md-flex social-ads">
          <a href="#">
            <div class="applestore social-media-banners d-flex me-3 me-xs-0 mb-xs-3">
              <i class="bi bi-apple white-icn"></i>
              <div>
                <p>Download on the</p>
                <b>Apple Store</b>
              </div>
            </div>

          </a>

          <a href="#">
            <div class="googlestore social-media-banners d-flex">
              <i class="bi bi-google-play white-icn"></i>
              <div>
                <p>Get it on</p>
                <b>Google Play</b>
              </div>
            </div>

          </a>

          <!--<a href="#"><img class="me-3 mb-2 social-media-banner" src="{{ asset('images/googleplay-btn.svg') }}"></a>-->

        </div>
        <div class="col-md-5">

        </div>
      </div>

    </div>
  </div>
  <section class="empower-tools container">
    <h2 class="mid-title">
    Empowering the trades community with the tools to thrive in today’s competition 
    </h2>
    <div class="empower-images  justify-content-center desktop-content1 row">
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/mob1.png') }}" />
        <p>Showcase your work</p>
      </div>
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/mob2.png') }}" />
        <p>Find jobs effortlessly</p>
      </div>
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/mob3.png') }}" />
        <p>Get recognised</p>
      </div>
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/mob4.png') }}" />
        <p>Join the community</p>
      </div>
    </div>


    <div id="carouselExampleControls" class="carousel slide mobile-content1" data-bs-ride="carousel">
    <ol class="carousel-indicators app-image-indicators">
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="3" aria-label="Slide 3"></button>
  </ol>
      <div class="carousel-inner">
        <div class="carousel-item active" >
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/mob1.png') }}"  />
            <p>Showcase your work</p>
          </div>
        </div>
        <div class="carousel-item">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/mob2.png') }}" />
            <p>Find jobs effortlessly</p>
          </div>
        </div>
        <div class="carousel-item">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/mob3.png') }}"/>
            <p>Get recognised</p>
          </div>
        </div>
        <div class="carousel-item">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/mob4.png') }}"/>
            <p>Join the community</p>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
        data-bs-slide="prev">
        <span class="carousel-control-prev-icon bi bi-chevron-compact-left" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
        data-bs-slide="next">
        <span class="carousel-control-next-icon bi bi-chevron-compact-right" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>

    </div>

  </section>

 <section class="slider-section">
    <h2 class="mid-title">
    Explore the platform to connect with skilled tradesmen
    </h2>
    <p class="slider-sub-detail">Discover top talent, post job listings in minutes and manage jobs
      seamlessly to hire the best tradesmen.</p>
    <div class="container-fluid text-center my-3"> 


        <!-----------------new slider--------->
        <section class="center_slider slider">
          <div>
            <img src="{{ asset('images/slider-img-1.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-2.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-3.png') }}">
          </div>

        </section>

      </div>
    </div>

  </section>
  <section class="blue-footer">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-xl-9 col-md-8 ">
          <h3>Hire with confidence and track your jobs</h3>
          <p>Explore platform to connect with tradesmen far or near you and manage your jobs easily.</p>
        </div>
        <div class="col-xl-3 col-md-4">
         <a href="{{ route('user.register') }}"> <button class="skill-primary-btn white-btn strt-now"><text>Start Now</text> <p class="blue-circle"><img
                src="{{ asset('images/icons/start-now.png') }}" /></p></button></a>

        </div>
      </div>
    </div>

  </section>
  @endsection