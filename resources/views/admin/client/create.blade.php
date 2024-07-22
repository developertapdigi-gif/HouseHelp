@extends('admin.layouts.master')
@section('title')
  Add new Client
@endsection
@section('content')
<div class="row">
  <div class="col-lg-12 mt-lg-0 mt-4">  
    <div class="card mt-4">      
     <div class="card-header">
        <h5>Client Information</h5>
      </div>
      <div class="card-body pt-0">
        <form id="createform" action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data">
          @csrf         
            <div class="row">
              <div class="col-6">
                <label class="form-label">First Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" type="text" value="{{ old('first_name') }}">
                </div>
                @error('first_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Last Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" type="text" value="{{ old('last_name') }}">
                </div>
                @error('last_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Company Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="comapany_name" name="comapany_name" class="form-control @error('comapany_name') is-invalid @enderror" type="text" value="{{ old('comapany_name') }}">
                </div>
                @error('comapany_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">GST Number<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="gst_number" name="gst_number" class="form-control @error('gst_number') is-invalid @enderror" type="text" value="{{ old('gst_number') }}">
                </div>
                @error('gst_number')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Email<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="email" name="email" class="form-control @error('email') is-invalid @enderror" type="email" value="{{ old('email') }}">
                </div>
                @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Mobile<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="mobile" name="mobile" class="form-control @error('mobile') is-invalid @enderror" type="text" value="{{ old('mobile') }}">
                </div>
                @error('mobile')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-12">
                <label class="form-label">Billing Address<span class="text-danger">*</span></label>
                <div class="input-group">                  
                   <textarea id="billing_address" class="form-control @error('billing_address') is-invalid @enderror" rows="3" name="billing_address">{{ old('billing_address') }}</textarea>
                </div>
                @error('billing_address')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Pincode<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="pincode" name="pincode" class="form-control @error('pincode') is-invalid @enderror" type="text" value="{{ old('pincode') }}">
                </div>
                @error('pincode')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>    
              <div class="col-6">
                  <label for="profile_picture">Profile Picture</label>
                  <div class="input-group">
                     <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" accept="image/*">
                  </div>
              </div>                                  
            </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Marketing Segment<span class="text-danger">*</span></label>
                <div class="input-group">
                    <select class="form-control @error('status') is-invalid @enderror" name="marketing_segment" >
                      @foreach($msegments as $segment)
                        <option value="{{ $segment->id }}" @if($segment->id == old('marketing_segment')) {{ 'selected' }} @endif>{{$segment->name}}</option>
                        @endforeach
                    </select>
                </div>
                @error('marketing_segment')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            @role('admin')
              <div class="col-6">
                <label class="form-label">Distributor<span class="text-danger">*</span></label>
                <div class="input-group">
                    <select class="form-control @error('status') is-invalid @enderror" name="distributor_id" >
                      @foreach($distributors as $_distributor)
                        <option value="{{ $_distributor->id }}" @if($_distributor->id == old('distributor_id')) {{ 'selected' }} @endif>{{$_distributor->comapany_name}}</option>
                        @endforeach
                    </select>
                </div>
                @error('distributor_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            @else
              <input type="hidden" name="distributor_id" value="{{Auth::user()->id}}">
            @endrole
            </div>
            <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Save</button>
          </form>
        </div>      
    </div> 
  </div>
</div>
@endsection