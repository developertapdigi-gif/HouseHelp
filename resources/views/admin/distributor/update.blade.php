@extends('admin.layouts.master')
@section('title')
  Update Distributor
@endsection
@section('content')
<div class="row">
  <div class="col-lg-12 mt-lg-0 mt-4">  
    <div class="card card-body" id="profile">
      <div class="row justify-content-center align-items-center">
        <div class="col-sm-auto col-4">
          <div class="avatar avatar-xl position-relative">
             @php 
              $pic = asset($model->profile_picture) ?? asset('images/user.jpg');
            @endphp
            <img src="{{$pic}}" alt="{{ $model->first_name }}" class="w-100 border-radius-lg shadow-sm">
          </div>
        </div>
        <div class="col-sm-auto col-8 my-auto">
          <div class="h-100">
            <h5 class="mb-1 font-weight-bolder">{{ $model->first_name }} </h5>          
          </div>
        </div>
        <div class="col-sm-auto ms-sm-auto mt-sm-0 mt-3 d-flex">
          
        </div>
      </div>
    </div>
    <div class="card mt-4">      
     <div class="card-header">
        <h5>Distributor Information</h5>
      </div>
      <div class="card-body pt-0">
          <form id="createform" action="{{ route('distributor.update',$model->id) }}" method="POST" enctype="multipart/form-data">
          @csrf         
          @method('PUT')
            <div class="row">
              <div class="col-6">
                <label class="form-label">First Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" type="text" value="{{ old('first_name') ?? $model->first_name }}">
                </div>
                @error('first_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Last Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" type="text" value="{{ old('last_name') ?? $model->last_name }}">
                </div>
                @error('last_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Company Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="comapany_name" name="comapany_name" class="form-control @error('comapany_name') is-invalid @enderror" type="text" value="{{ old('comapany_name') ?? $model->comapany_name }}">
                </div>
                @error('comapany_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">GST Number<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="gst_number" name="gst_number" class="form-control @error('gst_number') is-invalid @enderror" type="text" value="{{ old('gst_number') ?? $model->gst_number }}">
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
                  <input id="email" name="email" class="form-control @error('email') is-invalid @enderror" type="email" value="{{ old('email') ?? $model->email }}">
                </div>
                @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Mobile<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="mobile" name="mobile" class="form-control @error('mobile') is-invalid @enderror" type="text" value="{{ old('mobile') ?? $model->mobile }}">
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
                   <textarea id="billing_address" class="form-control @error('billing_address') is-invalid @enderror" rows="3" name="billing_address">{{ old('billing_address') ?? $model->billing_address }}</textarea>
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
                  <input id="pincode" name="pincode" class="form-control @error('pincode') is-invalid @enderror" type="text" value="{{ old('pincode') ?? $model->pincode }}">
                </div>
                @error('pincode')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
               <label for="profile_picture">Logo</label>
                <div class="input-group">
                   <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" accept="image/*">
                </div>
              </div>
            </div>
            <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Save</button>
          </form>
        </div>      
    </div> 
  </div>
</div>
@endsection