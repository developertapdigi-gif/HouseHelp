@extends('admin.layouts.master')
@section('title','Notifications')
@section('content')
<div class="container-fluid middle-content dashboard-content">
	<div class="page-title">
	    <h2 class="mobile-hide"><i class="bi bi-bell-title"></i>Notifications</h2>
	    
	</div>
	<div class="current-notifications">
	    <!-- <h3> TODAY  <a class="primary-btn blue-button ms-auto" href="{{route('notifications.index')}}"><i class="bi bi-arrow-clockwise"></i>Refresh</a></h3> -->
	    <ul class="notification-list">
			@foreach($notifications as $notify)
			<li>
	            <img class="img-fluid" src="{{($notify->sender->profile_picture)?asset($notify->sender->profile_picture):asset('images/person1.png')}}"/>
	            <div>
	                <b>{{$notify->message}}</b>
	                <p> {{$notify->sender->address}}</p>
	            </div> 
	            <div class="not-time">
	                8 min ago
	            </div>   
	        </li>
			@endforeach
	       
	    </ul>  
	</div>
	<!-- <div class="past-notifications">
	    <h3> YESTERDAY</h3>
	</div>
 	  -->
</div>
@endsection