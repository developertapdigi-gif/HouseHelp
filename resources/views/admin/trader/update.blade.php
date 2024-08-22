@extends('admin.layouts.master')
@section('title')
  Update Agency
@endsection
@section('content')

<div class="row">
  <div class="col-lg-12 mt-lg-0 mt-4">
    <div class="card mt-4">
     <div class="card-header">
        <h5>Trader Information</h5>
      </div>
      <div class="card-body pt-0">
          <form id="createform" class="regular-form" action="{{ route('supanel.trader.update',$model->id) }}" method="POST" enctype="multipart/form-data">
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
              <div class="col-6">
                <label class="form-label">Agency<span class="text-danger">*</span></label>
                <div class="input-group">

                    <select name="agency_id" class="form-select" aria-label="Default select example">
                        <option value="">Select Agency</option>
                        @foreach ($agency as $agencyname)
                            <option value="{{ $agencyname->id}}" {{ ($agencyname->id == $model->agency_id)?'selected':''}}>{{ $agencyname->first_name.' '.$agencyname->last_name }}</option>
                        @endforeach

                      </select>
                </div>
                @error('agency_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row">
              <div class="mt-5">
                <button class="btn btn-primary" type="submit">Save</button>
              </div>
            </div>
            <!-- <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Save</button> -->
          </form>
        </div>
    </div>
  </div>
</div>
@endsection
@section('script')
<script type="text/javascript">
    var createform = $('#createform');
    createform.validate({
        ignore: [],
        rules: {
            first_name: {
                required: true,
                minlength: 3,
            },
            last_name:{
                required: true
            },
            email:{
                required: true
            },
            mobile:{
                required: true
            },
            agency_id:{
                required:true,
            }
        },

        submitHandler: function(form) {
           form.submit();
        }
    });
</script>
@endsection
