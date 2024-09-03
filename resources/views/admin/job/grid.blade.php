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
    <div class="row">
    @foreach($jobs as $_job)
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="job-listing">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3>{{ ucfirst($_job->title) }}</h3>
                        <p>Start Date - <b>{{ date('d M Y',strtotime($_job->start_date)) }}</b></p>
                        <p>End Date - <b>{{ date('d M Y',strtotime($_job->end_date)) }}</b></p>
                    </div>
                    <img title="job logo" src="../images/icons/job-list1.png" />
                </div>
                <div class="amount">{{$_job->minimum_price}} - ${{$_job->maximum_price}}</div>
                <p>No of employees - <b>{{ $_job->number_of_employees}} employess</b></p>
                <div class="address">
                    <img src="../images/icons/address.png" />{{ ucfirst($_job->location) }}
                </div>
                <p class="job-rating">Rating - &nbsp;
                    <div id="full-stars-example" class="d-inline-block">
                        <div class="rating-group">
                            <label aria-label="1 star" class="rating__label" for="rating-1"><i class="rating__icon rating__icon--star fa fa-star"></i></label>          
                            <label aria-label="2 stars" class="rating__label" for="rating-2"><i class="rating__icon rating__icon--star fa fa-star"></i></label>           
                            <label aria-label="3 stars" class="rating__label" for="rating-3"><i class="rating__icon rating__icon--star fa fa-star"></i></label>       
                            <label aria-label="4 stars" class="rating__label" for="rating-4"><i class="rating__icon rating__icon--star fa fa-star"></i></label>        
                            <label aria-label="5 stars" class="rating__label" for="rating-5"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                        </div>
                    </div>
                </p>
                <hr />
                <div class="d-flex justify-content-between align-items-center view-detail">
                <div><i class="bi bi-map-fill"></i><a> View Map</a></div>
                <i class="bi bi-arrow-down-right-circle-fill"></i>
                </div>
            </div>
        </div>
    @endforeach
    </div>       
    <div class="row">
        <div class="col-auto">
            {{ $jobs->links() }}
        </div>         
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