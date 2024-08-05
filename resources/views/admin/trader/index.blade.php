@extends('admin.layouts.master')
@section('title','Traders')
@section('content')
<div class="container-fluid mx-3">
<div class="row">
<div class="col-12">
  <div class="card shadow">
    <div class="card-header bg-primary border-0 text-white">
     <a href="{{ route('supanel.trader.create') }}">
          <i class="ni ni-fat-add"></i>
          <span>Add New Trader</span>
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
            <th scope="col">Name</th>
            <th scope="col">Mobile</th>
            <th scope="col">Email</th>
            <th scope="col">Agency</th>
            <th scope="col">Created At</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
        @foreach($data as $trader)
              <tr>
                <th scope="row">
                  {{ $trader->first_name }} {{ $trader->last_name }}
                </th>
                <td>
                  {{ $trader->mobile }}
                </td>
                  <td>
                     {{ $trader->email }}
                  </td>
                  <td>
                  @if($trader->company)
                    {{ $trader->company->first_name.' '.$trader->company->last_name }}
                  @else
                    'N/A'
                  @endif
                    
                  </td>
                   <td>
                     {{ $trader->created_at }}
                  </td>
                <td>
                   <a class="btn btn-sm btn-icon-only" title="show" href="{{ route('supanel.trader.show',$trader->id) }}">
                      <i class="fas fa-eye"></i>
                  </a>|
                  <a class="btn btn-sm btn-icon-only" title="Edit" href="{{ route('supanel.trader.edit',$trader->id) }}">
                      <i class="fas fa-edit"></i>
                  </a>
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon-only" onclick='deleteRecord("{{$trader->id}}");'>
                        <i class="fas fa-trash"></i></a>
                     <form id="page_delete_{{$trader->id}}" action="{{ route('supanel.trader.destroy', $trader->id)}}" method="post" style="display: none;">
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
