<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('images/favicon.png') }}" rel="icon" type="image/x-icon">
    <title>Set a New Password</title>
    <link rel="stylesheet" href="{{ asset('dashboard/css/dashboard.min.css') }}">
</head>
<body class="bg-gray-100">   
    <main class="main-content  mt-0">
        <div class="page-header align-items-start min-vh-50 pt-7 pb-9 m-3 border-radius-lg" style="background-image: url('{{ asset("images/signin-cover.jpg") }}');">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 text-center mx-auto">
                        <h1 class="text-white mb-2 mt-5">{{config('app.name')}}</h1>
                    </div>
                </div>
            </div>
        </div>    
        <div class="container">
            <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
                <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
                    <div class="card mt-5">
                        <div class="card-header pb-0 text-start">
                            <h3 class="font-weight-bolder">Set a New Password</h3>
                        </div>
                        <div class="card-body">
                            @include('admin.layouts.flash-message')  
                            <form role="form" class="text-start" method="POST" action="{{ route('reset.setpass') }}">
                               @csrf  
                               <input type="hidden" name="token" value="{{request()->route('token')}}">
                                <div class="mb-3">
                                    <input type="password" name="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror">
                                </div>
                                @error('password')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror 
                                <div class="mb-3">
                                    <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control @error('password_confirmation') is-invalid @enderror">
                                </div>
                                @error('password_confirmation')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary w-100 mt-4 mb-0">Set a New Password</button>
                                </div>
                            </form>
                        </div>                 
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="footer py-5">
        <div class="container">           
            <div class="row">
                <div class="col-8 mx-auto text-center mt-1">
                    <p class="mb-0 text-secondary">Copyright © {{date('Y')}} {{config('app.name')}}</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>