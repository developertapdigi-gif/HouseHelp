@extends('admin.layouts.master')
@section('title')
   Update Segment
@endsection
@section('content')
<div class="row">
  <div class="col-lg-12 mt-lg-0 mt-4">  
    <div class="card mt-4">      
     <div class="card-header">
        <h5>Segment Information</h5>
      </div>
      <div class="card-body pt-0">
        <form id="createform" action="{{ route('msegment.update',$model->id) }}" method="POST" enctype="multipart/form-data">
          @csrf         
          @method('PUT')
            <div class="row">
              <div class="col-6">
                <label class="form-label">Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" type="text" value="{{ $model->name ?? old('name') }}">
                </div>
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Status<span class="text-danger">*</span></label>
                <div class="input-group">
                    <select class="form-control @error('status') is-invalid @enderror" name="status" >
                        @foreach($status as $key=> $name)
                        <option value="{{ $key }}" @if($key == $model->status) {{ 'selected' }} @endif>{{$name}}</option>
                        @endforeach
                    </select>
                </div>
                @error('status')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>  
            <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Save</button>
          </form>
        </div>      
    </div> 
  </div>
</div>
@endsection
@section('scripts')