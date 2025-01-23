@extends('admin.layouts.master')
@section('title','Subscribers This Month')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="row">
        <div class="col-12">
            <div class="page-title mobile-page-title">
                <h2 class="desktop-content"><i class="subscription-black"></i>Subscribers This Month</h2>
                <h2 class="mobile-content"><i class="subscription-black"></i>Subscribers This Month</h2>
                <div class="middle-title job-middle-title">
                    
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
            url:"{{route('subscriber.month.list')}}",
            data: function(data){                
                data.expiring   = $('#expiring').val();    
                data.agency_id  = $('#agency_id').val();   
                data.plan_id    = $('#plan_id').val();     
                data.from           = $('#from').val();               
                data.to             = $('#to').val();          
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
    $('#filter_form').submit(function(e){
        e.preventDefault();
        ajax_table.draw(); 
        $('#filterCloseBtn').click();
    }); 
    const parsedUrl = new URLSearchParams(window.location.search);
if(parsedUrl.has('status')){
    let jobClass = parsedUrl.get('status');
    $(".subtab."+jobClass).trigger("click");
    $('#expiring').val(parsedUrl.get('status'));
}
});
$('#from').flatpickr({
    maxDate: "today",
    enableTime: false,
    dateFormat: "Y-m-d",
});
$('#to').flatpickr({
    maxDate: "today",
    enableTime: false,
    dateFormat: "Y-m-d",
});
$('.subtab').click(function(){    
    var status = $(this).attr('data-status');    
    $('#expiring').val(status);
    $('.subtab').addClass('white-button');
    $(this).removeClass('white-button').addClass('blue-button');
    if(status==1){
        $('#agency_id,#plan_id,#to,#from').val('');
    }
    ajax_table.draw(); 
});
$('#agency_id,#plan_id').change(function(){
   ajax_table.draw();     
});
</script>
@endsection
