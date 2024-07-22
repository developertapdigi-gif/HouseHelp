<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="{{ asset('images/favicon.png') }}" rel="icon" type="image/x-icon">
  <title>@yield('title') | {{config('app.name')}}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <META NAME="robots" CONTENT="noindex,nofollow">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="{{ asset('dashboard/css/dashboard.min.css') }}" rel="stylesheet">
  <link href="{{ asset('dashboard/fortawesome/css/all.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('dashboard/css/custom.css') }}" rel="stylesheet">
@yield('css')
</head>
<body class="g-sidenav-show bg-gray-100">
<div class="min-height-300 bg-primary position-absolute w-100"></div>
  @include('admin.layouts.leftmenu')
  <main class="main-content position-relative border-radius-lg">
      @include('admin.layouts.topmenu')
      @include('admin.layouts.flash-message')  
    <div class="container-fluid py-4">
      @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
      @endif
      @yield('content')
      <footer class="footer pt-3  ">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-lg-between">
                <div class="col-lg-6 mb-lg-0 mb-4">
                    <div class="copyright text-center text-sm text-muted text-lg-start">
                       Copyright © {{date('Y')}} {{config('app.name')}}
                    </div>
                </div>
            </div>
        </div>
      </footer>  
    </div>
</main>
<script src="{{ asset('dashboard/js/jquery.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dashboard/js/popper.min.js') }}"></script>
<script src="{{ asset('dashboard/js/argon.min.js') }}"></script>  
<script src="{{ asset('dashboard/js/sweetalert.min.js') }}"></script>  
<script src="{{ asset('dashboard/js/custom.js') }}"></script>  
@yield('script')
</body>
</html>