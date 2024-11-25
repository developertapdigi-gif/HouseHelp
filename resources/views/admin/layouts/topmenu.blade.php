@php
use App\Models\Notification;

$count = count(Notification::getNotificationsByRecieverId(Auth::user()->id));
@endphp
<div class="container-fluid">
  <button type="button" id="sidebarCollapse" class="fa-bars"></button>
  <!----------------Search Bar start---------->
  <div class="search-bar">
     <!-- <form id="form-search" class="top-search-form d-flex align-items-center" action="" method="POST">
     @csrf
        <input type="text" id="search-top" name="query" placeholder="Search" title="Enter search keyword">
        <div id="user-list"></div>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow search-dropdown" data-bs-popper="none" id="dropdown-search">
                                <li class="dropdown-header">
                                   Option 1
                                </li>
                                <li class="dropdown-header">
                                    Option 2
                                </li>  <li class="dropdown-header">
                                    Option 3
                                </li>
                               

                            </ul>
        <button type="submit" title="Search" id="search-submit"><i class="bi bi-search"></i></button>
     </form> -->
     <input type="text" id="search-input" placeholder="Search..." />
   <div id="search-results"></div>
  </div>
  <!----------------Search Bar end---------->
  <nav class="header-nav ms-auto">
     <ul class="d-flex align-items-center">
        <li class="nav-item dropdown">
           <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" aria-expanded="false">
           <i class="bi bi-bell bell-icon"></i>
           <span class="badge bg-primary badge-number">{{$count}}</span>
           </a><!-- End Notification Icon -->
           <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
              <li class="dropdown-header">
                 You have {{$count}} new notifications
                 <a href="{{route('notifications.index',['isviewed=1'])}}"><span class="badge rounded-pill bg-primary p-2 ms-2">View
                 all</span></a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              @foreach(Notification::getNotificationsByRecieverId(Auth::user()->id) as $notify)
              <li class="notification-item">
               
                 <i class="{{($notify->type == 1)?'bi bi-check-circle text-success':'bi bi-info-circle text-primary'}}"></i>
                 <div>
                  @php
                  $route = "#";
                  if($notify->type == 1 || $notify->type == 3 || $notify->type == 4){
                     $route = route('job.show',$notify->reference_id);
                  }
                  @endphp
                    <a href="{{$route}}"><h4>{{$notify->sender->first_name}}</h4></a>
                    
                    <p>{{mb_strimwidth($notify->message,0,30,'...')}}</p>
                    <p>2 hrs. ago</p>
                 </div>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              @endforeach
              
             
              <li class="dropdown-footer">
                 <a href="{{route('notifications.index',['isviewed=1'])}}">Show all notifications</a>
              </li>
           </ul>
           <!-- End Notification Dropdown Items -->
        </li>
        <!-- End Notification Nav -->
        <li class="nav-item dropdown">
           <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" aria-expanded="false">
           <i class="bi bi-chat-left-text"></i>
           <span class="badge bg-success badge-number">3</span>
           </a><!-- End Messages Icon -->
           <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
              <li class="dropdown-header">
                 You have 3 new messages
                 <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View
                 all</span></a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li class="message-item">
                 <a href="#">
                    <img src="../../images/messages-1.jpg" alt="" class="rounded-circle">
                    <div>
                       <h4>Maria Hudson</h4>
                       <p>Velit asperiores et ducimus soluta repudiandae labore officia est
                          ut...
                       </p>
                       <p>4 hrs. ago</p>
                    </div>
                 </a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li class="message-item">
                 <a href="#">
                    <img src="../../images/messages-2.jpg" alt="" class="rounded-circle">
                    <div>
                       <h4>Anna Nelson</h4>
                       <p>Velit asperiores et ducimus soluta repudiandae labore officia est
                          ut...
                       </p>
                       <p>6 hrs. ago</p>
                    </div>
                 </a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li class="message-item">
                 <a href="#">
                    <img src="../../images/messages-3.jpg" alt="" class="rounded-circle">
                    <div>
                       <h4>David Muldon</h4>
                       <p>Velit asperiores et ducimus soluta repudiandae labore officia est
                          ut...
                       </p>
                       <p>8 hrs. ago</p>
                    </div>
                 </a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li class="dropdown-footer">
                 <a href="#">Show all messages</a>
              </li>
           </ul>
        </li>
        <li class="nav-item dropdown pe-3">
           <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
              data-bs-toggle="dropdown" aria-expanded="false">
              @php               
                           if(Auth::user()->profile_picture && (File::exists(public_path(Auth::user()->profile_picture)))){
                              $thumbnail = asset(Auth::user()->profile_picture);
                           }else{
                              $thumbnail = url('/').'/images/icons/Profile.svg';
                           }                           
            @endphp
           <img src="{{ $thumbnail }}" alt="Profile" class="rounded-circle">
           <span class="d-none d-md-block bi bi-three-dots ps-2"></span>
           </a><!-- End Profile Iamge Icon -->
           <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile"
              data-popper-placement="bottom-end"
              style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(-16px, 38px);">
              <li class="dropdown-header">
                 <h6>{{ Auth::user() ? Auth::user()->first_name : "Kevin Anderson" }}</h6>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li>
                 <a class="dropdown-item d-flex align-items-center" href="{{ route('showprofile') }}">
                 <i class="bi bi-person"></i>
                 <span>My Profile</span>
                 </a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li>
                 <a class="dropdown-item d-flex align-items-center" href="#">
                 <i class="bi bi-question-circle"></i>
                 <span>Need Help?</span>
                 </a>
              </li>
              <li>
                 <hr class="dropdown-divider">
              </li>
              <li>
                 <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                 <i class="bi bi-box-arrow-right"></i>
                 <span>Sign Out</span>
                 </a>
                 <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
              </li>
           </ul>               
        </li>
     </ul>
  </nav>
</div>