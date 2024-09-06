@extends('admin.layouts.master')
@section('title','Agencies')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title mobile-page-title">
        <h2 class="desktop-content"><i class="jobs-black"></i>Agencies</h2>
        <div class="middle-title job-middle-title">
        	
        </div>
        <h2 class="mobile-content"><i class="jobs-black"></i>Agencies</h2>
        <div class="right-title  me-0">
            <a href="{{ route('agency.create') }}" class="text-white">
                <button class="primary-btn blue-button"><i class="icon-plus"></i>New Agency</button>
            </a>
        </div>
        <div class="right-filter job-right-filter">
            <a data-bs-toggle="collapse" href="#filtorDropdown" class="filter-text">
            	<i class="bi bi-sliders"></i>
            	<b>Filter</b>
        	</a> | &nbsp; Showing {{$agencies->total()}} for Agencies Results
            <ul id="filtorDropdown" class="collapse dropdown-menu dropdown-menu-end  dropdown-menu-left-arrow notifications">
                <li class="dropdown-header">
                	<form method="GET" action="{{ request()->fullUrl() }}" id="form_check">
                		<input type="hidden" name="page" value="{{request()->page}}">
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
                    </form>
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
@if(request()->mode=='list')
    <div class="skill-table-heading">
    <div class="d-flex">
        <div class="search-bar-table">
                        <form class="top-search-form d-flex align-items-center" method="POST" action="#">
                            <input type="text" name="query" placeholder="Search" title="Enter search keyword">
                            <button type="submit" title="Search"><i class="bi bi-search"></i></button>
                        </form>
        </div>
        <div class="sort-btns ms-auto">
        <button class="primary-btn white-grey-btn"> <i class="bi bi-star"></i>Rating <i class="bi bi-chevron-down"></i></button>
        <button class="primary-btn white-grey-btn"> <i class="bi bi-graph-up-arrow"></i>Reports <i class="bi bi-chevron-down"></i></button>
        <button class="primary-btn white-grey-btn"> <i class="bi bi-tools"></i>Jobs <i class="bi bi-chevron-down"></i></button>
        <button class="primary-btn white-grey-btn"> <i  class="bi bi-award"></i>Badge <i class="bi bi-chevron-down"></i></button>
        </div>
    </div>

    <div class="table-responsive-lg">
        <table class="table skill-table-list">
            <thead>
                <tr>
                    <th></th>
                    <th>Name</th>
                    <th>Loaction</th>
                    <th>Hired Employees</th>
                    <th>No of Jobs</th>
                    <th>Rating</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($agencies as $_agency)
                <tr>
                    <td><img title="job logo" src="{{($_agency->logo)?asset($_agency->logo):asset('/images/icons/job-list1.png')}}" height="50px" /></td>
                    <td>{{ ucfirst(($_agency->agency_name)?$_agency->agency_name:$_agency->first_name) }}</td>
                    <td>{{ ucfirst($_agency->address) }}</td>
                    <td>{{  ($_agency->number_of_employees)?$_agency->number_of_employees:'N/A' }}</td>
                    <td>N/A</td>
                    <td>
                    <div id="full-stars-example" class="d-inline-block">
	                        <div class="rating-group">
	                            <label aria-label="1 star" class="rating__label" for="rating-1"><i class="rating__icon rating__icon--star fa fa-star"></i></label>          
	                            <label aria-label="2 stars" class="rating__label" for="rating-2"><i class="rating__icon rating__icon--star fa fa-star"></i></label>           
	                            <label aria-label="3 stars" class="rating__label" for="rating-3"><i class="rating__icon rating__icon--star fa fa-star"></i></label>       
	                            <label aria-label="4 stars" class="rating__label" for="rating-4"><i class="rating__icon rating__icon--star fa fa-star"></i></label>        
	                            <label aria-label="5 stars" class="rating__label" for="rating-5"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
	                        </div>
	                    </div>
                    </td>
                    <td>
                    <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord({{$_agency->id}},{{$_agency->status}})"><i class="fas fa-check"></i></button>
                        <a href="{{ route('agency.show',$_agency->id) }}"><i class="skill-table-action bi bi-eye-fill"></i></a>
                    </td>
                </tr>
               @endforeach
            </tbody>
        </table>
    </div>
    <div class="skill-table-pagintion d-flex">       
        {{ $agencies->links() }}        
    </div>   
@else
	<div class="row">
	    @foreach($agencies as $_agency)
	        <div class="col-md-6 col-lg-4 col-xl-3">
	            <div class="job-listing">
	                <div class="d-flex justify-content-between align-items-start">
	                    <div>
	                        <h3>{{ ucfirst(($_agency->agency_name)?$_agency->agency_name:$_agency->first_name) }}</h3>
	                        <p>No of Jobs - <b>{{ ($_agency->no_of_jobs)?$_agency->no_of_jobs:'10'}}</b></p>
	                    </div>
	                    <img title="job logo" src="{{($_agency->logo)?asset($_agency->logo):asset('/images/icons/job-list1.png')}}" height="50px" />
	                </div>
	                <div class="amount"></div>
	                <p>Hired Employees - <b>{{ ($_agency->hired_employees)?$_agency->hired_employees:'10'}} employess</b></p>
	                <div class="address">
	                    <img src="../images/icons/address.png" />{{ ucfirst($_agency->address) }}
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
	                <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord({{$_agency->id}},{{$_agency->status}})"><i class="fas fa-check"></i></button>
	                <a href="{{ route('agency.show',$_agency->id) }}"><i class="bi bi-arrow-down-right-circle-fill"></i></a>
	                </div>
	            </div>
	        </div>
	    @endforeach
    </div>       
    <div class="row">
        <div class="col-auto">
            {{ $agencies->links() }}
        </div>         
    </div>
@endif     
</div>
@endsection
@section('script')
<script type="text/javascript">
$(function(){
    $(".mode_radio").change(function(){
	    $('#form_check').submit();
    });
});
function activateRecord(id,status){
    if(id){
        Swal.fire({
            text: "{{ __('Are you sure you want to change the status ?') }}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "Yes, Change!",
            cancelButtonText: "No, Cancel",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-secondary",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var url = "{{ route('agency.changestatus', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    success: function(response) {
                        ajax_table.ajax.reload();
                        if (response.data) {
                            Swal.fire("Done!", "Changed Successfully.", "success");
                        } else {
                            Swal.fire("Error!", "This row cannot be chnaged",
                                "error");
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        Swal.fire("Error!", "Error, Please Try Again", "error");
                    }
                });
            }
        });
    }
}
</script>
@endsection