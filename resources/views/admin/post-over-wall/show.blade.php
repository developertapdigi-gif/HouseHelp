@extends('admin.layouts.master')
@section('title')
 Post Over Wall Detail
@endsection
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="desktop-content"><i class="post-icon"></i>Post Over Wall Detail</h2>

                    <h2 class="mobile-content"><i class="post-icon"></i>Post Over Wall Detail</h2>
                    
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
                        
                  

   <!-- Slides with indicators -->
    <div class="row">
        <div class="col-md-5"></div>
        <div class="col-md-3">
   <div id="carouselExampleIndicators" class="carousel slide wall-slider" data-bs-ride="carousel">
                <div class="carousel-indicators">
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                            @foreach($model->gallery as $_gallery)
                            <div class="carousel-item active">
                                @php 
                                    if($_gallery->type == 2){
                                    @endphp
                                    <video width="640" height="360" controls>
                                        <source src="{{asset($_gallery->path)}}" type="video/mp4">
                                    </video>
                                    @php 
                                    }else{
                                    @endphp
                                    <img style="width:100%;" src="{{asset($_gallery->path)}}"  class="d-block" alt="..."/>
                                    @php
                                    }
                                    @endphp
                                </div>
                                @endforeach
                  <!-- <div class="carousel-item active">
                    <img src="../images/about-mobile.png" class="d-block" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="../images/about-mobile.png" class="d-block" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="../images/about-mobile.png" class="d-block" alt="...">
                  </div> -->
                </div>
                @php 
                    if(count($model->gallery)>1){
                @endphp
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
                @php
                    }
                @endphp
              </div><!-- End Slides with indicators -->



                </div>
                
                                </div>
                                
                                <div class="col-md-4"></div>
                                </div>

                                </div>

                @endsection

                <style>
                   .wall-slider{
                    margin-bottom:40px;
                   }
                    </style>