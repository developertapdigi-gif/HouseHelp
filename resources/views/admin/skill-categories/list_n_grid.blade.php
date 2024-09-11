@extends('admin.layouts.master')
@section('title','Skill Categories')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title mobile-page-title pb-3">
        <h2 class="desktop-content"><i class="skill-black"></i>Skill Categories</h2>
        <div class="middle-title job-middle-title">
            
        </div>
        <h2 class="mobile-content"><i class="skill-black"></i>Skill Categories</h2>
        
        <div class="right-filter job-right-filter">
        <a class="btn-primary" href="{{route('skill-categories.create')}}"> <i class="bi bi-plus-lg"></i> New Skill Category</a><br/>
         
        </div>
     
    </div>
    <div class="d-flex justify-content-end pb-2">
         <a data-bs-toggle="collapse" href="#filtorDropdown" class="filter-text">
                <i class="bi bi-sliders"></i>
                <b>Filter</b>
        </a> | &nbsp; Showing {{$skill_categories->total()}} Skill Categories Results
            
            <ul id="filtorDropdown" class="collapse dropdown-menu dropdown-menu-end mt-5 dropdown-menu-left-arrow notifications">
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
    <div class="skill-table-heading">
    <div class="d-flex">
        
        
    </div>

    <div class="table-responsive-lg">
            <table class="table align-middle table-row-dashed fs-6 gy-5 skill-table-list" id="ajax_table">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Created On</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    <!--div class="skill-table-pagintion d-flex">       
        {{ $skill_categories->links() }}        
    </div-->   
@else
    <div class="row">
        @foreach($skill_categories as $_skill)
        <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>{{$_skill->name}}</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <a  href="{{route('skill-categories.edit',$_skill->id)}}"><i class="bi bi-pencil-square"></i></a>
                            </div>
                            @if($_skill->status == '1')
                            <a href="{{route('skill-categories.changestatus',$_skill->id)}}" class="primary-btn grey-button"><i class="bi bi-x cross-icon"></i>Deactivate</a>
                            @else
                            <a href="{{route('skill-categories.changestatus',$_skill->id)}}" class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</a>
                            @endif
                            <button class="primary-btn black-button" onclick="deleteRecord({{$_skill->id}})" ><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>
                    </div>
        @endforeach
    </div>       
    <div class="row">
        <div class="skill-table-pagintion grid-pagintion  d-flex">
            {{ $skill_categories->links() }}
        </div>         
    </div>
@endif     
</div>
@endsection
@section('script')
<script type="text/javascript">
        var ajax_table;
$(document).ready(function() {
    ajax_table = $('#ajax_table').DataTable({
          processing: true,
          serverSide: true,
          order: [[0, 'desc']],
          ajax: {
            url:"{{route('fetch.skill-categories')}}",
          },
          columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'status' },
            { data: 'created_at' },
            { data: 'buttons' }
        ]
    });
   // ajax_table.column( 0 ).visible( false );
});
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
                var url = "{{ route('skill-categories.destroy', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    headers: {
                        "X-CSRF-Token": "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "DELETE",
                    success: function(response) {
                        ajax_table.ajax.reload();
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