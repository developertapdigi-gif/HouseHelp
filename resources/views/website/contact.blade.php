@extends('website.layouts.master')
@section('content')
<div class="top-content banner-outer">
        <div class="row skill-title text-center">
            <h1>
                Contact
            </h1>
            <h3> Connect with us</h3>

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li>Home <i class="bi bi-arrow-right"></i></li>
                <li>Contact</li>
            </ul>
        </div>
    </div>

    <div class="container-fluid">
        <div class="mid-content skill-about-content">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <div class="contact-left-content">
                        <h4> Get In Touch</h4>
                        <p class="mt-1 regular-grey-txt">Nam erat orci, dictum eu iaculis a,
                            scelerisque commodo risus. Mauris eu egestas ipsum. In hac habitasse platea dictumst. Duis
                            in consequat finibus est.</p>
                        <div class="skill-tiles d-flex">
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <b class="black-tile-txt">Phone Number</b>
                                <p>789 789 4545</p>

                            </div>
                        </div>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <b class="black-tile-txt">Email Address</b>
                                <p>Support@skillhouse.com</p>

                            </div>
                        </div>

                        <div class="skill-tiles d-flex">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div>
                                <b class="black-tile-txt">Address</b>
                                <p>21 Rose Street. POWELLTOWN, Victoria(VIC), Bayview Road. PIMBAACLA, Australia(SA)
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <h4>You Have Problem? Feal Free Contact Us</h4>

                    <form action="{{ route('submitform')}}" class="no-label-form" id="createform" enctype="multipart/form-data">
                        @csrf
                        <div class="row">

                            <div class="mb-2 mt-2 col-md-6">
                                <input type="text" class="form-control" id="fname" placeholder="First Name"
                                    name="fname">
                            </div>
                            <div class="mb-2 mt-2 col-md-6">
                                <input type="text" class="form-control" id="lname" placeholder="Last Name" name="lname">
                            </div>

                        </div>
                        <div class="mb-3 mt-2 col-md-12">
                            <input type="email" class="form-control" id="email" placeholder="Email" name="email">
                        </div>
                        <div class="mb-3 mt-2 col-md-12">
                            <input type="phone" class="form-control" id="phone" placeholder="Phone" name="phone">
                        </div>
                        <div class="mb-3 mt-3 col-md-12">
                            <input type="text" class="form-control" id="subject" placeholder="Subject" name="subject">
                        </div>
                        <div class="mb-3 mt-3 col-md-12">
                            <textarea type="text" class="form-control" id="message" placeholder="Message" col="5" name="message"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary mt-4 w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
   

   
  
    <section class="blue-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h3>Find skilled tradesman and meet best skilled persons.</h3>
                    <p>Explore platform to connect with expert tradesman</p>
                </div>
                <div class="col-md-4">
                <a href="{{ route('user.register') }}"><button class="skill-primary-btn white-btn strt-now">Start Now <p class="blue-circle"><img
                                src="../images/icons/start-now.png" /></p></button></a>

                </div>
            </div>
        </div>

    </section>

@endsection
@section('script')
<script src="{{ asset('js/custom.js') }}"></script>
<script src="{{asset('js/jquery.validate.min.js')}}"></script>
<script type="text/javascript">
/********* Validation start from here ***********/
 var createform = $('#createform');
    createform.validate({
        ignore: [],
        rules: {
            fname: {
                required: true,
                minlength: 3
            },
            lname:{
                required: true
            },
            
        },
        submitHandler: function(form) {
           form.submit();
        }
    });
    
</script>

@endsection