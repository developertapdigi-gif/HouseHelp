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
                            <button class="monthly-button me-0">Monthly</button>
                            <button class="yearly-button">Yearly</button>
                        </div>
                    </div>
                    <div class="sub-plan row equal-height-row d-flex flex-wrap">
                        @foreach($plans as $_plan)
                        <div class="col-md-4">
                            
                                @if($_plan->name == 'Basic' || $_plan->name == 'basic')
                                <div class="plan-orange me-3">
                                <div class="plan-header">
                                <i class="bi bi-tag-fill yellow-tag"></i>
                                @elseif($_plan->name == 'Advanced'|| $_plan->name == 'advanced')
                                <div class="plan-blue me-3">
                                <div class="plan-header">
                                <i class="bi bi-rocket-takeoff-fill blue-tag"></i>
                                @elseif($_plan->name == 'Premium'|| $_plan->name == 'premium')
                                <div class="plan-green">
                                <div class="plan-header">
                                <i class="bi bi-gcrown green-tag">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1.25em" height="1em" viewBox="0 0 640 512"><path fill="currentColor" d="M528 448H112c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h416c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16m64-320c-26.5 0-48 21.5-48 48c0 7.1 1.6 13.7 4.4 19.8L476 239.2c-15.4 9.2-35.3 4-44.2-11.6L350.3 85C361 76.2 368 63 368 48c0-26.5-21.5-48-48-48s-48 21.5-48 48c0 15 7 28.2 17.7 37l-81.5 142.6c-8.9 15.6-28.9 20.8-44.2 11.6l-72.3-43.4c2.7-6 4.4-12.7 4.4-19.8c0-26.5-21.5-48-48-48S0 149.5 0 176s21.5 48 48 48c2.6 0 5.2-.4 7.7-.8L128 416h384l72.3-192.8c2.5.4 5.1.8 7.7.8c26.5 0 48-21.5 48-48s-21.5-48-48-48"></path></svg>
                                </i>
                                @endif
                                    
                                    <b>{{$_plan->name}}</b>
                                    <div class="price">
                                        ${{$_plan->base_price}}
                                        <small> Per Month</small>
                                    </div>
                                </div>
                                <div class="sub-plan-bottom">
                                    @if($_plan->status == 1)
                                    <a href="#" class="primary-btn grey-button"><i class="bi bi-x cross-icon"></i>Deactivate</a>
                                    @else
                                    <button class="primary-btn blue-button me-2"><i class="bi bi-check"></i> Activate</button>
                                    @endif
                                    <a  href="{{route('plans.edit',$_plan->id)}}"><button class="primary-btn black-button"><i class="bi bi-pencil-square"></i>Edit</button></a>

                                    <i class="bi bi-trash float-end"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <!--div class="col-md-4">
                            <div class="plan-blue me-3">
                                <div class="plan-header">
                                    <i class="bi bi-rocket-takeoff-fill blue-tag"></i>
                                    <b> Advanced</b>
                                    <div class="price">
                                        $3570
                                        <small> Per Month</small>
                                    </div>
                                </div>
                                <div class="sub-plan-bottom">
                                    <button class="primary-btn blue-button me-2"><i class="bi bi-check"></i> Activate</button>
                                    <button class="primary-btn black-button"><i class="bi bi-pencil-square"></i>Edit</button>

                                    <i class="bi bi-trash float-end"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="plan-green">
                                <div class="plan-header">
                                    <i class="bi bi-gcrown green-tag">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.25em" height="1em" viewBox="0 0 640 512"><path fill="currentColor" d="M528 448H112c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h416c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16m64-320c-26.5 0-48 21.5-48 48c0 7.1 1.6 13.7 4.4 19.8L476 239.2c-15.4 9.2-35.3 4-44.2-11.6L350.3 85C361 76.2 368 63 368 48c0-26.5-21.5-48-48-48s-48 21.5-48 48c0 15 7 28.2 17.7 37l-81.5 142.6c-8.9 15.6-28.9 20.8-44.2 11.6l-72.3-43.4c2.7-6 4.4-12.7 4.4-19.8c0-26.5-21.5-48-48-48S0 149.5 0 176s21.5 48 48 48c2.6 0 5.2-.4 7.7-.8L128 416h384l72.3-192.8c2.5.4 5.1.8 7.7.8c26.5 0 48-21.5 48-48s-21.5-48-48-48"></path></svg>
                                    </i>
                                    <b> Premium</b>
                                    <div class="price">
                                        $6630
                                        <small> Per Month</small>
                                    </div>
                                </div>
                                <div class="sub-plan-bottom">
                                    <button class="primary-btn green-btn me-2"><i class="bi bi-check"></i> Activate</button>
                                    <button class="primary-btn black-button"><i class="bi bi-pencil-square"></i>Edit</button>

                                    <i class="bi bi-trash float-end"></i>
                                </div>
                            </div>
                        </div-->

                        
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
</script>
@endsection