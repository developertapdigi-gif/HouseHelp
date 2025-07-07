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

             <p class="no-result">
         @php
         $text = '';
         if($ongoingJobs->total() == 0)
         $text = 'No Result Found';
         @endphp   
         {{$text}}   
         </p>   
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
<button type="button" id="feedback_survey_id" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Feedback Survey
</button>
@endsection
@section('script')


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title feedback-header" id="exampleModalLabel">Feedback Survey</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <form id="filter_form">   
                @csrf
                <div class="row">                   
                    <div class="col-md-8 mb-3">                       
                        <div class="input-group survey">
                        <label for="rating" class="form-label">Share Your Experience With Us!</label>
                        <input
                        class="rating feedback_survey"
                        max="5"
                        oninput="this.style.setProperty('--value', `${this.valueAsNumber}`)"
                        step="0.5"
                        style="--value:0"
                        type="range"
                        name="rating"
                        id="rating"
                        required
                        > 
                        </div>                    
                    </div> 
                    <input type="hidden" id="userId" />       
                </div>
                <div class="row">
                    <div class="col-md-12 survey">
                        <label for="comment" class="form-label">Got suggestion? We'd love to hear them!</label>
                        <textarea class="form-control" id="comment" name="comment" rows="6\4" required>{{ old('comment') }}</textarea>
                        <div class="invalid-feedback" id="commentError"></div>
                    </div>
                </div>
      </div>
      <div class="modal-footer border-0">
        <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button> -->
         <div class="row m-0">    
                    <div class="col-12 text-end px-0 pb-2">
                        <!-- <button type="button" class="btn bg-secondary text-white me-4" data-bs-dismiss="modal" id="filterCloseBtn">Cancel</button> -->
                        <button type="submit" class="btn bg-primary text-white">Submit</button>
                    </div> 
                </div>
         </form>
      </div>
    </div>
  </div>
</div>
<script src="{{ asset('js/apexcharts.min.js') }}"></script> 
<script>
   var feedback_survey = <?php echo json_encode($feedback_survey_value); ?>;
   $(window).on('load',function(){
      if (feedback_survey) {
         $('#feedback_survey_id').trigger('click');
      }
        
    }); 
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

  
  //submit rating
  $('#filter_form').submit(function(e){
    e.preventDefault();
    var name = $('.rating').prop('value');
    var comment = $('#comment').val();
    $('.loader').show();
    $.ajax({
        type: "POST",
        url: "{{route('feedbacksurvey')}}",
        data:{
            "_token": "{{ csrf_token() }}",
            "rating": $('#rating').val(),
            "comment": comment
        }
    }).done(function( response ) {
        $('.loader').hide();
       $('#feedback_survey_id').trigger('click');
        if (response.status==true) {
            Swal.fire("Done!", "Feedback added Successfully.", "success");
           // window.reload();
        }else {
            Swal.fire("Error!", "Feedback cannot be added","error");
        }
        if(response.status === 422) {
            var errors = $.parseJSON(response.responseText).errors;
            Object.keys(errors).forEach(function (key) {                
                $("#" + key + "Input").addClass("is-invalid");
                $("#" + key + "Error").text(errors[key][0]);
            });
        }
                    
    });
});
</script>
@endsection
