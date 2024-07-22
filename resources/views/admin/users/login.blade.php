<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('images/favicon.png') }}" rel="icon" type="image/x-icon">
    <title>{{config('app.name')}} - Login</title>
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
                            <h3 class="font-weight-bolder">Welcome back</h3>
                            <p class="mb-0">Enter your username and password to sign in</p>
                        </div>
                        <div class="card-body">
                            @include('admin.layouts.flash-message')  
                            <form role="form" class="text-start" method="POST" action="{{ route('user.loginpost') }}">
                               @csrf  
                                <label>Email</label>
                                <div class="mb-3">
                                    <input type="email" name="email" placeholder="Please enter Email or Mobile or GST" class="form-control @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email">
                                </div>
                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <label>Password</label>
                                <div class="mb-3">
                                    <input type="password" name="password" class="form-control @error('email') is-invalid @enderror" placeholder="Password" aria-label="Password">
                                </div>
                                @error('password')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <div class="form-check form-switch">
                                    <input class="form-check-input" name="rememberme" type="checkbox" id="rememberMe" checked="">
                                    <label class="form-check-label" for="rememberMe">Remember me</label>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary w-100 mt-4 mb-0">Sign in</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer text-center pt-0 px-lg-2 px-1">
                            <p class="mb-4 text-sm mx-auto">
                                Forgot Password? <a href="/password/reset" class="text-primary font-weight-bold">Reset</a>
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