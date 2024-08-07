@extends('admin.layouts.master')
@section('title','Skill Categories')
@section('content')
<div class="container-fluid mx-3">
<div class="row">
<div class="col-12">
  <div class="card shadow">
    <div class="card-header bg-primary border-0 text-white">
     <a href="{{ route('supanel.skill-categories.create') }}">
          <i class="ni ni-fat-add"></i>
          <span>Add New Skill Category</span>
      </a>
     @if (count($data))
       <span class="float-right">
          Showing {{($data->currentpage()-1)*$data->perpage()+1}} to {{$data->currentpage()*$data->perpage()}} of  {{$data->total()}} entries
        </span>
      @endif
    </div>
    <div class="table-responsive">
  @if (count($data))
    {{-- Search form start here --}}
      <!--div class="search_wrapper mt-3 mb-3">
        <div class="col-md-6  offset-md-6 text-right">
          <form action="#" method="get">
            <div class="input-group input-group-sm">
              <input type="text" name="query" class="form-control" placeholder="Search customer" value="{{app('request')->input('query')}}" />
              <div class="input-group-append">
                @if(app('request')->input('query'))
                <a class="btn btn-outline-primary" href="/supanel/customer"><i class="ni ni-fat-remove"></i> Clear Search</a>
                @else
                  <button class="btn btn-outline-primary" type="submit">Search</button>
                @endif
              </div>
              </div>
            </form>
        </div>
      </div-->
      {{-- Search form end here --}}
      @endif
      @if (!count($data))
          <div class="text-center m-5"><b>No Records Found!</b></div>
        @else
      <table class="table align-items-center table-flush" id="mytable">
        <thead class="thead-light">
          <tr>
            <th scope="col">Id</th>
            <th scope="col">Name</th>
            <th scope="col">Status</th>
            <th scope="col">Created At</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
        @foreach($data as $skillCategory)
              <tr>
                <th scope="row">
                  {{ $skillCategory->id }}
                </th>
                <td>
                  {{ $skillCategory->name }}
                </td>
                  <td>
                     {{ $skillCategory->getStatusValue($skillCategory->status) }}
                  </td>
                   <td>
                     {{ $skillCategory->created_at }}
                  </td>
                <td>
                   <a class="btn btn-sm btn-icon-only" title="show" href="{{ route('supanel.skill-categories.show',$skillCategory->id) }}">
                      <i class="fas fa-eye"></i>
                  </a>|
                  <a class="btn btn-sm btn-icon-only" title="Edit" href="{{ route('supanel.skill-categories.edit',$skillCategory->id) }}">
                      <i class="fas fa-edit"></i>
                  </a>
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon-only" onclick='deleteRecord("{{$skillCategory->id}}");'>
                        <i class="fas fa-trash"></i></a>
                     <form id="page_delete_{{$skillCategory->id}}" action="{{ route('supanel.skill-categories.destroy', $skillCategory->id)}}" method="post" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
              </tr>
       		 @endforeach
        </tbody>
      </table>
       @endif
    </div>
    <div class="card-footer py-4">
    @if (count($data))
      <span class="float-left">
          Showing {{($data->currentpage()-1)*$data->perpage()+1}} to {{$data->currentpage()*$data->perpage()}} of  {{$data->total()}} entries
      </span>
      <div class="pagination justify-content-end mb-0">
        {{ $data->links() }}
      </div>
    @endif
    </div>
  </div>
</div>
</div>
</div>
@endsection
@section('script')
  <script type="text/javascript">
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
