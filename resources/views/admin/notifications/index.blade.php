@extends('admin.layouts.master')
@section('title','Notifications')
@section('content')
<div class="container-fluid middle-content dashboard-content">
	<div class="page-title">
	    <h2 class="mobile-hide"><i class="bi bi-bell-title"></i>Notifications</h2>
	    
	</div>
	<div class="current-notifications">
	    <h3> TODAY  <a class="primary-btn blue-button ms-auto" href="{{route('notifications.index')}}"><i class="bi bi-arrow-clockwise"></i>Refresh</a></h3>
	    <ul class="notification-list">
	        <li>
	            <img class="img-fluid" src="../../images/person1.png"/>
	            <div>
	                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
	                <p> 40 E 7th St, New York, NY 10003, USA</p>
	            </div> 
	            <div class="not-time">
	                8 min ago
	            </div>   
	        </li>
	        <li>
	            <img class="img-fluid" src="../../images/person2.png"/>
	            <div>
	                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
	                <p> 40 E 7th St, New York, NY 10003, USA</p>
	            </div> 
	            <div class="not-time">
	                8 min ago
	            </div>   
	        </li>
	        <li>
	            <img src="../../images/person1.png"/>
	            <div>
	                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
	                <p> 40 E 7th St, New York, NY 10003, USA</p>
	            </div> 
	            <div class="not-time">
	                8 min ago
	            </div>   
	        </li>
	    </ul>  
	</div>
	<div class="past-notifications">
	    <h3> YESTERDAY</h3>
	</div>
 	<ul class="notification-list">
        <li>
            <img src="../../images/person1.png"/>
            <div>
                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
                <p> 40 E 7th St, New York, NY 10003, USA</p>
            </div> 
            <div class="not-time">
                8 min ago
            </div>   
        </li>
        <li>
            <img src="../../images/person2.png"/>
            <div>
                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
                <p> 40 E 7th St, New York, NY 10003, USA</p>
            </div> 
            <div class="not-time">
                8 min ago
            </div>   
        </li>
        <li>
            <img src="../../images/person3.png"/>
            <div>
                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
                <p> 40 E 7th St, New York, NY 10003, USA</p>
            </div> 
            <div class="not-time">
                8 min ago
            </div>   
        </li>
        <li>
            <img src="../../images/person1.png"/>
            <div>
                <b>Wall Painting Position: Kevin King has applied at fieworks Agency. Your prompt review of his application is appreciated. Thank you for your attention.</b>
                <p> 40 E 7th St, New York, NY 10003, USA</p>
            </div> 
            <div class="not-time">
                8 min ago
            </div>   
        </li>            
    </ul>  
</div>
@endsection