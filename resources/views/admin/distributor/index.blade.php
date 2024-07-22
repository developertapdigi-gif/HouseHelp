@extends('admin.layouts.master')
@section('title','Distributors')
@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endsection
@section('content')
<div class="card">    
    <div class="card-header pb-0">
        <div class="d-lg-flex">
          <div>
            <h5 class="mb-0">All Distributors</h5>            
          </div>
           @can('admin-distributor-create') 
              <div class="ms-auto my-auto mt-lg-0 mt-4">
                <div class="ms-auto my-auto">
                  <a href="{{route('distributor.create')}}" class="btn bg-gradient-primary btn-sm mb-0">+&nbsp; Add distributor</a>          
                </div>
          </div>
           @endcan
        </div>
    </div>         
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 " id="ajax_table">
                <thead>                        
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Created On</th>
                        <th>Action</th>
                    </tr>                        
                </thead>                   
            </table>
        </div>
    </div>
</div>
@endsection 
@section('script')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
 var ajax_table;
$(document).ready(function() {
    console.log("dfdf");
    ajax_table = $('#ajax_table').DataTable({
          processing: true,
          serverSide: true,
          order: [[0, 'desc']],
          ajax: {
            url:"{{route('fetch.distributors')}}",    
            data: function(data){
                data.u_status  = $('#u_status').val();               
            }        
          },
          columns: [                 
            { data: 'id' }, 
            { data: 'first_name' }, 
            { data: 'email' },   
            { data: 'status' }, 
            { data: 'created_at' }, 
            { data: 'buttons' }
        ],
        "rowCallback": function(row, data) {
            if(data.status == "Pending"){
                $('td', row).css({"background-color": "#fb6340", "color": "white"});
            }
        }
    });    
    ajax_table.column( 0 ).visible( false );
    $('.exp').click(function(){        
        let val = $(this).attr('data-status');       
        $('#u_status').val(val);
        ajax_table.draw();
    });
});   
function removeFunc(id) {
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
                var url = "{{ route('distributor.destroy', ':id') }}";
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