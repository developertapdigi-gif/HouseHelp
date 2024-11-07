@extends('website.layouts.master')
@section('title')
Contact Us
@endsection
@section('content')
<div class="top-content banner-outer">
        <div class="row skill-title text-center">
            <h1>
                Contact
            </h1>
            <h3> Connect with us</h3>

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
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
                                <p>Support@tradehook.com</p>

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
                    <form action="{{ route('submitform')}}" class="no-label-form" id="createform"  method="POST">
                        @csrf
                        <div class="row">
                            <div class="mb-2 mt-2 col-md-6">
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_nameInput" placeholder="First Name" name="first_name">
                                <div class="invalid-feedback" id="first_nameError"></div>
                            </div>
                            <div class="mb-2 mt-2 col-md-6">
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_nameInput" placeholder="Last Name" name="last_name">
                                <div class="invalid-feedback" id="last_nameError"></div>
                            </div>
                        </div>
                        <div class="mb-3 mt-2 col-md-12">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="emailInput" placeholder="Email" name="email">
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>
                        <div class="mb-3 mt-2 col-md-12">
                            <input type="phone" class="form-control @error('phone') is-invalid @enderror" id="phoneInput" placeholder="Phone" name="phone">
                            <div class="invalid-feedback" id="phoneError"></div>
                        </div>
                        <div class="mb-3 mt-3 col-md-12">
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subjectInput" placeholder="Subject" name="subject">
                            <div class="invalid-feedback" id="subjectError"></div>
                        </div>
                        <div class="mb-3 mt-3 col-md-12">
                            <textarea type="text" class="form-control @error('message') is-invalid @enderror" id="messageInput" placeholder="Message" col="5" name="message"></textarea>
                            <div class="invalid-feedback" id="messageError"></div>
                        </div>                        
                        <button type="submit" class="btn btn-primary mt-4 w-100" id="statussubmit">Send Message</button>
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
<script src="{{asset('js/sweetalert.min.js')}}"></script>
<script src="{{asset('js/jquery.validate.min.js')}}"></script>
<script type="text/javascript">
    var createform = $('#createform');
   createform.validate({
       ignore: [],
       rules: {
        first_name: {
               required: true,
               minlength: 3,
           },
           last_name: {
               required: true,
               minlength: 3,
           },
           email: {
               required: true,
           },
           phone: {
               required: true,
           },
           subject: {
               required: true,
           },
           message: {
               required: true,
               minlength: 3,
           },
       },
   
       submitHandler: function(form) {
        $('#createform').submit(function (e) {
        e.preventDefault();
        $('#statussubmit').attr("disabled", true).text("Please wait..!");      
        var form = $("#createform");
        var formData = new FormData(form[0]);
        $(".invalid-feedback").text("");
        $("#createform input").removeClass("is-invalid");
        $('.loader').show();
        $.ajax({
            method: "POST",
            processData: false,
            contentType: false,
            url:form.attr('action'),
            data: formData,
            success: (response) =>{
             $('.loader').hide();
              if(response.status==200){
                $('form#createform').trigger("reset");
                $('#statussubmit').attr("disabled", false).text("Submit");                            
                  Swal.fire({                       
                   icon: "success",
                   title: "Success!",
                   text: response.message,
                   timer:3000
                 });     
                ajax_table.ajax.reload();
              }
            },
            error: (response) => {
                 $('.loader').hide();
                $('#statussubmit').attr("disabled", false).text("Submit");
                if(response.status === 422) {
                    var errors = $.parseJSON(response.responseText).errors;
                    Object.keys(errors).forEach(function (key) {                
                        $("#" + key + "Input").addClass("is-invalid");
                        $("#" + key + "Error").text(errors[key][0]);
                    });
                } else {
                   window.location.reload();
                }
            }
        })
});
       }
   });

</script>
@endsection