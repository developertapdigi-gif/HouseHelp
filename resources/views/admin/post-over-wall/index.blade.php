@extends('admin.layouts.master')
@section('title','Post Over Wall')
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="mobile-hide"><i class="bi bi-bell-title"></i>Post Over Wall</h2>
                    
                </div>
                <div class="current-notifications">
                    <h3>   <a href=""><button class="primary-btn blue-button"><i class="bi bi-arrow-clockwise"></i>Refresh</button></h3></a>
                    <ul class="notification-list">
                    @foreach($postwalls as $_postwall)
                        <li id="delete-{{$_postwall->id}}">
                            <img class="" src="../images/person1.png"/>
                            <div>
                                <b>{{$_postwall->SkillCategory->name}} Position: {{$_postwall->short_description}}</b>
                                <p> {{$_postwall->location}}</p>
                            </div> 
                            <div class="not-time">
                            <a href="{{route('post-over-wall.show',$_postwall->id)}}"><button class="blue-border-btn primary-btn"><i class="bi bi-eye-fill"></i>View</button></a>
                                @if($_postwall->status == 2)
                                <button class="grey-border-btn primary-btn" onclick="changeStatus({{$_postwall->id}},{{$_postwall->status}})"><i class="bi bi-ban bi-bold"></i>Blocked</button>
                                @else
                                <!-- <a href="{{route('post-over-wall.changestatus',$_postwall->id)}}"> --><button class="grey-border-btn primary-btn" onclick="changeStatus({{$_postwall->id}},{{$_postwall->status}})"><i class="bi bi-ban bi-bold"></i>Block</button>
                                @endif
                                
                                <button class="blue-border-btn primary-btn" onclick="deleteRecord({{$_postwall->id}})"><i class="bi-trash3-fill"></i>Delete</button>
                            </div>   
                        </li>
                        @endforeach
                       
                    </ul>  
                </div>
                
                                 
          
                </div> 
@endsection
@section('script')
<script type="text/javascript">
    function changeStatus(id,status){
    if(id){
    if(status == 1 || status == 0){
        popMessage = "Do you want to block this account?";
    }else{
        popMessage = "Do you want to unblock this account?";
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
                var url = "{{ route('post-over-wall.changestatus', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    success: function(response) {
                        location.reload();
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
                var url = "{{ route('post-over-wall.destroy', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    headers: {
                        "X-CSRF-Token": "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "DELETE",
                    success: function(response) {
                        $('#delete-'+id).remove();
                        //ajax_table.ajax.reload();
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
