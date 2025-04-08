@php
use App\Models\Notification;

@endphp
@extends('admin.layouts.master')
@section('title')
Dashboard
@endsection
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
                <div class="stat-card black-card">
                   <i class="totaljob-grey"></i>
                   <div class="stat-card-text">Total Jobs</div>
                   <div class="stat-card-number">{{$totaljobs}}</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card blue-card">
                   <i class="ongoingjob-grey"></i>
                   <div class="stat-card-text">Ongoing Jobs</div>
                   <div class="stat-card-number">{{$ongoingJobs->total()}}</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card green-card">
                   <i class="upcomingjob-grey"></i>
                   <div class="stat-card-text">Upcoming Jobs</div>
                   <div class="stat-card-number">{{$upcomingJobs->total()}}</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card rust-card">
                   <i class="newjob-grey"></i>
                   <div class="stat-card-text">Opened Jobs</div>
                   <div class="stat-card-number">{{$asignedJobs->total()}}</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card orange-card">
                   <i class="jobs-grey"></i>
                   <div class="stat-card-text">Completed Jobs</div>
                   <div class="stat-card-number">{{$completedJobs->total()}}</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card grey-card">
                   <i class="endorsment-grey"></i>
                   <div class="stat-card-text">Endrosement Posts</div>
                   <div class="stat-card-number">{{count($endrosementposts)}}</div>
                </div>
             </div>
          </div>
       </div>
       <div class="col-lg-5  col-sm-12 white-backgound">
          <div class="dashboard-table fix-height-table">
             <div class="table-title">
                <b> Ongoing Jobs</b>
                <a class="ms-auto" href="{{ route('job.index',['status' =>4,'type' => 'Ongoing']) }}"><button  class="transparent-button">View All</button></a>
             </div>
             <div class="table-responsive">
             <table class="table table-no-wrap">
                <thead>
                   <tr>
                      <th scope="col">Job Name</th>
                      <th scope="col">Start Date</th>
                      <th scope="col">End Date</th>
                      <th scope="col">Actions</th>
                   </tr>
                </thead>
                <tbody>
                 
                  @foreach($ongoingJobs as $_ongoing_job)
                   <tr>
                      <td>{{$_ongoing_job->title}}</td>
                      <td>{{date('d M Y',strtotime($_ongoing_job->start_date))}}</td>
                      <td>{{date('d M Y',strtotime($_ongoing_job->end_date))}}</td>
                      <td><a href="{{route('job.show', $_ongoing_job->id)}}"><i class="fa fa-eye view-entry"></i></a></td>
                   </tr>
                   @endforeach
                  
                </tbody>
             </table>

        <div class="skill-table-pagintion grid-pagintion  d-flex">
         @php
         $text = '';
         if($ongoingJobs->total() == 0)
         $text = 'No Result Found';
         @endphp   
         {{$text}}   
         </div>   
    </div>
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
                        <a class="ms-auto" href="{{ route('job.index') }}"><button class="transparent-button">View All</button></a>
                        <!--span class="chart-total">$25,000</span-->
                     </div>
                     <div id="myChart" width="900" height="600"></div>
                  </div>
               </div>
               <div class="col-lg-4 col-sm-12">
                  <div class="dashboard-table">
                     <div class="table-title">
                        <b> Upcoming Jobs</b>
                        <a class="ms-auto" href="{{ route('job.index',['status' =>5,'type' => 'Upcoming']) }}"><button class="transparent-button">View All</button></a>
                     </div>
                     <div class="table-responsive">
                     <table class="table table-no-wrap">
                <thead>
                   <tr>
                      <th scope="col">Job Name</th>
                      <th scope="col">Start Date</th>
                      <th scope="col">End Date</th>
                      <th scope="col">Actions</th>
                   </tr>
                </thead>
                <tbody>
                  @foreach($upcomingJobs as $_upcoming)
                  <tr>
                  <td>{{$_upcoming->title}}</td>
                      <td>{{date('d M Y',strtotime($_upcoming->start_date))}}</td>
                      <td>{{date('d M Y',strtotime($_upcoming->end_date))}}</td>
                      <td><a href="{{route('job.show', $_upcoming->id)}}"><i class="fa fa-eye view-entry"></i></a></td>
                   </tr>
                  @endforeach
                   
                </tbody>
             </table>
             @php
         $text = '';
         if($upcomingJobs->total() == 0)
         $text = 'No Result Found';
         @endphp   
         <p class="no-result">{{$text}}  </p>
         </div>
                  </div>
               </div>
               <div class="col-lg-4 col-sm-12">
               <div class="dashboard-table">
                     <div class="table-title">
                        <b> Completed Jobs</b>
                        <a class="ms-auto" href="{{ route('job.index',['status' =>5,'type' => 'Completed']) }}"><button class="transparent-button">View All</button></a>
                     </div>
                     <div class="table-responsive">
                     <table class="table table-no-wrap">
                <thead>
                   <tr>
                      <th scope="col">Job Name</th>
                      <th scope="col">Start Date</th>
                      <th scope="col">End Date</th>
                      <th scope="col">Actions</th>
                   </tr>
                </thead>
                <tbody>
                  @foreach($completedJobs as $_completed)
                  <tr>
                  <td>{{$_completed->title}}</td>
                      <td>{{date('d M Y',strtotime($_completed->start_date))}}</td>
                      <td>{{date('d M Y',strtotime($_completed->end_date))}}</td>
                      <td><a href="{{route('job.show', $_completed->id)}}"><i class="fa fa-eye view-entry"></i></a></td>
                   </tr>
                  @endforeach
                   
                </tbody>
             </table>
            
             @php
         $text = '';
         if($completedJobs->total() == 0)
         $text = 'No Result Found';
         @endphp   
         <p class="no-result">{{$text}}  </p>
         </div>
                  </div>
               </div>
            </div>
</div>
@endsection
@section('script')
<script src="{{ asset('js/apexcharts.min.js') }}"></script> 
<script>
  // Calculate series data
  var seriesData = [{{$ongoingJobs->total()}}, {{$upcomingJobs->total()}}, {{$completedJobs->total()}}, {{$asignedJobs->total()}}];
  
  // Check if all values are zero
  var isChartEmpty = seriesData.every(value => value === 0);

  // Set data for empty chart
  if (isChartEmpty) {
    seriesData = [1]; // Placeholder value for empty chart
  }

  var options = {
    series: seriesData,
    chart: {
      type: 'donut',
    },
    labels: isChartEmpty ? ['No Data Available'] : ['Ongoing', 'Upcoming', 'Completed', 'Open'],
    dataLabels: {
      enabled: false
    },
    responsive: [{
      breakpoint: 320,
      options: {
        chart: {
          width: 200
        },
        legend: {
          position: 'bottom'
        }
      }
    }],
    legend: {
      position: 'bottom',
      offsetY: 0,
      height: 100,
    },
    colors: isChartEmpty ? ['#e2e5ec'] : ['#034bad', '#0ab39c', '#f6b84b', '#f06548'],
    states: {
      hover: {
        filter: {
          type: isChartEmpty ? 'darken' : 'lighten',
          value: isChartEmpty ? 0.4 : 0.35, // Apply a light hover effect even for empty chart
        }
      }
    },
    tooltip: {
      enabled: true,
      y: {
        formatter: function (value, { seriesIndex, w }) {
          if (isChartEmpty) {
            return 'N/A';
          }
          return value;
        }
      }
    }
  };

  var chart = new ApexCharts(document.querySelector("#myChart"), options);
  chart.render();
</script>
@endsection
