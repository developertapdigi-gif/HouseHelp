@extends('admin.layouts.master')
@section('title','Post Over Wall')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title">
        <h2 class="mobile-hide"><i class="bi bi-bell-title"></i>View Post</h2>

    </div>
    <div class="current-notifications">
<div class = "row">
@foreach($postwalls as $_postwall)
@php 
//echo'<pre>';print_r($_postwall);die;
@endphp

                
    <div id="carouselIndicators" class="carousel slide col-lg-4 col-md-4 col-12">
    @if($_postwall->job)
            <div class="carousel-inner">
                
                <div class="carousel-item active">
                    <img src="{{(asset('/images/person1.png'))}}"
                         class="w-100">
                </div>
                
                <div class="carousel-item">
                    <img src="{{(asset('/images/person1.png'))}}"
                         class="w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{asset('/images/person1.png')}}"
                         class="w-100">
                </div>
            </div>
            <div class="carousel-indicators post-indicator">
                <button type="button" data-bs-target="#carouselIndicators" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselIndicators" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselIndicators" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class ="post-content">
                <span class ="date">{{date('M, d Y' ,strtotime($_postwall->job->created_at))}}</span>
                <h6>{{ucfirst($_postwall->job->title)}}</h6>
                <p>{{$_postwall->job->note ? ucfirst($_postwall->job->note) : ucfirst($_postwall->job->title)}} </p>
                    <div class ="post-create">
                <img src="{{asset('/images/person1.png')}}"
                />
                <span>{{$_postwall->job->agency->first_name }} {{$_postwall->job->agency->last_name}}</span>
            </div>
            </div>
            @elseif($_postwall->post)
            <div class="carousel-inner">
                
                <div class="carousel-item active">
                    <img src="{{(asset('/images/person1.png'))}}"
                         class="w-100">
                </div>
                
                <div class="carousel-item">
                    <img src="{{(asset('/images/person1.png'))}}"
                         class="w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{asset('/images/person1.png')}}"
                         class="w-100">
                </div>
            </div>
            <div class="carousel-indicators post-indicator">
                <button type="button" data-bs-target="#carouselIndicators" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselIndicators" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselIndicators" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class ="post-content">
                <span class ="date">{{date('M, d Y' ,strtotime($_postwall->post->created_at))}}</span>
                <h6>{{$_postwall->post->title}}</h6>
                <p>{{$_postwall->post->content ? ucfirst($_postwall->post->content) : ucfirst($_postwall->post->title)}} </p>
                    <div class ="post-create">
                <img src="{{asset('/images/person1.png')}}"
                />
                <span>{{$_postwall->post->author->first_name }} {{$_postwall->post->author->last_name}}</span>
            </div>
            </div>
            @endif
        </div>
        @endforeach
        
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
                        $('#delete-' + id).remove();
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