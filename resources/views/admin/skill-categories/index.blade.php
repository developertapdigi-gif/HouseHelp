@extends('admin.layouts.master')
@section('title','Skill Categories')
@section('content')
<div class="container-fluid mx-3">
<div class="row">
<div class="col-12">
  <div class="card shadow">
    <div class="card-header bg-primary border-0 ">
     <a href="{{ route('supanel.skill-categories.create') }}" class="text-white">
          <i class="ni ni-fat-add"></i>
          <span>Add New Skill Category</span>
      </a>

    </div>
    <div class="card-body">
        <div class="table-responsive2">
            <table class="table align-middle table-row-dashed fs-6 gy-5 " id="ajax_table">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Created On</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
      </div>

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
          processing: true,
          serverSide: true,
          order: [[0, 'desc']],
          ajax: {
            url:"{{route('supanel.fetch.skill-categories')}}",
          },
          columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'status' },
            { data: 'created_at' },
            { data: 'buttons' }
        ]
    });
   // ajax_table.column( 0 ).visible( false );
});
  function deleteRecord(id)
   {
      Swal.fire({
       title: 'Are you sure?',
       text: "You won't be able to revert this!",
       icon: 'warning',
       showCancelButton: true,
       confirmButtonColor: '#3085d6',
       cancelButtonColor: '#d33',
       confirmButtonText: 'Yes, Do it!'
     }).then((result) => {
       if (result.isConfirmed) {
         $('#page_delete_'+id).submit();
       }
     })

   }
  </script>
@endsection
