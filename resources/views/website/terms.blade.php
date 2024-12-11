@php
use App\Models\Setting;
$model = Setting::setting();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="{{ $model['favicon'] }}" rel="icon" type="image/x-icon">
  <title>Terms & Conditions | {{$model['name_of_website']}}</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
  <link href="{{ asset('css/slider.css') }}" rel="stylesheet">
  <link href="{{ asset('fortawesome/css/all.min.css') }}" rel="stylesheet" />

  <link rel="stylesheet" type="text/css" href="{{ asset('css/slick.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/slick-theme.css') }}">
  @yield('css')

</head>

<body class="index-page">
 



<div class="top-content">
        <div class="row skill-title text-center">
            <h1>
                Terms & Conditions
            </h1>
            

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
                <li>Terms & Conditions</li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="mid-content skill-about-content no-side-padding">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-12">
                    <div class="contact-left-content about-mobile-background">
                     <div class="about-left-banner pe-0">
                        <img class="img-fluid desktop-image" src="../images/about-mobile-background.png" />
                        <img class="overlap-image img-fluid" src="../images/about-mobile.png" />
                     </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <h4>Welcome to Tradehook</h4>

                    <div class="about-detail">
                        <h5>Your Gateway to Quality Tradesmen Services and Job Opportunities!</h5>
                        <p>At Tradehook, we believe in the power of skilled tradesmen and the difference they make in our daily lives. From crafting beautiful 
                            homes to fixing essential utilities, tradesmen are the backbone of our communities. We are dedicated to connecting  these talented
                         professionals with the opportunities they deserve and providing clients with access to the best tradesmen for their needs.</p>

                        <br>
                         <h5>Our Mission</h5>
                        <p>Our mission is simple yet profound: to create a seamless, reliable, and efficient platform where tradesmen can find meaningful work and companies can hire the best talent for their projects. 
                            We aim to bridge the gap between demand and supply in the trades industry, fostering a community of trust, excellence, and mutual benefit.</p>

                            <br>
                         <h5>Our Story</h5>
                        <p>Tradehook was born out of a passion for supporting skilled workers and recognizing their invaluable contributions. Our founder
                             saw a need for a centralised platform that could not only help tradesmen showcase their skills but also streamline the job-finding process. </p>

                    </div>

                </div>
            </div>

          
                <div class="clients-ads">
                <div class="col-md-12 text-center">
                    <div class="sub-heading-logo">
                        Trusted by many trades around Australia ….
                    </div>  
                </div>
                <div class="client-logo-section mb-5">
                <div class="row">
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(2).jpg" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(3).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(4).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(5).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(6).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(7).png" class="img-fluid"/></div></div>
                
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(8).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(9).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(10).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(11).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(12).png" class="img-fluid"/></div></div>
                    <div class="col-md-3 col-lg-2 col-sm-4"> <div class="client-logo-about"><img src="../images/About(2).jpg" class="img-fluid"/></div></div>
               
                </div>
            </div>
            </div>
        </div>
    </div>
   

  
    <section class="about-blue-footer mt-3">
        <div class="container">
        <div class="row about-blue-footer-right">
                <div class="col-xl-5 col-lg-4  col-md-0">
                  <div class="abt-img-box">
                  <img class="abt-mob-img" src="../images/psd-images/mobile1.png"/>
                  <img class="abt-arrow-img" src="../images/psd-images/roll-arrow.png"/>
                </div>
                    </div>
                    <div class="col-xl-7 col-lg-8 col-md-12 abt-blue-desc">
                    <h3>Connecting Skilled trades of Australia to their Community</h3>
                    <p>Share your skills and get paid </p>
                
                   
                        <div class="d-md-flex mt-5">
                            <a href="#">
                              <div class="applestore whitestore social-media-banners d-flex me-3 me-xs-0 mb-xs-3">
                                <i class="bi bi-apple blue-icn"></i>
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
                           
                            <!--<a href="#"><img class="me-3 mb-2 social-media-banner" src="../images/googleplay-btn.svg"></a>-->
                  
                          </div>
                </div>
            </div>
        </div>

    </section>


 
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

