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
                Terms & Conditions Of Use
            </h1>
            

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
                <li>Terms & Conditions Of Use</li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="mid-content outer_content skill-about-content no-side-padding">
            <div class="row">
                <div class="col-md-12">
                <div class="col-md-12">
                    <p></p>
                    <p>The service may offer subscriptions that automatically renew. Please 
                        read these Terms and Conditions of Use carefully before starting a trial  
                        of 14 days or completing a purchase for auto-renewing subscription 
                        service. To avoid being charged you must affirmatively cancel a 
                        subscription or a trial at least 24 hours before the end of the trial or the 
                        current subscription period. </p>
                    
                    <div class="about-detail">
                    <h4>1. Definitions </h4>
                        <h5>• "Platform": </h5>
                        <p>Refers to the Tradehook website, mobile application, 
                        and all associated services. </p>
                         <h5>• "User": </h5>
                        <p>Refers to anyone using the platform, including 
                        tradespeople, construction companies, and job seekers. </p>
                         <h5>• "Services": </h5>
                        <p>Includes job posting, job searching, matching, and 
                        communication features offered by Tradehook. </p>
                         <h5>• "Content": </h5>
                        <p>Refers to text, images, and other materials uploaded or 
                        shared on the platform. </p>
                    </div>
                    <p>IF YOU DO NOT AGREE WITH ANY PART OF THESE TERMS, OR IF 
                    YOU ARE NOT ELIGIBLE OR AUTHORISED TO BE BOUND BY 
                    THESE TERMS, THEN DO NOT ACCESS OR USE THE WEBSITE 
                    AND THE SERVICE.</p> 
                    
                    <div class="about-detail">
                    <h4>2. Acceptance of Terms </h4>
                        <p>By registering on Tradehook, you confirm that: </p>
                        <p>2.1 You are at least 18 years old. </p>
                        <p>2.2 You will provide accurate and truthful information. </p>
                        <p>2.3 You will comply with these terms and all applicable laws. </p>
                    </div>
                    <div class="about-detail">
                    <h4>3. User Responsibilities </h4>
                        <p>Users agree to: </p>
                        <p>3.1&nbsp Provide accurate and complete registration information.</p>
                        <p>3.2&nbsp Maintain the confidentiality of their account credentials.</p>
                        <p>3.3&nbsp Use the platform responsibly and not for illegal purposes. </p>
                        <p>3.4&nbsp Prohibited actions include, but are not limited to:</p>
                        <p>&nbsp&nbsp&nbsp&nbsp • Posting false or misleading job information. </p>
                        <p>&nbsp&nbsp&nbsp&nbsp • Harassing or discriminating against other users. </p>
                        <p>&nbsp&nbsp&nbsp&nbsp • Attempting to hack or disrupt the platform. </p>
                    </div>
                    <div class="about-detail">
                    <h4>4. Service</h4>
                        <div class="service_content">
                            <p>4.1. When you use the Service, you represent and warrant to the 
                            Company that:</p>
                            <p> (i) all required information you submit is truthful and 
                            accurate; </p><p>(ii) your use of the Service does not violate any applicable law 
                            or regulation or these Terms. </p>
                        </div>
                        <p>4.2. The Company reserves the right to suspend or terminate your use 
                        of Service, or your access to the Service, in the event that you breach 
                        these Terms.</p>
                        <p>4.3. The Service may be modified, updated, interrupted or suspended at 
                        any time without notice to you or our liability.  
                        </p>
                        <p>4.4. You are solely responsible for obtaining the equipment and 
                        telecommunication services necessary to access the Service, and all 
                        fees associated therewith (such as computing devices and Internet 
                        service provider and airtime charges).  
                        </p>
                        <p>4.5. We retain the right to implement any changes to the Service 
                        (whether to free or paid features) at any time, with or without notice. You 
                        acknowledge that a variety of Company’s actions may impair or prevent 
                        you from accessing the Service at certain times and/or in the same way, 
                        for limited periods or permanently, and agree that the Company has no 
                        responsibility or liability as a result of any such actions or results, 
                        including, without limitation, for the deletion of, or failure to make 
                        available to you, any content or services.  
                        </p>
                        <p>4.6. Your access to and use of the Service is at your own risk. To the 
                        extent permitted by law, the Company will have no responsibility for any 
                        harm to your computing system, loss of data, or other harm to you or 
                        any third party, including, without limitation, any bodily harm, that results 
                        from your access to or use of the Service, or reliance on any information 
                        or advice.  
                        </p>
                        <p>4.7. The Company has no obligation to provide you with customer 
                        support of any kind. However, the Company may provide you with 
                        customer support from time to time, at the Company’s sole discretion.  
                        </p>
                    </div>
                    <div class="about-detail">
                    <h4>5. Intellectual, Property, User Content</h4>
                        <p>• Employers (construction companies) are responsible for the 
                        accuracy and legality of their job postings. </p>
                        <p>• Tradespeople are responsible for ensuring their qualifications and 
                        licenses are valid for the job.</p>
                        <p>• Tradehook is not liable for disputes arising between users 
                        regarding job postings, applications, or work performance.  
                        </p>
                        <p>The information you submit to us and any data, text and other material 
                        that you may submit to the Service (“User Content”) remain your 
                        intellectual property, and the Company does not claim any ownership of 
                        the copyright or other proprietary rights in such registration information 
                        and the User Content. Notwithstanding the foregoing, you agree that the 
                        Company may retain copies of the User Content and use it as 
                        reasonably necessary for or incidental to its operation of the Service and 
                        as described in these Terms and the Privacy Policy.</p>
                        <p>You grant the Company the non-exclusive, worldwide, transferable, 
                        perpetual, irrevocable right to publish, distribute, publicly display and 
                        perform the User Content in connection with the Service.</p>
                    </div>
                    <div class="about-detail">
                    <h4>6. Subscription Plans and Payments</h4>
                        <p>• <b>Construction Companies:</b> Access to advanced features requires 
                        a subscription. </p>
                        <p>• Payment is processed via third-party gateways, and users agree to 
                        the terms of the payment provider.</p>
                        <p>To the maximum extent permitted by applicable laws, we may change 
                        the Purchase fee at any time. We will give you reasonable notice of any 
                        such pricing changes by posting the new prices on or through the 
                        Service and/or by sending you an email notification.</p>
                        <p>To the maximum extent permitted by applicable laws, we may change 
                        the Purchase fee at any time. We will give you reasonable notice of any 
                        such pricing changes by posting the new prices on or through the 
                        Service and/or by sending you an email notification.</p>
                        <p>Our Service may offer subscriptions that automatically renew. Unless 
                        you cancel your subscription before the end of the subscription period, 
                        you authorise us to charge you for the renewal term. The terms of auto 
                        renewal and cancellation procedure will be disclosed to you on the 
                        Service.</p>
                        <p>Refunds: To the extent permitted by applicable law, Purchases made via 
                        our website are non-refundable and/or non-exchangeable, unless 
                        otherwise is stated herein or is required by applicable law.</p>
                    </div>
                    <div class="about-detail">
                    <h4>7. Ratings and Reviews</h4>
                        <p>7.1 Users can leave reviews and ratings based on their experiences. </p>
                        <p>7.2 Tradehook moderates reviews but is not responsible for their 
                        accuracy or the consequences of relying on them.</p>
                        <p>7.3 Users agree not to post defamatory, false, or inappropriate reviews.  
                        </p>
                    </div>
                    <div class="about-detail">
                    <h4>8. Privacy </h4>
                        <p>Your use of the platform is subject to our Privacy Policy, which explains 
                        how we collect, use, and protect your data.</p>
                    </div>
                    <div class="about-detail">
                    <h4>9. Contact</h4>
                        <p>If you want to send any notice under these Terms or have any 
                        questions regarding the Service, you may contact us at: 
                        support@tradehook.com.au </p>
                    </div>
                    <div class="about-detail">
                        <p>I HAVE READ THESE TERMS AND AGREE TO ALL OF THE 
                        PROVISIONS CONTAINED ABOVE.</p>
                    </div>
                </div>

            </div>

          
              
                
            </div>
        </div>
    </div>
   

  
    <!-- <section class="about-blue-footer mt-3">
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
                           
                            <a href="#"><img class="me-3 mb-2 social-media-banner" src="../images/googleplay-btn.svg"></a>
                  
                          </div>
                </div>
            </div>
        </div>

    </section> -->


 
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

