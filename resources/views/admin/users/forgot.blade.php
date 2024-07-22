<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('images/favicon.png') }}" rel="icon" type="image/x-icon">
    <title>{{config('app.name')}} - Reset</title>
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
                            <h3 class="font-weight-bolder">Reset Password</h3>
                            <p class="mb-0">Enter the email address associated with your account to receive one-time password</p>
                        </div>
                        <div class="card-body">
                            @include('admin.layouts.flash-message')  
                            <form role="form" class="text-start" method="POST" action="{{ route('reset.email') }}">
                               @csrf  
                                <label>We will send a recovery link to</label>
                                <div class="mb-3">
                                    <input type="email" name="email" placeholder="Please enter your email" class="form-control @error('email') is-invalid @enderror" aria-label="Email">
                                </div>
                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror 
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary w-100 mt-4 mb-0">Reset password</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer text-center pt-0 px-lg-2 px-1">
                            <p class="mb-4 text-sm mx-auto">
                            Remember your password? <a href="/user/login" class="text-primary font-weight-bold">Sign In</a>
                            </p>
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