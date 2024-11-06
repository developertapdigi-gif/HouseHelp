@php
use App\Models\Setting;
$model = Setting::orderBy('id', 'DESC')->get();
//echo'<pre>';print_r($model[0]->favicon);die;
  if($model[0]->favicon && (File::exists(public_path($model[0]->favicon)))){
    $thumbnail = asset($model[0]->favicon);
  }else{
    $thumbnail = url('/').'/images/favicon.png';
  }   
  if($model[0]->site_logo && (File::exists(public_path($model[0]->site_logo)))){
    $thumbnail_logo = asset($model[0]->site_logo);
  }else{
    $thumbnail_logo = url('/').'/images/logo.png';
  } 
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="{{ $thumbnail }}" rel="icon" type="image/x-icon">
  <title>{{($model[0]->site_name)??config('app.name')}}</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
  <link href="{{ asset('css/slider.css') }}" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="{{ asset('css/slick.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/slick-theme.css') }}">
  @yield('css')

</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid">
      <div class="top-content  position-relative d-flex align-items-center justify-content-between">
        <a href="/" class="logo d-flex align-items-center me-auto me-xl-0">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <img src="{{ $thumbnail_logo }}" alt="">

        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li ><a class="{{(request()->is('/')) ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
            <li ><a href="{{  route('about') }}" class="{{Str::contains(url()->current(), 'about') ? 'active' : '' }}">About Us</a></li>
            <li ><a href="{{  route('services') }}" class="{{Str::contains(url()->current(), 'services') ? 'active' : '' }}"><span>Services</span></a></li>
            <li ><a href="{{  route('contact') }}" class="{{Str::contains(url()->current(), 'contact') ? 'active' : '' }}">Contact</a></li>
            @auth
             <li class="mobile-content"><a href="{{  route('dashboard') }}">Dashboard</a></li>
             @endauth
             @guest
            <li class="mobile-content"><a style="color:#fff; text-align:center; margin-left:5px; margin-right:5px;" class="btn btn-primary ms-1 me-1"  href="{{ route('user.login') }}">Login</a></li>
            <li class="mobile-content"><a  style="color:#fff; text-align:center" class="btn btn-primary btn-black text-decoration-none" href="{{ route('user.register') }}">Register</a></li>
            @endguest

          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
        <div class="btn-getstarted mobile-hide">
        @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-right-margin">Dashboard</a>
                @endauth
             @guest
            <a href="{{ route('user.login') }}" class="btn btn-primary btn-right-margin">Login</a>
            <a href="{{ route('user.register') }}" class="btn btn-primary btn-white">Register</a>
            @endguest
         </div>
      </div>
    </div>
  </header>
  @yield('content')


  
  <section class="skill-sub-footer ">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-4 col-lg-3 footer-logo">
        <a href="/"><img src="{{ $thumbnail_logo }}" /></a>
        </div>
        <div class="col-md-5 col-lg-7 text-center">
          <p>Customer Care - <b>789 756 9546 </b> | Need Support? - <b>support@tradehook.com</b>
          </p>
        </div>
        <div class="col-md-3 col-lg-2 skill-sub-footer-icons">
          <p class="blue-circle facebook-icn">
           <a href="{{$model[0]->fb_link ?? '#'}}" target="_blank"><i class="bi bi-only-facebook"></i></a>
          </p>
          <p class="twitter-icn">
            <a href="{{$model[0]->twitter_link ?? '#'}}" target="_blank"><i class="bi bi-only-twitter"></i></a>
          </p>
          <p class="linkdin-icn">
            <a href="{{$model[0]->instagram_link ?? '#'}}" target="_blank"><i class="bi bi-only-linkdin"></i></a>
          </p>


        </div>
      </div>
    </div>
  </section>
  <footer class="skill-website-footer">
    <div class="container">
      <p class="footer-text-left">© 2024 {{($model[0]->site_name)??config('app.name')}}. All Right Reserved.</p>
      <p class="footer-text-right">Community Guidelines</p>
    </div>
  </footer>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="https://code.jquery.com/jquery-2.2.0.min.js" type="text/javascript"></script>
<script src="{{ asset('js/slick.min.js') }}" type="text/javascript" charset="utf-8"></script>
@yield('script')
<div class="loader" style="display: none;"></div>
<script>
$(document).on('ready', function() {
 $(".center_slider").slick({
      dots: true,
      infinite: true,
      centerMode: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 5000,
      variableWidth: true
    });
});
setTimeout(function() { $(".alert").alert('close'); },5000);
</script>
</body>
</html>
