@extends('admin.layouts.master')
@section('title')
  Update {{$model->name}}
@endsection
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title">
        <h2 class="desktop-content"><i class="subsription-icon"></i>Update {{$model->name}}</h2>    
        <h2 class="mobile-content"><i class="subsription-icon"></i>Update {{$model->name}}</h2>
        <div class="right-title">             
            <a href="{{ route('plans.index') }}">
              <button class="primary-btn blue-button"><i class="fas fa-eye btn-eye"></i>View All Subscription Plan</button>
            </a>
        </div>
    </div>
    <div class="skill-reg-form">
        <form id="createform" class="regular-form" action="{{ route('plans.update',$model->id) }}" method="POST"  enctype="multipart/form-data">
          @csrf
          @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Plan Name<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" type="text" value="{{ old('name') ?? $model->name }}">
                    </div>
                    @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status<span class="text-danger">*</span></label>
                    <div class="input-group">
                        <select name="status" class="form-select form-select-lg @error('status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            @foreach ($status as $key =>$statusname)
                                <option value="{{ $key}}" @if($key==$model->status || $key==old('status')) selected @endif>{{ $statusname }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('status')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>  
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Monthly Price<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="base_price" name="base_price" class="form-control @error('base_price') is-invalid @enderror" type="number" value="{{ old('base_price') ?? $model->base_price }}">
                    </div>
                    @error('base_price')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Yearly Price<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="special_price" name="special_price" class="form-control @error('special_price') is-invalid @enderror" type="number" value="{{ old('special_price') ?? $model->special_price }}">
                    </div>
                    @error('special_price')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Job Limit<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="job_limit" name="job_limit" class="form-control @error('job_limit') is-invalid @enderror" type="number" value="{{ old('job_limit') ?? $model->job_limit }}">
                    </div>
                    @error('job_limit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tradesman account limit<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="tradesman_limit" name="tradesman_limit" class="form-control @error('tradesman_limit') is-invalid @enderror" type="number" value="{{ old('tradesman_limit') ?? $model->tradesman_limit }}">
                    </div>
                    @error('tradesman_limit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">                    
                    <label for="colorPicker">Choose a color:</label>
                    <div class="input-group">
                        <input type="color" id="colorPicker" name="color" value="{{ old('color') ?? $model->color }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="profile_picture">Icon</label>
                    <div class="input-group">
                        <input type="file" class="form-control @error('icon') is-invalid @enderror" name="icon" accept="image/*">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="6\4">{{ old('description') ?? $model->description }}</textarea>
                </div> 
            </div>
            <div class="row">
                <div class="mt-5">
                  <button class="btn btn-primary" type="submit">Submit</button>
                    <a href="{{ route('plans.index') }}" class="btn btn-primary black-button">Cancel</a>
                    <a href="" class="btn btn-secondary btn-primary">Reset</a>
                </div>
            </div>            
        </form>
    </div>    
</div>
@endsection
@section('script')
<script type="text/javascript">
    var createform = $('#createform');
    createform.validate({
        ignore: [],
        rules: {
            name: {
                required: true,
                minlength: 3,
            },
            base_price      : {required: true},            
            special_price   : {required: true},
            job_limit       : {required: true},
            tradesman_limit : {required: true},
            description     : {required: true},
        },
        submitHandler: function(form) {
           form.submit();
        }
    });
</script>
@endsection
