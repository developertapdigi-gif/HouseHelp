@extends('admin.layouts.master')
@section('title','Subscribers')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="row">
        <div class="col-12">
            <div class="page-title">
                <h2 class="desktop-content"><i class="subsription-icon"></i>Subscribers</h2>
                <h2 class="mobile-content"><i class="subsription-icon"></i>Subscribers</h2>
                <div class="middle-title job-middle-title d-flex">
                    <select id="agency_id" class="form-control form-select me-2">
                        <option value="-1">--Select Agency--</option>
                      @foreach ($agencies as $_agency)
                            <option value="{{ $_agency->id}}">{{ ucfirst($_agency->agency_name) }}</option>
                      @endforeach
                    </select>
                    <select id="plan_id" class="form-control form-select">
                        <option value="-1">--Select Plan--</option>
                      @foreach ($plans as $_plans)
                            <option value="{{ $_plans->id}}">{{ ucfirst($_plans->name) }}</option>
                      @endforeach
                    </select>
                </div>
                <div class="right-title me-0">       
                    <button class="subtab primary-btn blue-button" data-status="1">All</button>                    
                    <button class="subtab primary-btn white-button" data-status="2">Expiring this week</button>
                    <button class="subtab primary-btn white-button" data-status="3">Expiring this Month</button>
                    <button class="subtab primary-btn white-button" data-status="4">Expired Subscription</button>  
                    <input type="hidden" name="expiring" id="expiring" value="1">  
                </div>
            </div>
            <div class="table-responsive-lg">
                <table class="table align-middle table-row-dashed fs-6 gy-5 skill-table-list" id="ajax_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Plan</th>
                            <th>Type</th>
                            <th>Agency</th>
                            <th>Job Limit</th>
                            <th>Tradesman Limit</th>
                            <th>Start Date</th>
                            <th>End Date</th>                           
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script type="text/javascript">
var ajax_table;
$(document).ready(function() {
    ajax_table = $('#ajax_table').DataTable({
            language: {
                'paginate': {
                    'previous': '<i class="bi bi-arrow-left"></i>',
                    'next': '<i class="bi bi-arrow-right"></i>'
                }
            },
          searching: false,
          processing: true,
          serverSide: true,
          order: [[0, 'desc']],
          ajax: {
            url:"{{route('subscriber.list')}}",
            data: function(data){                
                data.expiring   = $('#expiring').val();    
                data.agency_id  = $('#agency_id').val();   
                data.plan_id    = $('#plan_id').val();          
            }
          },
          columns: [
            { data: 'id' },
            { data: 'plan_id' },
            { data: 'subscription_type' },
            { data: 'agency_id' },
            { data: 'job_limit' },
            { data: 'tradesman_limit' },
            { data: 'start_date' },
            { data: 'end_date' }
        ]
    });  
});
$('.subtab').click(function(){    
    var status = $(this).attr('data-status');    
    $('#expiring').val(status);
    $('.subtab').addClass('white-button');
    $(this).removeClass('white-button').addClass('blue-button');
    if(status==1){
        $('#agency_id,#plan_id').val('');
    }
    ajax_table.draw(); 
});
$('#agency_id,#plan_id').change(function(){
   ajax_table.draw();     
});
</script>
@endsection
