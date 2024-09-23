@extends('admin.layouts.master')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title">
       <h2 class="mobile-hide"><i class="home-black"></i>Dashboard</h2>
       <div class="right-title">
          <a href="{{ route('job.create') }}"><button class="primary-btn blue-button"><i class="icon-plus"></i>New Jobs</button></a>
          <a href="{{ route('job.index') }}"><button class="primary-btn black-button"><i class="icon-eye"></i>Jobs</button></a>
       </div>
    </div>
    <!-- First Row -->
    <div class="row equal-height-row">
       <div class="col-lg-7 col-sm-12">
          <div class="row">
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card blue-card">
                   <i class="trades-tile"></i>
                   <div class="stat-card-text">Total Jobs</div>
                   <div class="stat-card-number">1305</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card orange-card">
                   <i class="agencies-tile"></i>
                   <div class="stat-card-text">Ongoing Jobs</div>
                   <div class="stat-card-number">50</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card green-card">
                   <i class="jobs-tile"></i>
                   <div class="stat-card-text">Upcoming Jobs</div>
                   <div class="stat-card-number">43</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card black-card">
                   <i class="skill-tile"></i>
                   <div class="stat-card-text">New Jobs</div>
                   <div class="stat-card-number">15</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card grey-card">
                   <i class="badge-tile"></i>
                   <div class="stat-card-text">Endrosement posts</div>
                   <div class="stat-card-number">03</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card rust-card">
                   <i class="subscription-tile"></i>
                   <div class="stat-card-text">Subscription Limits</div>
                   <div class="stat-card-number">15</div>
                </div>
             </div>
          </div>
       </div>
       <div class="col-lg-5  col-sm-12 white-backgound">
          <div class="table-responsive dashboard-table fix-height-table">
             <div class="table-title">
                <b> Ongoing Jobs</b>
                <a class="ms-auto" href="{{ route('job.index',['status' =>4,'type' => 'ongoing']) }}"><button  class="transparent-button">View All</button></a>
             </div>
             <table class="table ">
                <thead>
                   <tr>
                      <th scope="col">Job Name</th>
                      <th scope="col">Start Date</th>
                      <th scope="col">End Date</th>
                      <th scope="col">Status</th>
                      <th scope="col">Actions</th>
                   </tr>
                </thead>
                <tbody>
                   <tr>
                      <td>Wall Painting</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                      <td>Pending</td>
                      <td><i class="fa fa-eye view-entry active"></i></td>
                   </tr>
                   <tr>
                      <td>Auto Mechanic</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                      <td>Inprogress</td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <td>Sanitation Worker</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                      <td>Inprogress</td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <td>Solar Technician</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                      <td>Pending</td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <td>Plumer</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                      <td>Completed</td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                </tbody>
             </table>
          </div>
       </div>
    </div>
    <!-- Second Row -->
    <div class="row">
               <!--interactive-table-->
               <div class="col-lg-4 col-sm-12">
                  <div class="bar-chart">
                     <div class="table-title">
                        <b> Job Status</b>
                        <a class="ms-auto" ><button class="transparent-button">View All</button></a>
                        <!--span class="chart-total">$25,000</span-->
                     </div>
                     <canvas id="myChart" width="900" height="600"></canvas>
                  </div>
               </div>
               <div class="col-lg-4 col-sm-12">
                  <div class="table-responsive dashboard-table">
                     <div class="table-title">
                        <b> Upcoming Jobs</b>
                        <a class="ms-auto" href="{{ route('job.index',['status' =>5,'type' => 'upcoming']) }}"><button class="transparent-button">View All</button></a>
                     </div>
                     <table class="table ">
                <thead>
                   <tr>
                      <th scope="col">Job Name</th>
                      <th scope="col">Start Date</th>
                      <th scope="col">End Date</th>
                   </tr>
                </thead>
                <tbody>
                   <tr>
                      <td>Wall Painting</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                   </tr>
                   <tr>
                      <td>Auto Mechanic</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                   </tr>
                   <tr>
                      <td>Sanitation Worker</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                   </tr>
                   <tr>
                      <td>Solar Technician</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                   </tr>
                   <tr>
                      <td>Plumer</td>
                      <td>06 May 2024</td>
                      <td>28 May 2024</td>
                   </tr>
                </tbody>
             </table>
                  </div>
               </div>
               <div class="col-lg-4 col-sm-12">
                  <div class="dashboard-listing job-listing">
                     <div class="listing-title">
                        <b> Recently Activity</b>
                        <a class="ms-auto" ><button class="transparent-button">View All</button></a>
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
@section('script')
<script src="{{ asset('js/charts.js') }}"></script>
<script>
    var ctx = document.getElementById("myChart");
    var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ["Jan", "Feb" , "March" , "April", "March", "April","May", "June" , "July" , "Aug", "Sep", "Oct","Nov", "Dec"],
        datasets: [
            {
                label: '# of students',
                data: [105,124,78,91,62,56,105,124,78,91,62,56,62,56],
                backgroundColor :['rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
                ],

                borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
                ],
                borderWidth : 1
            }
        ]
    },
    options: {
        scales: {
            yAxes: [
                {
                    ticks: {
                        beginAtZero:true
                    }
                }
            ]
        }
    }
});
</script>
@endsection
