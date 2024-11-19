@php
use App\Models\Setting;
$model = Setting::setting();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ $model['favicon'] }}" rel="icon" type="image/x-icon">
    <title>@yield('title') | {{$model['name_of_website']}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <META NAME="robots" CONTENT="noindex,nofollow">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-rating.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.dataTables.min.css') }}">
    <link href="{{ asset('fortawesome/css/all.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('css')
</head>
<body class="index-page">
<div class="wrapper d-flex align-items-stretch">
    <nav id="sidebar">
        @include('admin.layouts.leftmenu')
    </nav>
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light">
            @include('admin.layouts.topmenu')
        </nav>
        @include('flash-message')
        @yield('content')
        <div class="footer"> All Rights Reserved by {{$model['name_of_website']}} @ 2024</div>
    </div>
</div>
<script src="{{ asset('js/jquery.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/sweetalert.min.js') }}"></script>
<script src="{{ asset('js/bootstrap-rating.min.js') }}"></script>
<script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/custom.js') }}"></script>
<script src="{{asset('js/jquery.validate.min.js')}}"></script>
@yield('script')
<div class="loader" style="display: none;"></div>
<script type="text/javascript">
$(document).ready(function(){
  setTimeout(function() { $(".alert").alert('close'); },5000);
});
   var createform = $('#form-search');
   createform.validate({
       ignore: [],
       rules: {
        /* query: {
               required: true,
               minlength: 3,
           }, */
           
       },
   
       submitHandler: function(form) {
        $('#form-search').submit(function (e) {
        e.preventDefault();
        $('#statussubmit').attr("disabled", true).text("Please wait..!");      
        var form = $("#form-search");
        var formData = new FormData(form[0]);
        //$('.loader').show();
        $.ajax({
            method: "POST",
            processData: false,
            contentType: false,
            url:form.attr('action'),
            data: formData,
            success: (response) =>{
              if(response.status==200){
                let resultsHtml = '';
                   if(response.traders){
                        response.traders.forEach(trader => {
                            resultsHtml += '<li>Trader: ${trader.first_name}</div>';
                        });
                   }
                    if(response.agencies){
                        response.agencies.forEach(agency => {
                            resultsHtml += `<li>Agency: ${agency.first_name}</li>`;
                        });
                   }
                   /*if(response.sub_users){
                        response.sub_users.forEach(sub_user => {
                            resultsHtml += `<li>Agency: ${sub_user.first_name}</div>`;
                        });
                   }
                   if(response.posts){
                        response.posts.forEach(post => {
                            resultsHtml += `<li>Job: ${post.title}</div>`;
                        });
                   }
                   if(response.skills){
                        response.skills.forEach(skill => {
                            resultsHtml += `<li>Skill Category: ${skill.name}</div>`;
                        });
                   } */
                  console.log(resultsHtml);
                   $('#dropdown-search').innerHTML(resultsHtml);
                   $('#user-list').innerHTML(resultsHtml);
              }
            },
            error: (response) => {
                 $('.loader').hide();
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
</body>
</html>
