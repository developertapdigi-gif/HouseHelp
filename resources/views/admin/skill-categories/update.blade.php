@extends('admin.layouts.master')
@section('title')
  Update Skill Category
@endsection
@section('content')

<div class="row">
  <div class="col-lg-12 mt-lg-0 mt-4">
    <div class="card mt-4">
     <div class="card-header">
        <h5>Skill Category Information</h5>
      </div>
      <div class="card-body pt-0">
          <form id="createform" class="regular-form" action="{{ route('supanel.skill-categories.update',$model->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
            <div class="row">
              <div class="col">
                <label class="form-label">First Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" type="text" value="{{ old('name') ?? $model->name }}">
                </div>
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

            <div class="row">

              <div class="col">
                <label class="form-label">Status<span class="text-danger">*</span></label>
                <div class="input-group">

                    <select name="status" class="form-select" aria-label="Default select example">
                        <option value="0">Select Status</option>
                        @foreach ($status as $key=>$statusvalue)
                            <option value="{{ $key }}" {{ ($key == $model->status)?'selected':''}}>{{ $statusvalue }}</option>
                        @endforeach

                      </select>
                </div>
                @error('company_id')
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
            name: {
                required: true,
                minlength: 3,
            },

        },

        submitHandler: function(form) {
           form.submit();
        }
    });
</script>
@endsection
