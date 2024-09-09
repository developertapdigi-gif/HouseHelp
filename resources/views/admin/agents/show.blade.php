@extends('admin.layouts.master')

@section('title')
    {{ $model->first_name }} {{ $model->last_name }}
@endsection
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="desktop-content"><i class="employees-icon"></i>Agent Detail</h2>

                    <h2 class="mobile-content"><i class="employees-icon"></i>Agent Detail</h2>
                    <div class="right-title me-0">
                        <a href="{{ route('agent.edit',$model->id) }}"><button class="primary-btn blue-button"><i class="bi bi-eye btn-eye"></i>Edit Agent</button></a>
                    </div>
                </div>
                <div class="post-job">
                    <div class="row white-background">
                        <div class="col-md-12 col-lg-7 border-right">
                            <div class="row">
                                <div class="col-md-12 col-lg-5 border-right company-detail">
                                @php               
                                    if($model->agency->logo && (File::exists(public_path($model->agency->logo)))){
                                        $thumbnail = asset($model->agency->logo);
                                    }else{
                                        $thumbnail = url('/').'/images/company-name.png';
                                    }                           
                                @endphp
                                    <img src="{{$thumbnail}}" />
                                    <h4>{{$model->first_name}} {{$model->last_name}}</h4>
                                    <p><i class="bi bi-geo-alt-fill me-1"></i>{{$model->agency->address}}</p>
                                    <p><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></p>
                                    <div class="skill-sub-footer-icons company-social-icons">
                                        <p class="blue-circle facebook-icn">
                                            <a href="#"><i class="bi bi-only-facebook"></i></a>
                                        </p>
                                        <p class="twitter-icn">
                                            <a href="#"><i class="bi bi-only-twitter"></i></a>
                                        </p>
                                        <p class="linkdin-icn">
                                            <a href="#"><i class="bi bi-only-linkdin"></i></a>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-7 company-detail-1">
                                    <h4> Agent Detail</h4>

                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <b>Agent Name</b>
                                        <p>{{ $model->first_name }}</p>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <b>Agent Status</b>
                                        <p>{{ $model->getStatusShow($model->status) }}</p>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <b>Location</b>
                                        <p>{{$model->address}}</p>
                                    </div>
                                </div>
                               
                            </div>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
                

@endsection