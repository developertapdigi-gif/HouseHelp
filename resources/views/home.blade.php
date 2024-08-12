@php
use Illuminate\Support\Facades\Auth;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Skill House</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/bootstrap/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
  <link href="{{ asset('css/slider.css') }}" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="{{ asset('css/slick.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/slick-theme.css') }}">

</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid">
      <div class="top-content  position-relative d-flex align-items-center justify-content-between">
        <a href="" class="logo d-flex align-items-center me-auto me-xl-0">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <img src="{{ asset('images/logo.png') }}" alt="">

        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index.html#hero" class="active">Home</a></li>
            <li><a href="index.html#about">About Us</a></li>
            <li class="dropdown"><a href="#"><span>Services</span></a></li>
            <li><a href="index.html#contact">Contact</a></li>
            @php
            if(Auth::id()){
            @endphp
             <li class="mobile-content"><a href="{{  route('dashboard') }}">Dashboard</a></li>
            @php
            }else{
            @endphp
            <li class="mobile-content"><a href="index.html#login">Login</a></li>
            <li class="mobile-content"><a href="index.html#register">Register</a></li>
            @php
            }
            @endphp

          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
        <div class="btn-getstarted mobile-hide">
            @php
            if(Auth::id()){
            @endphp
                <a href="{{ route('dashboard') }}"></ahref> <button type="button" class="btn btn-primary btn-right-margin">Dashboard</button></a>
            @php
            }else{
            @endphp
            <a href="index.html#login"></ahref> <button type="button" class="btn btn-primary btn-right-margin">Login</button></a>
            <a href="index.html#login"><button type="button" class="btn btn-primary btn-white">Register</button></a>
            @php
            }
            @endphp
         </div>
      </div>
    </div>
  </header>

  <div class="top-content banner-outer">
    <div class="row mt-5  banner">
      <div class="col-md-6 col-sm-12">
        <h1>Connecting skilled trades of Australia to their community</h1>
        <h3>Share yours skills and get paid</h3>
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
      Empowering the community with the tools to thrive in todays competition
    </h2>
    <div class="empower-images  justify-content-center desktop-content1 row">
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/screen_1.png') }}" />
        <p>Get connected to people</p>
      </div>
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/screen_1.png') }}" />
        <p>Showcase your Craft</p>
      </div>
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/screen_1.png') }}" />
        <p>Find jobs effortlessly and receive real time notifications</p>
      </div>
      <div class="col-lg-3"><img src="{{ asset('images/psd-images/screen_1.png') }}" />
        <p>Get connected to people</p>
      </div>
    </div>


    <div id="carouselExampleControls" class="carousel slide mobile-content1" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="100000000">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/screen_1.png') }}"  />
            <p>Find jobs effortlessly and receive real time notifications</p>
          </div>
        </div>
        <div class="carousel-item" data-bs-interval="100000000">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/screen_1.png') }}" />
            <p>Find jobs effortlessly and receive real time notifications</p>
          </div>
        </div>
        <div class="carousel-item" data-bs-interval="100000000">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/screen_1.png') }}"/>
            <p>Find jobs effortlessly and receive real time notifications</p>
          </div>
        </div>
        <div class="carousel-item" data-bs-interval="100000000">
          <div>
            <img class="d-block" src="{{ asset('images/psd-images/screen_1.png') }}"/>
            <p>Get connected to people</p>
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
      Explore the Platform To Connect With Skilled Tradesmen
    </h2>
    <p style="font-size: 20px; color:#636364;text-align: center; margin-bottom: 65px;">Discover a Hub to Connect with
      Right Fit Tradesmen for Your Projects</p>
    <div class="container-fluid text-center my-3">


        <!-----------------new slider--------->
        <section class="center slider screen-slider">
          <div>
            <img src="{{ asset('images/slider-img-1.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-2.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-3.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-1.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-2.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-3.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/slider-img-1.png') }}">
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
         <a href="#"> <button class="skill-primary-btn white-btn strt-now">Start Now <p class="blue-circle"><img
                src="{{ asset('images/icons/start-now.png') }}" /></p></button></a>

        </div>
      </div>
    </div>

  </section>
  <section class="skill-sub-footer ">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-3">
          <img src="{{ asset('images/logo.png') }}" />
        </div>
        <div class="col-md-6">
          <p>Customer Care - <b>789 756 9546 </b> | Need Support? - <b>support@skillhouse.com</b>
          </p>
        </div>
        <div class="col-md-3 skill-sub-footer-icons">
          <p class="blue-circle facebook-icn">
           <a href="#"><i class="bi bi-only-facebook"></i></a>
          </p>
          <p class="twitter-icn">
            <a href="#"><i class="bi bi-only-twitter"></i></a>
          </p>
          <p class="linkdin-icn">
            <a href="#"><i class="bi bi-only-linkdin"></i></a>
          </p>


        </div>
      </div>
    </div>
  </section>
  <footer class="skill-website-footer">
    <div class="container">
      <p class="footer-text-left">© 2024 SkillHouse. All Right Reserved.</p>
      <p class="footer-text-right">Community Guidelines</p>
    </div>
  </footer>




</body>
<script src="{{ asset('js/bootstrap/bootstrap.min.js') }}"></script>
<!-- Main JS File -->
<script src="{{ asset('js/main.js') }}"></script>
<script src="https://code.jquery.com/jquery-2.2.0.min.js" type="text/javascript"></script>
<script src="{{ asset('js/slider/slick.min.js') }}" type="text/javascript" charset="utf-8"></script>

<script>
$(document).on('ready', function() {
   $(".center").slick({
        dots: true,
        infinite: true,
        centerMode: true,
        slidesToShow: 1,
        slidesToScroll: 7,
        autoplay: true,
        autoplaySpeed: 1000,
        variableWidth: true
      });
    });


</script>

</html>
