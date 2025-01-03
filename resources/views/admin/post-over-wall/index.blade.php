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
                                <b>{{$_postwall->author->first_name}} {{$_postwall->author->last_name}} like you to endorse his last job {{$_postwall->skill_id>0 ? $_postwall->SkillCategory->name." skill" : ''}} post. Please review and consider his request. Thank you!</b>
                                <p> {{$_postwall->location}}</p>
                            </div> 
                            <div class="not-time">
                            <a href="{{route('post-over-wall.show',$_postwall->id)}}"><button class="blue-border-btn primary-btn"><i class="bi bi-eye-fill"></i>View</button></a>
                                @if($_postwall->status == 2)
                                <button class="grey-border-btn primary-btn" onclick="changeStatus({{$_postwall->id}},{{$_postwall->status}})"><i class="bi bi-ban bi-bold"></i>Blocked</button>
                                @else
                                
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
