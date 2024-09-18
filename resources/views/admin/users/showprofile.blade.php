@extends('admin.layouts.master')
@section('title')
   My Profile
@endsection
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="desktop-content"><i class="profile-black"></i>Profile</h2>

                    <h2 class="mobile-content"><i class="profile-black"></i>Profile</h2>
                    <div class="right-title me-0">
                        <a href="{{route('profile')}}"><button class="primary-btn blue-button"><i class="bi bi-eye bi bi-pencil-square"></i>Edit Profile</button></a>

                    </div>
                </div>
                <div class="post-job">
                    <div class="row ">
                        <div class="col-lg-3 col-md-3">
                            <div class="border-right company-detail profile-detail">
                                <img src="../images/company-name.png" />
                                <h4>{{$model->first_name}}</h4>
                                <p><a href="#">{{ ($model->user_type == 1)?'Super Admin': 'Agency' }}</a></p>
                                <div class="row">
                                    <div class="col-md-12 mt-5  mb-4">
                                        <i class="bi bi-geo-alt-fill me-1 border-icon "></i> California, United States
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12  mt-4  mb-3"><i class="bi bi-telephone-fill me-1 border-icon "></i> +(1) 987 6543</div>
                                    <div class="col-md-12  mt-4  mb-4"><i class="bi bi-envelope-fill me-1 border-icon "></i>sommaya@velzon.com</div>
                                </div>
                                <div><button class="primary-btn blue-button mt-5"><i class="bi bi-box-arrow-left"></i>Logout</button> </div>
                            </div>


                           
                        </div>


                    <div class="col-md-9">
                        <div class="row profile-detail-desc">
                            <div class="col-md-12 white-background">
                                <div class="company-detail-1 profile-detail-1">
                                    <h4> Job Detail</h4>

                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <b>Job Name</b>
                                            <p>Wall Paintor</p>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <b>Job Status</b>
                                            <p>Inprogress</p>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <b>Start Date</b>
                                            <p>28 June 2024</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        
                                        <div class="col-md-4 col-sm-4">
                                            <b>End Date</b>
                                            <p>5 July 2024</p>
                                        </div>
                             
                                        <div class="col-md-4 col-sm-4">
                                            <b>Address</b>
                                            <p>47 W 13th St, New York, NY 10011, USA</p>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <b>No ofemployees</b>
                                            <p>28</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3 no-border">
                                        
                                        <div class="col-md-4 col-sm-4">
                                            <b>Payment </b>
                                            <p>$14,000 - $25,000</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-lg-7 col-xl-8 ps-md-0 ps-lg-0 mt-3">
                                <div class="table-responsive dashboard-table">

                                    <div class="table-title">
                                        <b> Registered Agencies</b>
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

                                                <td><a href="" title="view"><i
                                                            class="fa fa-eye view-entry active"></i></a>
                                                </td>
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
                                                <li class="page-item"><a class="page-link" href="#"><i
                                                            class="bi bi-arrow-left"></i></a></li>
                                                <li class="page-item"><a class="page-link active" href="#">1</a>
                                                </li>
                                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                <li class="page-item"><a class="page-link" href="#"><i
                                                            class="bi bi-arrow-right"></i></a></li>
                                            </ul>
                                        </nav>
                                    </div>


                                </div>
                            </div>

                            <div class="col-md-12 col-lg-5 col-xl-4 mt-3 pe-md-0 pe-lg-0">
                                <div class="dashboard-listing job-listing">
                                    <div class="listing-title">
                                        <b> Registered Agencies</b>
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
                </div>

            </div>
@endsection