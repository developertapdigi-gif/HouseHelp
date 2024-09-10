@extends('admin.layouts.master')
@section('title','Agents')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title mobile-page-title">
        <h2 class="desktop-content"><i class="traders-black"></i>Agents/Sub Users</h2>
        <div class="middle-title job-middle-title">
        
        </div>
        <h2 class="mobile-content"><i class="traders-black"></i>Agents/Sub Users</h2>
        <div class="right-title  me-0">
        <a href="{{ route('agent.create') }}" class="btn-primary">
                <i class="bi bi-plus-lg"></i>New Agents
            </a>
            
        </div>
</div>
        <div class="d-flex justify-content-end pb-2">
        <a data-bs-toggle="dropdown" href="#filtorDropdown" class="filter-text dropdown-toggle" id="filter" aria-expanded="false">
            	<i class="bi bi-sliders"></i>
            	<b>Filter</b>
        	</a> &nbsp;  | &nbsp; Showing {{$agents->total()}} Agents Results
            <ul id="filtorDropdown" class="collapse dropdown-menu dropdown-menu-end  dropdown-menu-left-arrow notifications">
                <li class="dropdown-header">
                	<form method="GET" action="{{ request()->fullUrl() }}" id="form_check">
                		<input type="hidden" name="page" value="{{request()->page}}">
	                    <div class="form-check filter-block">
	                        <input class="form-check-input mode_radio" type="checkbox" name="mode" value="list" id="flexCheckDefault">
	                        <label class="form-check-label" for="flexCheckDefault">
	                            List View
	                        </label>
	                    </div>
	                    <div class="form-check filter-block">
	                        <input class="form-check-input mode_radio" type="checkbox" name="mode" value="grid" id="flexCheckDefault">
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
   
@if(!request()->mode || request()->mode=='list')
    <div class="skill-table-heading ps-4">Sub Users</div>
    <div class="table-responsive-lg">
        <table class="table skill-table-list">
            <thead>
                <tr>
                    <th></th>
                    <th>SR no.</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($agents as $_agent)
                <tr>
                @php               
                           if($_agent->logo && (File::exists(public_path($_agent->logo)))){
                              $thumbnail = asset($_agent->logo);
                           }else{
                              $thumbnail = url('/').'/images/company-name.png';
                           }                           
                        @endphp
                    <td><img title="job logo" src="{{$thumbnail}}" height="50px" /></td>
                    <td>{{ ucfirst($_agent->id) }}</td>
                    <td>{{ ucfirst(($_agent->agency_name)?$_agent->agency_name:$_agent->first_name) }}</td>
                    <td>{{ mb_strimwidth(ucfirst($_agent->address),0,30,'...') }}</td>
                    <td>{{ ucfirst($_agent->email) }}</td>
                    <td>{{$_agent->getStatusShow($_agent->status)}}</td>
                    <td class="text-center">
                    
                        <button type="button" id="button-attribute" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord({{$_agent->id}},{{$_agent->status}})" data = "{{$_agent->status}}">
                        <i class="skill-table-action bi bi-x-lg {{($_agent->status == 0? 'd-none' : '')}}" id="close" ></i>
                        <i class="skill-table-action bi bi-check skill-tooltip {{($_agent->status == 1? 'd-none' : '')}}" id="check"></i>
                    </button>
                        <a href="{{ route('agent.show',$_agent->id) }}"><i class="skill-table-action bi bi-eye-fill"></i></a>
                        <a class="btn btn-icon btn-sm btn-color-dark" href="{{ route('agent.edit',$_agent->id) }}"><i class="skill-table-action bi-pencil-square"></i></a>
                        <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action bi-trash3-fill"></i></button>
                    </td>
                </tr>
               @endforeach
            </tbody>
        </table>
    </div>
    <div class="skill-table-pagintion d-flex">       
        {{ $agents->links() }}        
    </div>   
@else
	<div class="row">
	    @foreach($agents as $_agent)
	        <div class="col-md-6 col-lg-4 col-xl-3">
	            <div class="job-listing">
	                <div class="d-flex justify-content-between align-items-start">
	                    <div>
	                        <h3>{{ ucfirst(($_agent->agency_name)?$_agent->agency_name:$_agent->first_name) }}</h3>
	                        <p>Job Completed - <b>{{ ($_agent->no_of_jobs)?$_agent->no_of_jobs:'10'}}</b></p>
	                    </div>
                        @php               
                           if($_agent->logo && (File::exists(public_path($_agent->logo)))){
                              $thumbnail = asset($_agent->logo);
                           }else{
                              $thumbnail = url('/').'/images/company-name.png';
                           }                           
                        @endphp
	                    <img title="job logo" src="{{$thumbnail}}" height="50px" />
	                </div>
	                <div class="amount"></div>
	                <p>Skill - <b>{{ ($_agent->hired_employees)?$_agent->hired_employees:'Painter'}}</b></p>
                    <p>Badge - <b>{{ ($_agent->hired_employees)?$_agent->hired_employees:'Experience'}}</b></p>
	                <div class="address">
	                    <img src="../images/icons/address.png" />{{ ucfirst($_agent->address) }}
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
                    @if($_agent->status == 1)
	                <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord({{$_agent->id}},{{$_agent->status}})">
                       
                        <i class="skill-table-action bi bi-x-lg"></i>
                        </button>
                        @else
                        <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord({{$_agent->id}},{{$_agent->status}})">
                       
                        <i class="skill-table-action bi bi-check skill-tooltip"></i>
                        </button>
                        
                        @endif
                        
                    
	                <a href="{{ route('agent.show',$_agent->id) }}"><i class="bi bi-arrow-down-right-circle-fill"></i></a>
	                </div>
	            </div>
	        </div>
	    @endforeach
    </div>       
    <div class="row">
        <div class="col-auto">
            {{ $agents->links() }}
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
    if(status == 1){
        popMessage = "Do you want to block this account?";
    }else{
        popMessage = "Do you want to approve this account?";
    }
        Swal.fire({
            text:  popMessage,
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
                var url = "{{ route('agent.changestatus', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    success: function(response) {
                        if(status == 1){
                            $("#close").removeClass("d-none");
                            $("#check").addClass("d-none");
                            $("#button-attribute").attr("data", status);
                        }else{
                            $("#check").removeClass("d-none");
                            $("#close").addClass("d-none");
                            $("#button-attribute").attr("data", status);
                        }
                        //ajax_table.ajax.reload();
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
function deleteRecord(id) {
    if (id) {
        Swal.fire({
            text: "{{ __('Are you sure you want to delete ?') }}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "Yes, Delete!",
            cancelButtonText: "No, Cancel",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-secondary",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var url = "{{ route('agent.destroy', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    headers: {
                        "X-CSRF-Token": "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "DELETE",
                    success: function(response) {
                        window.reload();
                        if (response.data) {
                            Swal.fire("Done!", "Deleted Successfully.", "success");
                        } else {
                            Swal.fire("Error Deleting!", "This row cannot be deleted",
                                "error");
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        Swal.fire("Error Deleting!", "Error, Please Try Again", "error");
                    }
                });
            }
        });
    }
}
</script>
@endsection