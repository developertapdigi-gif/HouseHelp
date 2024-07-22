@extends('admin.layouts.master')
@section('title')
   My Profile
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
    <div class="card mt-4" id="basic-info">
      <div class="card-header">
        <h2>Basic Info</h2>
      </div>
      <div class="card-body pt-0">
        <form id="createform" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
            <div class="row">
              <div class="col-6">
                <label class="form-label">First Name</label>
                <div class="input-group">
                  <input id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" type="text" value="{{ $model->first_name }}">
                </div>
                @error('first_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Last Name</label>
                <div class="input-group">
                  <input id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" type="text" value="{{ $model->last_name }}">
                </div>
                @error('last_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Email</label>
                <div class="input-group">
                  <input id="email" name="email" class="form-control @error('email') is-invalid @enderror" type="email" value="{{ $model->email }}">
                </div>
                @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Mobile</label>
                <div class="input-group">
                  <input id="mobile" name="mobile" class="form-control @error('mobile') is-invalid @enderror" type="text" value="{{ $model->mobile }}">
                </div>
                @error('mobile')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row mt-3">
               <label for="profile_picture">Profile Picture</label>
                <div class="input-group">
                   <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" accept="image/*">
                </div>
            </div>
            <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Update Profile</button>
          </form>
        </div>      
    </div>
    <div class="card mt-4" id="password">
   <div class="card-header">
      <h5>Change Password</h5>
   </div>
   <div class="card-body pt-0">
    <form action="{{ route('user.changepassword') }}" method="POST">
      @csrf
      <input style="display: none;" type="password"  autocomplete="new-password" />
      <label class="form-label">Current password</label>
      <div class="form-group">
         <input class="form-control @error('current_password') is-invalid @enderror" name="current_password" type="password" placeholder="Current password">
      </div>
      @error('current_password')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
      <label class="form-label">New password</label>
      <div class="form-group">
         <input class="form-control @error('new_password') is-invalid @enderror" name="new_password" type="password" placeholder="New password">
      </div>
      @error('new_password')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
      <label class="form-label">Confirm new password</label>
      <div class="form-group">
         <input class="form-control @error('new_confirm_password') is-invalid @enderror" name="new_confirm_password" type="password" placeholder="Confirm password">
      </div>
      @error('new_confirm_password')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
      <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Update password</button>
    </form>
   </div>
</div>
  </div>
</div>
@endsection