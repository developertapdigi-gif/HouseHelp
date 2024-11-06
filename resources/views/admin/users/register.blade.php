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
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ $thumbnail }}" rel="icon" type="image/x-icon">
    <title>{{($model[0]->site_name)??config('app.name')}} - Register</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
    <body>
        @include('flash-message')
        <main role="main" class="container-fluid full-height">
            <div class="row full-height">
                <div class="col-md-6 col-lg-6 col-sm-12 ps-0 pe-0">
                    <div class="left-login-section">
                        <a href="/">
                            <img src="{{ $thumbnail_logo }}" class="login-logo d-sm-block d-md-none"/>
                        </a>
                        <div class="left-login-top-text">
                            <h1>
                                Explore the platform to connect with skilled tradesmen
                            </h1>
                            <p>Discover a hub to connect with right fit tradesmen for your projects</p>
                        </div>
                        <div class="left-login-banner register-banner">
                            <img src="{{ asset('images/psd-images/mobile-small.png') }}" class="img-fluid"/>
                        </div>
                    </div>

                </div>
                <div class="col-md-6 col-lg-6 col-sm-12  relative-box white-background">
                    <div class="right-login-section register-right-section">
                        <a href="/">
                            <img src="{{ $thumbnail_logo }}" class="login-logo d-none d-md-block"/>
                        </a>
                        <div class="login-user-details">
                            Register
                            <form role="form" action="{{ route('user.registerpost') }}" method="POST" class="login-form" id="createform">
                                @csrf
                                <div class="row">
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="fname">First Name</label>
                                             <input type="text" name="first_name" id="fname" class="form-control" value="{{old('first_name')}}">
                                             @error('first_name')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="lname">Last Name</label>
                                             <input type="text" name="last_name" id="lname" class="form-control" value="{{old('last_name')}}">
                                             @error('last_name')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="email">Email</label>
                                             <input type="email" name="email" id="email" class="form-control" placeholder="email@example.com" value="{{old('email')}}">
                                            @error('email')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="Phone">Phone</label>
                                             <input type="text" name="mobile" id="mobile" class="form-control" value="{{old('mobile')}}">
                                             @error('mobile')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="address">Address</label>
                                             <input type="text" name="address" id="address" class="form-control" value="{{old('address')}}">
                                             <input type="hidden" id="latitude" name="latitude" value="">
                                            <input type="hidden" id="longitude" name="longitude" value="">
                                             @error('address')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="abnacn">ABN or ACN</label>
                                             <input type="text" name="abn_acn" id="abnacn" class="form-control" value="{{old('abn_acn')}}">
                                             @error('abn_acn')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                 </div>


                                  <div class="submit-buttons">
                                     <button type="submit" class="btn btn-primary btn-right-margin">Register</button>
                                     <span>Already Account? <a class="skill-link" href="login">Login</a></span>
                                  </div>

                               </form>
                        </div>
                    </div>
                    <div class="reserved">  
                    <p>Terms and Conditions </p>
                    <p>All Rights Reserved by {{($model[0]->site_name)??config('app.name')}} </p></div>
                </div>
              </div>
        </main>
        <script src="{{ asset('js/jquery.js') }}"></script>
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{asset('js/jquery.validate.min.js')}}"></script>
        <style type="text/css">
            .alert{z-index: 99; top: 60px;right:18px; min-width:30%; position: fixed;animation: slideflash 0.5s forwards;     }
            @keyframes slideflash { 100% { top: 30px; }     }
            .error {width: 100%;color: red !important;margin-top: 5px;    }
            @media screen and (max-width: 668px)
            {
                .alert{ left: 10px;right: 10px; }
            }
        </style>
        <script type="text/javascript">
            /* auto close flash message*/
            $(document).ready(function(){
              setTimeout(function() { $(".alert").alert('close'); }, 3000);
            });
        </script>
        <script type="text/javascript" src="//maps.googleapis.com/maps/api/js?key=AIzaSyCrmh8yLjd1qXmwHaN-v9UKNoZ3mtRB6W8&libraries=places,geometry&callback=initialize&loading=async"></script>
<script type="text/javascript">
    function initialize() {
            const input = document.getElementById('address');
            const autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.setComponentRestrictions({
            country: ["in","ae"],
        });
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            $('#latitude').val(place.geometry.location.lat());
            $('#longitude').val(place.geometry.location.lng());
        });
    }
    var createform = $('#createform');
    createform.validate({
        ignore: [],
        rules: {
            first_name: {
                required: true,
            },
            last_name:{
                required: true
            },
            email:{
                required: true
            },
            mobile:{
                required: true
            },
            address:{
                required: true
            },
            abn_acn:{
                required: true
            },
        },
        submitHandler: function(form) {
           form.submit();
        }
    });
</script>
    </body>
</html>
