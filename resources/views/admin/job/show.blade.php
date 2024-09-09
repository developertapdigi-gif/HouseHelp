@extends('admin.layouts.master')
@section('title')
 Job Detail
@endsection
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="desktop-content"><i class="newjob-black"></i>Job Detail</h2>

                    <h2 class="mobile-content"><i class="newjob-black"></i>Job Detail</h2>
                    <div class="right-title me-0">
                        @php
                        $style= "";
                        if(strtotime($model->end_date) >= strtotime(date('Y-m-d'))){
                            $style= "";
                        }else{
                            $style= "pointer-events: none;";
                        }
                        @endphp
                        <a href="{{ route('job.edit',$model->id) }}" style="{{$style}}"><button class="primary-btn blue-button"><i class="bi bi-eye btn-eye"></i>Edit Job</button></a>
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
                                    <h4>{{$model->agency->agency_name}}</h4>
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
                                    <h4> Job Detail</h4>

                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <b>Job Name</b>
                                        <p>{{ $model->title }}</p>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <b>Job Status</b>
                                        <p>{{ $model->getStatusValue($model->status)}}</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6 col-sm-6">
                                        <b>Start Date</b>
                                        <p>{{date('d M Y',strtotime($model->start_date))}}</p>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <b>End Date</b>
                                        <p>{{date('d M Y',strtotime($model->end_date))}}</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <b>Address</b>
                                        <p>{{$model->location}}</p>
                                    </div>
                                </div>
                                <div class="row mt-3 no-border">
                                    <div class="col-md-6 col-sm-6">
                                        <b>No of employees</b>
                                        <p>{{$model->number_of_employees}}</p>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <b>Payment </b>
                                        <p>${{$model->minimum_price}} - ${{$model->maximum_price}}</p>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-5 job-desc">
                            <h4> Job Detail</h4>
                            <p>{{$model->note}}</p>
                            <div><i class="bi bi-map-fill"></i><a> View Map</a></div>
                        </div>
                    </div>
                    <div class="row mt-3 job-detail-second-section">
                        <div class="col-md-12 col-lg-7 col-xl-8 ps-0 mt-3">
                            <div class="table-responsive dashboard-table">

                                <div class="table-title">
                                    <b> Hired Employees</b>
                                    <button class="transparent-button">View All</button>
                                </div>
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col"></th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Location</th>
                                            <th scope="col">Requirement</th>
                                            <th scope="col">Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row"><img src="../images/icons/brand-logo1.png"></th>
                                            <td>Steelbird</td>
                                            <td>800 Howard Ave, New Haven,..</td>
                                            <td>101</td>

                                            <td><a href="" title="view"><i class="fa fa-eye view-entry active"></i></a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><img src="../images/icons/brand-logo2.png"></th>
                                            <td>Brick &amp; Mortar</td>
                                            <td>c1/210 Willoughby Rd, St Leonards...</td>
                                            <td>20</td>

                                            <td><i class="fa fa-eye view-entry"></i></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><img src="../images/icons/brand-logo1.png"></th>
                                            <td>Solid Solutions</td>
                                            <td>Grand Commercial Tower, ...</td>
                                            <td>50</td>

                                            <td><i class="fa fa-eye view-entry"></i></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><img src="../images/icons/brand-logo1.png"></th>
                                            <td>Ironworks</td>
                                            <td>4650 Harrison Blvd, Ogden, UT...</td>
                                            <td>10</td>

                                            <td><i class="fa fa-eye view-entry"></i></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><img src="../images/icons/brand-logo4.png"></th>
                                            <td>Rock Solid Builders</td>
                                            <td>03/251 Oxford St, Bondi Junction..</td>
                                            <td>5</td>

                                            <td><i class="fa fa-eye view-entry"></i></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><img src="../images/icons/brand-logo3.png"></th>
                                            <td>Larry the Bird</td>
                                            <td>4650 Harrison Blvd, Ogden, UT...</td>
                                            <td>80</td>

                                            <td><i class="fa fa-eye view-entry"></i></td>
                                        </tr>

                                    </tbody>
                                </table>
                                <div class="skill-table-pagintion d-flex">
                                    <span> Showing 5 of 25 records</span>
                                    <nav aria-label="Page navigation example float-right">
                                        <ul class="pagination">
                                        <li class="page-item"><a class="page-link" href="#"><i class="bi bi-arrow-left"></i></a></li>
                                        <li class="page-item"><a class="page-link active" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#"><i class="bi bi-arrow-right"></i></a></li>
                                        </ul>
                                    </nav>
                                </div>


                            </div>
                        </div>

                        <div class="col-md-12 col-lg-5 col-xl-4 mt-3 pe-0">
                            <div class="dashboard-listing job-listing">
                                <div class="listing-title">
                                    <b> Recent Activities</b>
                                    <button class="transparent-button">View All</button>
                                </div>
                                <div class="listing-item  clearfix first-listing blue">
                                    <img src="../images/icons/brand-logo3.png" alt="">
                                    <div style="width:80%">
                                    <h4><a href="#">Ironworks Subscription Nearing Expiry</a></h4>
                                    <p>40 E 7th St, New York, NY 10003, USA.</p>
                                    </div>
                                    <small>23 may</small>
                                  </div>
                                  <div class="listing-item clearfix">
                                    <img src="../images/icons/brand-logo3.png" alt="">
                                    <div style="width:80%">
                                    <h4><a href="#">Blueprint Subscription Nearing Expiry</a></h4>
                                    <p>40 E 7th St, New York, NY 10003, USA.</p>
                                    </div>
                                    <small>13 may</small>
                                  </div>

                                  <div class="listing-item clearfix ">
                                    <img src="../images/icons/brand-logo3.png" alt="">
                                    <div style="width:80%">
                                    <h4><a href="#">Ironworks Subscription Nearing Expiry</a></h4>
                                    <p>40 E 7th St, New York, NY 10003, USA.</p>
                                    </div>
                                    <small>23 may</small>
                                  </div>
                                  <div class="listing-item clearfix">
                                    <img src="../images/icons/brand-logo3.png" alt="">
                                    <div style="width:80%">
                                    <h4><a href="#">Homesmiths Subscription Nearing Expiry</a></h4>
                                    <p>40 E 7th St, New York, NY 10003, USA.</p>
                                    </div>
                                    <small>8 may</small>
                                  </div>

                                  <div class="listing-item last-item clearfix">
                                    <img src="../images/icons/brand-logo3.png" alt="">
                                    <div style="width:80%">
                                    <h4><a href="#">Homesmiths Subscription Nearing Expiry</a></h4>
                                    <p>40 E 7th St, New York, NY 10003, USA.</p>
                                    </div>
                                    <small>8 may</small>
                                  </div>


                            </div>
                        </div>
                    </div>
                </div>
                

@endsection