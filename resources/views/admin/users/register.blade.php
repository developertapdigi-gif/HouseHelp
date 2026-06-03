@php
use App\Models\Setting;
$model = Setting::setting();
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ $model['favicon'] }}" rel="icon" type="image/x-icon">
    <title>{{$model['name_of_website']}} - Register</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
    <body>  
        <main role="main" class="container-fluid full-height">
            <div class="row full-height">
                <div class="col-lg-6 col-12 ps-0 pe-0">
                    <div class="left-login-section">
                        <a href="/" class = "d-flex justify-content-center mb-3"> 
                            <img src="{{ $model['website_logo'] }}" class="login-logo d-md-block d-lg-none" />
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
                <div class=" col-lg-6 col-12  relative-box white-background">
                @include('flash-message')
                    <div class="right-login-section register-right-section">
                        <a href="/">
                            <img src="{{ $model['website_logo'] }}" height="150px" class="login-logo d-none d-lg-block" />
                        </a>
                        <div class="login-user-details">
                            <h4> Register </h4>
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
                                             <input type="email" name="email" id="email" class="form-control" placeholder="" value="{{old('email')}}">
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
                                             <input type="text" name="address" id="address" class="form-control" value="{{old('address')}}" placeholder="">
                                             <input type="hidden" id="latitude" name="latitude" value="{{old('address')}}">
                                            <input type="hidden" id="longitude" name="longitude" value="{{old('address')}}">
                                            <input type="hidden" id="street" name="street" value="{{old('street')}}">
                                            <input type="hidden" id="city" name="city" value="{{old('city')}}">
                                            <input type="hidden" id="pincode" name="pincode" value="{{old('pincode')}}">
                                            <input type="hidden" id="state" name="state" value="{{old('state')}}">
                                            <input type="hidden" id="country" name="country" value="{{old('country')}}">

                                             @error('address')
                                                <div class="alert alert-danger text-danger">{{ $message }}</div>
                                            @enderror
                                         </div>
                                     </div>
                                     <div class="col-lg-6 col-sm-12">
                                         <div class="form-group form-login-group mb-4">
                                             <label for="abnacn">Adhaar Number</label>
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
                    <div class="reserved terms">  
                    <p><a href="{{route('termsCondition')}}">Terms and Conditions</a> </p>
                    <p>All Rights Reserved by {{$model['name_of_website']}} </p></div>
                </div>
              </div>
        </main>
        <script src="{{ asset('js/jquery.js') }}"></script>
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{asset('js/jquery.validate.min.js')}}"></script>
        <style type="text/css">
            
            .error {width: 100%;color: red !important;margin-top: 5px;    }
            
        </style>
        <script type="text/javascript">
           
        </script>
        <script type="text/javascript" src="//maps.googleapis.com/maps/api/js?key={{config('app.places_key')}}&libraries=places,geometry&callback=initialize&loading=async"></script>
<script type="text/javascript">
    function initialize() {
            const input = document.getElementById('address');
            const autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.setComponentRestrictions({
            country: ["au","in"],
        });
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            console.log(place);
            $('#latitude').val(place.geometry.location.lat());
            $('#longitude').val(place.geometry.location.lng());
            for (var i = 0; i < place.address_components.length; i++) {
              for (var j = 0; j < place.address_components[i].types.length; j++) {
                if (place.address_components[i].types[j] == "postal_code") { /* pincode */
                  $('#pincode').val(place.address_components[i].long_name);
                }else  if (place.address_components[i].types[j] == "route") {
                    $('#street').val(place.address_components[i].long_name);
                }else  if (place.address_components[i].types[j] == "locality") {
                    $('#city').val(place.address_components[i].long_name);
                }else if (place.address_components[i].types[j] == "administrative_area_level_1") {
                    $('#state').val(place.address_components[i].long_name);
                }else  if (place.address_components[i].types[j] == "country") {
                    $('#country').val(place.address_components[i].long_name);
                }
              }
            }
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
