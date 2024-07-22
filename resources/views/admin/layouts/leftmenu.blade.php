<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="/">
            <img src="{{ asset('images/favicon.png') }}" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold">{{config('app.name')}}</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav"> 
            <li class="nav-item">
              <a class="nav-link {{Str::contains(url()->current(), 'dashboard') ? 'active' : '' }}" href="{{route('user.dashboard')}}">
                <div class="text-center d-flex align-items-center justify-content-center">
                    <i class="fas fa-tachometer-alt text-blue"></i>
                </div>&nbsp;
                <span class="nav-link-text">Dashboard</span>
              </a>
            </li>
        @role('admin')    
            <li class="nav-item" href="{{route('user.dashboard')}}">
                <a href="{{route('distributor.index')}}" class="nav-link  {{Str::contains(url()->current(), 'distributor') ? 'active' : '' }}">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-chalkboard-teacher text-blue"></i>
                    </div>&nbsp;
                    <span class="nav-link-text ms-1">Distributors</span>
                </a>
              </li>
        @endrole
            <li class="nav-item">             
                <a href="{{route('client.index')}}" class="nav-link {{Str::contains(url()->current(), 'client') ? 'active' : '' }}">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-users text-blue"></i>
                    </div>
                    &nbsp;<span class="nav-link-text ms-1">Clients</span>
                </a>
            </li>
        @role('admin')    
            <li class="nav-item">
                <a href="#" class="nav-link">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-store text-blue"></i>
                    </div>
                    &nbsp;<span class="nav-link-text ms-1">Products</span>
                </a>                
            </li>
        @endrole   
            <li class="nav-item">
                <a href="#" class="nav-link">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-shopping-cart text-yellow"></i>
                    </div>
                    &nbsp;<span class="nav-link-text ms-1">Quations</span>
                </a>                
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-receipt text-yellow"></i>
                    </div>
                    &nbsp;<span class="nav-link-text ms-1">PO</span>
                </a>                
            </li>
        @role('admin')    
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#settings" class="nav-link collapsed {{Str::contains(url()->current(),['segment']) ? 'active' : '' }}" aria-controls="settings" role="button" aria-expanded="false">
                <div class="text-center d-flex align-items-center justify-content-center">
                    <i class="fa fa-cog text-yellow"></i>
                </div>
                    <span class="nav-link-text ms-1">Settings</span>
                </a>
                <div class="collapse" id="settings">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a class="nav-link{{Str::contains(url()->current(),'msegment') ? 'active' : '' }}" href="{{route('msegment.index')}}">
                                <span class="sidenav-mini-icon text-xs"> MS </span>
                                <span class="sidenav-normal">Marketing Segment</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endrole
             <li class="nav-item">                
                <a href="{{ route('user.profile') }}" class="nav-link">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                      
                        <i class="fas fa-id-card  text-yellow"></i>
                    </div>
                    &nbsp;<span class="nav-link-text ms-1">Profile</span>
                </a>
            </li>
            <li class="nav-item">                
                <a href="javascript:void(0);" class="nav-link"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">                  
                    <div class="text-center d-flex align-items-center justify-content-center">
                        <i class="fa fa-power-off text-yellow"></i>
                    </div>
                    &nbsp;<span class="nav-link-text ms-1">Sign Out</span>
                </a>
                <form id="logout-form" action="{{ route('user.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</aside>
