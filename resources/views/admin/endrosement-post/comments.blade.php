@extends('admin.layouts.master')
@section('title','Comment on Post')
@section('content')
<div class="container-fluid middle-content dashboard-content">
<div class="page-title">
	    <h2 class="mobile-hide"><i class="bi  bi-chat-fill"></i>Comments</h2>
	    
	</div>
	<div class="current-notifications">
	    <ul class="notification-list">
			@foreach($comments as $_comment)
			<li>	            <div>
	                <b>{{$_comment->comment}}</b>
	            </div> 
	              
	        </li>
			@endforeach
	       
	    </ul>  
	</div>
	
</div>

@endsection