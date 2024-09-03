@extends('admin.layouts.master')
@section('title','Jobs')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title mobile-page-title">
        <h2 class="desktop-content"><i class="jobs-black"></i>Jobs</h2>
        <div class="middle-title job-middle-title">
            <button class="primary-btn blue-button">Ongoing</button>
            <button class="primary-btn white-button">Upcoming</button>
            <button class="primary-btn white-button">New</button>
            <button class="primary-btn white-button">Completed</button>
        </div>
        <h2 class="mobile-content"><i class="jobs-black"></i>Jobs</h2>
        <div class="right-filter job-right-filter">
            <a data-bs-toggle="collapse" href="#filtorDropdown" class="filter-text">
            	<i class="bi bi-sliders"></i>
            	<b>Filter</b>
        	</a> | &nbsp; Showing {{$jobs->total()}} Results
            <ul id="filtorDropdown" class="collapse dropdown-menu dropdown-menu-end  dropdown-menu-left-arrow notifications">
                <li class="dropdown-header">
                    <div class="form-check filter-block">
                        <input class="form-check-input mode_radio" type="radio" name="mode" value="list" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                            List View
                        </label>
                    </div>
                    <div class="form-check filter-block">
                        <input class="form-check-input mode_radio" type="radio" name="mode" value="grid" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                            Grid View
                        </label>
                    </div>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li class="notification-item">
                    <div>
                        <b>Skill Category</b>
                        <select class="form-select mt-1">
                            <option>Painter</option>
                        </select>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="skill-table-heading">Ongoing Jobs</div>
    <div class="table-responsive-lg">
        <table class="table skill-table-list">
            <thead>
                <tr>
                    <th>Job Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Loaction</th>
                    <th>No of Employees</th>
                    <th>Payment Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($jobs as $_job)
                <tr>
                    <td>{{ ucfirst($_job->title) }}</td>
                    <td>{{ date('d M Y',strtotime($_job->start_date)) }}</td>
                    <td>{{ date('d M Y',strtotime($_job->end_date)) }}</td>
                    <td>{{ ucfirst($_job->location) }}</td>
                    <td>{{  $_job->number_of_employees }}</td>
                    <td>
                        <i class="skill-table-action bi bi-geo-alt-fill"></i>
                        <a href="{{ route('job.show',$_job->id) }}"><i class="skill-table-action bi bi-eye-fill"></i></a>
                    </td>
                </tr>
               @endforeach
            </tbody>
        </table>
    </div>
    <div class="skill-table-pagintion d-flex">       
        {{ $jobs->links() }}        
    </div>       
</div>
@endsection
@section('script')
<script type="text/javascript">
$(function(){
    $(".mode_radio").change(function(){
        var selected = this.value;
        if(selected=='grid'){
            var url  = "{{ html_entity_decode(request()->fullUrlWithQuery(['mode' => 'grid'])) }}";         
        }else{
            var url  = "{{ html_entity_decode(request()->fullUrlWithQuery(['mode' => 'list'])) }}";         
        }
        window.location = url;
    });
});
</script>
@endsection