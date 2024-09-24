@php 
use App\Models\Setting;
$condition = 'id>0';
$setting = Setting::whereRaw($condition)->orderby('id', 'desc')->paginate(1); 
if(count($setting))
$setting_link = route("setting.edit", $setting[0]->id);
else
$setting_link = route('setting.create');
@endphp
<h1><a href="{{url('/')}}" class="logo">
    <img src="{{ asset('images/logo-small.png') }}" /></a>
</h1>
<ul class="list-unstyled components mb-5">
    @hasrole('admin')
    <li class="{{Str::contains(url()->current(), 'dashboard') ? 'active' : '' }}">
        <a href="/dashboard">
        <i class="dashboard-icon"></i>
        <span> Dashboard</span></a>
    </li>
    @else
    <li class="{{Str::contains(url()->current(), 'dashboard') ? 'active' : '' }}">
        <a href="{{ route('dashboard') }}">
        <i class="dashboard-icon"></i>
        <span> Dashboard</span></a>
    </li>
    <li class="{{Str::endSWith(url()->current(), 'job/create') ? 'active' : '' }}">
        <a href="{{ route('job.create') }}">
            <i class="post-icon"></i>
            <span class="fa fa-jobs"></span> Post New Job
        </a>
    </li>
    @endhasrole
    
    <li class="{{Str::endSWith(url()->current(), 'job') ? 'active' : '' }}">
        <a href="{{ route('job.index') }}">
            <i class="jobs-icon"></i>
            <span class="fa fa-jobs"></span> jobs
        </a>
    </li>
    @hasrole('admin')
        <li class="{{Str::contains(url()->current(), 'trader') ? 'active' : '' }}">
            <a href="{{ route('trader.index') }}">
                <i class="employees-icon"></i>
                <span class="fa fa-jobs"></span> Traders Employees
            </a>
        </li>
        <li class="{{Str::contains(url()->current(), 'agency') ? 'active' : '' }}">
        <a href="{{ route('agency.index') }}">
            <i class="agencies-icon"></i>
            <span class="fa fa-jobs"></span> Agencies
        </a>
    </li>
    <li>
        <a href="#">
            <i class="post-icon"></i>
            <span class="fa fa-jobs"></span> Post Over Wall
        </a>
    </li>
    @else
    <li>
        <a href="#">
            <i class="agencies-icon"></i>
            <span class="fa fa-jobs"></span> Endrosement Posts
        </a>
    </li>
    <li class="{{Str::contains(url()->current(), 'agent') ? 'active' : '' }}">
        <a href="{{route('agent.index')}}">
            <i class="employees-icon"></i>
            <span class="fa fa-jobs"></span> Agents
        </a>
    </li>
    <div class="leftnav navmenu">
    <li class="dropdown" class="{{Str::contains(url()->current(), 'subscription') ? 'active' : '' }}">
                    <a href="#">
                        <i class="subsription-icon"></i>
                        <span class="fa fa-jobs"></span> Subscription</a>
                        <ul cllass="dropdown-menu leftnav-deepmenu">
                            <li><a href="{{ route('subscription.index') }}">Plans</a></li>
                            <li><a href="{{route('subscriber.view')}}">Subscribers</a></li>
                          </ul>
                </li>
</div>
    <li class="{{Str::contains(url()->current(), 'subscription') ? 'active' : '' }}">
        <a href="">
            <i class="subsription-icon"></i>
            <span class="fa fa-jobs"></span> Subscription
        </a>
    </li>
    @endhasrole 
    
    @hasrole('admin')     
    <!-- <li class="{{Str::contains(url()->current(), 'plans') ? 'active' : '' }}">
        <a href="{{ route('plans.index') }}">
            <i class="subsription-icon"></i>
            <span class="fa fa-jobs"></span> Subscription
        </a>
    </li> -->
    <li class="dropdown" class="{{Str::contains(url()->current(), 'plans') ? 'active' : '' }}">
                    <a href="#">
                        <i class="subsription-icon"></i>
                        <span class="fa fa-jobs"></span> Subscription</a>
                        <ul cllass="dropdown-menu leftnav-deepmenu">
                            <li><a href="{{ route('plans.index') }}">Plans</a></li>
                            <li><a href="{{ route('subscriber.view') }}">Subscribers</a></li>
                          </ul>
                </li>
    <li class="{{Str::contains(url()->current(), 'skill-categories') ? 'active' : '' }}">
        <a href="{{ route('skill-categories.index') }}">
            <i class="skill-icon"></i>
            <span class="fa fa-jobs"></span> Skill Categories
        </a>
    </li>
    <li class="{{Str::contains(url()->current(), 'badges') ? 'active' : '' }}">
        <a href="{{ route('badges.index') }}">
            <i class="badges-icon"></i>
            <span class="fa fa-jobs"></span> Badges
        </a>
    </li>
    <li class="{{Str::contains(url()->current(), 'setting') ? 'active' : '' }}">
        <a href="{{ $setting_link }}">
            <i class="setting-icon"></i>
             Setting
        </a>
    </li>
    @else
    @endhasrole
    
    <li class="{{Str::contains(url()->current(), 'profile') ? 'active' : '' }}">
        <a href="{{ route('showprofile') }}">
            <i class="profile-icon"></i>
            <span class="fa fa-jobs"></span> Profile
        </a>
    </li>
</ul>
<div class="aside-footer">
    <ul class="list-unstyled components">
    <li>
         <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="logout-icon"></i>
            <span class="fa fa-jobs"></span> Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
    </li>
    </ul>
</div>