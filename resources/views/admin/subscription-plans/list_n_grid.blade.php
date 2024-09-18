@extends('admin.layouts.master')
@section('title','Subscription Plans')
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title mobile-page-title">
                    <h2 class="desktop-content"><i class="subsription-icon"></i>Subscription</h2>
                    <div class="middle-title job-middle-title">
                        <button class="primary-btn blue-button">Renew This Month</button>
                        <button class="primary-btn white-button">Renew This Week</button>
                    </div>
                    <h2 class="mobile-content"><i class="subsription-icon"></i>Jobs</h2>
                    <div class="right-filter job-right-filter">
                    <a href="{{ route('plans.create') }}" class="text-white"><button class="primary-btn blue-button"><i class="icon-plus"></i>New Subscription Plan</button></a>
                        <ul id="collapseExample" class="collapse dropdown-menu dropdown-menu-end  dropdown-menu-left-arrow notifications">
                            <li class="dropdown-header">
                                <div class="form-check filter-block">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                    <label class="form-check-label" for="flexCheckDefault">
                                      List View
                                    </label>
                                </div>
                                <div class="form-check filter-block">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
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
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <img title="job logo" src="{{asset('images/icons/company1.png')}}" />
                            </div>

                            <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>

                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <img title="job logo" src="../images/icons/company1.png" />
                            </div>

                            <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>

                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <img title="job logo" src="../images/icons/company1.png" />
                            </div>

                            <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>

                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <img title="job logo" src="../images/icons/company1.png" />
                            </div>

                            <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>

                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <img title="job logo" src="../images/icons/company1.png" />
                            </div>

                            <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>

                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <i class="bi bi-pencil-square"></i>
                            </div>

                            <button class="primary-btn grey-button"><i class="bi bi-x cross-icon"></i>Deactivate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                     <div class="job-listing">
                        <div class="d-flex justify-content-between align-items-start">

                            <div class="sub-list">
                                <h3>SteelBirds Construction</h3>
                                <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                            </div>
                            <img title="job logo" src="../images/icons/company1.png" />
                        </div>

                        <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                        <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                        
                       
                    </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="job-listing">
                            <div class="d-flex justify-content-between align-items-start">

                                <div class="sub-list">
                                    <h3>SteelBirds Construction</h3>
                                    <p>Lorem Ipsum has been the industry's standard dummy text ever si</p>
                                </div>
                                <img title="job logo" src="../images/icons/company1.png" />
                            </div>

                            <button class="primary-btn blue-button"><i class="bi bi-check2"></i>Activate</button>
                            <button class="primary-btn black-button"><i class="bi bi-trash"></i>Delete</button>
                            
                           
                        </div>
                    </div>
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-center">
                          <li class="page-item"><a class="page-link" href="#"><i class="bi bi-arrow-left"></i></a></li>
                          <li class="page-item"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link active" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item"><a class="page-link" href="#"><i class="bi bi-arrow-right"></i></a></li>
                        </ul>
                      </nav>
                </div>

                <div class="skill-sub-plan">
                    <div class="sub-plan-title">
                        <h2>Subscription Plans </h2>
                        <div class="sub-plan-btns">
                        @if(request()->type == 'yearly')
                        <a href="{{request()->fullUrlWithQuery(['type' => 'monthly'])}}"><button class="yearly-button">Monthly</button></a>
                        <a href="{{request()->fullUrlWithQuery(['type' => 'yearly'])}}"><button class="monthly-button me-0">Yearly</button></a>
                        @else
                        <a href="{{request()->fullUrlWithQuery(['type' => 'monthly'])}}"><button class="monthly-button me-0">Monthly</button></a>
                            <a href="{{request()->fullUrlWithQuery(['type' => 'yearly'])}}"><button class="yearly-button">Yearly</button></a>
                        @endif
                        
                            
                        </div>
                    </div>
                    <div class="sub-plan row equal-height-row d-flex flex-wrap">
                        @foreach($plans as $_plan)
                        <div class="col-md-4">
                            <div class="plan-blue me-3">
                                <div class="plan-header">
                                    <i class="bi bi-rocket-takeoff-fill blue-tag"></i>
                                    <b> {{$_plan->name}}</b>
                                    <div class="price">
                                    @if(request()->type == 'yearly')
                                        ${{$_plan->special_price}}
                                        <small> Per Year</small>
                                        @else
                                        ${{$_plan->base_price}}
                                        <small> Per Month</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="sub-plan-bottom">
                                    <button class="primary-btn blue-button me-2"><i class="bi bi-check"></i> Activate</button>
                                    <a  href="{{route('plans.edit',$_plan->id)}}"><button class="primary-btn black-button"><i class="bi bi-pencil-square"></i>Edit</button></a>

                                    <i class="bi bi-trash float-end"></i>
                                </div>
                            </div>
                        </div>
                        
                        @endforeach
                        
                        
                    </div>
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
                        $('#delete-'+id).remove();
                        //console.log(('#delete-'+id))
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
function activate(id) {
    if (id) {
        Swal.fire({
            text: "{{ __('Are you sure you want to change status ?') }}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "Yes, do it!",
            cancelButtonText: "No, Cancel",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-secondary",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var url = "{{ route('plans.activate') }}";               
                $.ajax({
                    headers: {
                        "X-CSRF-Token": "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "POST",
                    data: {id:id},
                    success: function(response) {
                        ajax_table.ajax.reload();
                        if (response.status==true) {
                            Swal.fire("Done!", "Job approved Successfully.", "success");
                        } else {
                            Swal.fire("Error Deleting!", "Job cannot be deleted",
                                "error");
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        Swal.fire("Error approving!", "Error, Please Try Again", "error");
                    }
                });
            }
        });
    }
}
</script>
@endsection