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
    <title>{{($model[0]->site_name)??config('app.name')}} - Set New Password</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
    <body>
        <main role="main" class="container-fluid full-height">
            <div class="row full-height">
                <div class="col-md-6 col-lg-6 col-sm-12 ps-0 pe-0">
                    <div class="left-login-section">
                        <a href="/user/login">
                            <img src="{{ $thumbnail_logo }}" class="login-logo d-sm-block d-md-none"/>
                        </a>
                        <div class="left-login-top-text">
                            <h1>
                                Explore the Platform To Connect With Skilled Tradesmen
                            </h1>
                            <p>Discover a Hub to Connect with Right Fit Tradesmen for Your Projects</p>
                        </div>
                        <div class="left-login-banner">
                            <img src="{{ asset('images/psd-images/mobile.png') }}" class="img-fluid"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-sm-12  relative-box">
                    <div class="right-login-section">
                        <a href="/user/login">
                            <img src="{{ $thumbnail_logo }}" class="login-logo d-none d-md-block"/>
                        </a>
                        <div class="login-user-details">
                            Set a New Password
                           <form role="form" class="text-start skill-login-form" method="POST" action="{{ route('user.reset.setpass') }}">
                               @csrf 
                               <input type="hidden" name="token" value="{{request()->route('token')}}">
                                <div class="form-group form-login-group mb-4">
                                  <label for="email">Password</label>
                                  <input type="password" name="password" placeholder="" class="form-control @error('password') is-invalid @enderror">
                                   @error('password')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>     
                                <div class="form-group form-login-group mb-4">
                                  <label for="email">Confirm Password</label>
                                  <input type="password" name="password_confirmation" placeholder="" class="form-control @error('password_confirmation') is-invalid @enderror">
                                   @error('password_confirmation')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>                       
                                 <div class="submit-buttons">
                                    <button type="submit" class="btn btn-primary btn-right-margin">Set a New Password</button>
                                 </div>
                              </form>
                        </div>
                    </div>
                    <div class="reserved">All Rights Reserved by {{($model[0]->site_name)??config('app.name')}}  </div>
                </div>
              </div>
        </main>
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>  