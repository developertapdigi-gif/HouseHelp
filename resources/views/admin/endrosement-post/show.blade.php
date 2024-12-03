@extends('admin.layouts.master')
@section('title')
Endrosement Post Detail
@endsection
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="desktop-content"><i class="post-icon"></i>Endrosement Post Detail</h2>

                    <h2 class="mobile-content"><i class="post-icon"></i>Endrosement Post Detail</h2>
                    <div class="right-title me-0">
                    <button class="primary-btn blue-button" onclick="changeStatus({{$model->id}},{{$model->status}})"><i class="bi bi-check bi-accept"></i>Accept</button>
                    <button class="primary-btn black-button" onclick="changeStatus({{$model->id}},{{$model->status}})"><i class="bi bi-ban bi-reject bi-bold"></i>Reject</button>
                    </div>
                </div>
                <div class="post-job">
                    <div class="row white-background">
                        <div class="col-md-12 col-lg-7 border-right">
                            <div class="row">
                                <div class="col-md-12 col-lg-5 border-right company-detail">
                                @php   
                                    if($model->author->profile_picture){
                                        $thumbnail = asset($model->author->profile_picture);
                                    }else{
                                        $thumbnail = "";
                                    }                       
                                @endphp
                                    <img src="{{$thumbnail}}" />
                                    <h4>{{$model->author->first_name}}</h4>
                                    <p><i class="bi bi-geo-alt-fill me-1"></i>{{$model->author->address}}</p>
                                    
                                </div>
                                <div class="col-md-12 col-lg-7 company-detail-1">
                                    <h4> Detail</h4>

                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <b>Post Title</b>
                                        <p>{{ $model->title }}</p>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <b>Job Address</b>
                                        <p>{{$model->location}}</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    
                                    <div class="col-md-12">
                                    <b>Post Address</b>
                                    <p>{{$model->location}}</p>
                                    </div>
                                </div>
                                
                            </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-5 job-desc">
                            <h4> Post Description</h4>
                            <p>{{$model->content}}</p>
                        </div>
                    </div>
                    <div class="row white-background">
                        <div class="col-md-12">
                            <div class="row">
                                @foreach($model->gallery as $_gallery)
                                <div class="col-md-6 col-sm-6">
                                    @php 
                                    if($_gallery->type == 2){
                                    @endphp
                                    <video width="640" height="360" controls>
                                        <source src="{{asset($_gallery->path)}}" type="video/mp4">
                                    </video>
                                    @php 
                                    }else{
                                    @endphp
                                    <img style="width:100%; padding:40px;"src="{{asset($_gallery->path)}}" />
                                    @php
                                    }
                                    @endphp
                                    
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                

@endsection
@section('script')
<script type="text/javascript">
function changeStatus(id,status){
    if(id){
    if(status == 1 || status == 0){
        popMessage = "Do you want to reject this account?";
    }else{
        popMessage = "Do you want to accept this account?";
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
</script>
@endsection