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
  <title>Privacy Policy | {{$model['name_of_website']}}</title>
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
                Privacy Policy
            </h1>
            

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
                <li>Privacy Policy</li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="mid-content skill-about-content no-side-padding">
            <div class="row">
                <div class="col-md-12">
                <div class="col-md-12">
                    <p> This Privacy Policy applies to all personal information collected by Tradehook (
                        website located at www.tradehook.com.au </p>
                    
                    <div class="about-detail">
                    <h4>1.What information do we collect? </h4>
                        <p>The kind of Personal Information that we collect from you will depend on how you use the
                        website. The Personal Information which we collect and hold about you may include:</p>
                        <p>Users (Tradespeople and Companies): Name, contact details, business information, qualifications
                        and work history</p>
                        <p> Job Listings and Interactions: Details about job postings, applications and communications.
                        Technical Data: IP address, device information, and usage statistics through cookies and
                        analytics tools.</p>
                    </div>                    
                    <div class="about-detail">
                    <h4>2. Types of information </h4>
                        <p>The Privacy Act 1998 (Cth) (Privacy Act) defines types of information, including Personal
                        Information and Sensitive Information.</p>
                        <p> <b>Personal Information</b> means information or an opinion about an identified individual or an
                        individual who is reasonably identifiable:</p>
                        <p>(a) &nbspwhether the information or opinion is true or not; and</p>
                        <p> (b) &nbspwhether the information or opinion is recorded in a material form or not. </p>
                        <p>If the information does not disclose your identity or enable your identity to be ascertained, it will in
                        most cases not be classified as “Personal Information” and will not be subject to this privacy
                        policy.</p>
                        <p> <b>Sensitive InformationM</b> is defined in the Privacy Act as including information or opinion about
                        such things as an individual's racial or ethnic origin, political opinions, membership of a political
                        association, religious or philosophical beliefs, membership of a trade union or other professional
                        body, criminal record or health information.</p>
                        <p>Sensitive Information will be used by us only:</p>
                        <p>(a)  for the primary purpose for which it was obtained.</p>
                        <p>(b)  for a secondary purpose that is directly related to the primary purpose; and</p>
                        <p>(c)  with your consent or where required or authorised by law.</p>
                    </div>
                    <div class="about-detail">
                    <h4>3. How we collect your Personal Information</h4>
                        <p>(a)  We may collect Personal Information from you whenever you input such information into
                        the Website, related app or provide it to us in any other way.</p>
                        <p>(b)  We also automatically collect certain information about your interaction with the Services
                        ("Usage Data"). To do this, we may use cookies, pixels and similar technologies
                        ("Cookies"). Usage Data may include information about how you access and use our Site
                        and your account, including device information, browser information, information about
                        your network connection, your IP address and other information regarding your interaction
                        with the Services.</p>
                        <p>(c)  We generally don’t collect Sensitive Information, but when we do, we will comply with the
                        preceding paragraph.</p>
                        <p>(d)  Where reasonable and practicable we collect your Personal Information from you only.
                        However, sometimes we may be given information from a third party, in cases like this we
                        will take steps to make you aware of the information that was provided by a third party.</p>
                    </div>
                    <div class="about-detail">
                    <h4>4. Purpose of collection</h4>
                        <p>(a)  We collect Personal Information to provide you with the best service experience possible
                        on the Website and keep in touch with you about developments in our business.</p>
                        <p>(b)   We customarily only disclose Personal Information to our service providers who assist us in
                        operating the Website. Your Personal Information may also be exposed from time to time to
                        maintenance and support personnel acting in the normal course of their duties.</p>
                        <p>(c)  By using our Website, you consent to the receipt of direct marketing material. We will only
                        use your Personal Information for this purpose if we have collected such information direct
                        from you, and if it is material of a type which you would reasonably expect to receive from
                        use. We do not use sensitive Personal Information in direct marketing activity. Our direct
                        marketing material will include a simple means by which you can request not to receive
                        further communications of this nature, such as an unsubscribe button link.</p>
                    </div>
                    <div class="about-detail">
                    <h4>5. Security, Access and correction </h4>
                        <p>(a)  We store your Personal Information in a way that reasonably protects it from unauthorised
                        access, misuse, modification or disclosure. When we no longer require your Personal
                        Information for the purpose for which we obtained in, we will take reasonable steps to
                        destroy and anonymise or de-identify it. Most of the Personal Information that is stored in
                        our client files and records will be kept for a maximum of 7 years to fulfill our record keeping
                        obligations.</p><p>
                        We implement industry-standard security measures including encryption, access controls,
                        and secure data centers to protect your Personal Information. When deletion is required,
                        we use secure erasure methods including digital shredding and physical destruction of
                        storage media.</p>
                        <p>(b)   The Australian Privacy Principles:</p>
                        <p>&nbsp&nbsp&nbsp&nbsp&nbsp(i)   permit you to obtain access to the Personal Information we hold about you in
                        certain circumstances (Australian Privacy Principle 12); and</p>
                        <p>&nbsp&nbsp&nbsp&nbsp&nbsp(ii)  allow you to correct inaccurate Personal Information subject to certain exceptions
 (Australian Privacy Principle 13).</p>
                        <p>(c)   Where you would like to obtain such access, please contact us in writing on the contact
                        details set out at the bottom of this privacy policy.</p>                        
                    </div>
                    <div class="about-detail">
                    <h4>6.  Complaint procedure</h4>
                        <p>If you have a complaint concerning the manner in which we maintain the privacy of your Personal
                        Information, please contact us as on the contact details set out at the bottom of this policy. All
                        complaints will be considered by Tradehook and we may seek further information from you to
                        clarify your concerns. If we agree that your complaint is well founded, we will, in consultation with
                        you, take appropriate steps to rectify the problem. If you remain dissatisfied with the outcome, you
                        may refer the matter to the Office of the Australian Information Commissioner.</p>
                    </div>
                    <div class="about-detail">
                    <h4>7.  Overseas transfer</h4>
                        <p>Your Personal Information will not be disclosed to recipients outside Australia unless you
                        expressly request us to do so. If you request us to transfer your Personal Information to an
                        overseas recipient, the overseas recipient will not be required to comply with the Australian
                        Privacy Principles and we will not be liable for any mishandling of your information in such
                        circumstances.</p>
                    </div>
                    <div class="about-detail">
                    <h4>7.  How to contact us about privacy</h4>
                        <p> If you have any queries, or if you seek access to your Personal Information, or if you have a
                        complaint about our privacy practices, you can contact us through: support@tradehook.com.au.</p>
                    </div>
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

