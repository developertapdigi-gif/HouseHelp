@extends('frontend.layouts.master')
@section('title')
  Add new Job
@endsection
@section('content')
<div class="row mx-3">
  <div class="col-lg-12 mt-lg-0 mt-4">
    <div class="card mt-4">
     <div class="card-header">
        <h5>Post New Job</h5>
      </div>
      <div class="card-body pt-0">
        <form id="createform" action="{{ route('job.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row mt-3">
            <label for="image">Upload Picture</label>
             <div class="form-group">
                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
             </div>
         </div>
            <div class="row">
              <div class="col-4">
                <label class="form-label">Title<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" type="text" value="{{ old('title') }}">
                </div>
                @error('title')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-4">
                <label class="form-label">Skill Categories<span class="text-danger">*</span></label>
                <div class="input-group">
                    <select name="skill_category" class="form-select @error('skill_category') is-invalid @enderror" aria-label="Default select example" required>
                        <option value="">Select Skill Category</option>
                        @foreach ($skill_categories as $skill_categoriesname)
                            <option value="{{ $skill_categoriesname->id}}">{{ $skill_categoriesname->name }}</option>
                        @endforeach

                      </select>
                </div>
                @error('skill_category')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-4">
                <label class="form-label">Agency<span class="text-danger">*</span></label>
                <div class="input-group">
                    <select name="agency_id" class="form-select @error('agency_id') is-invalid @enderror" aria-label="Default select example" required>
                        <option value="">Select Agency</option>
                        @foreach ($agency as $agencyname)
                            <option value="{{ $agencyname->id}}">{{ $agencyname->first_name }}</option>
                        @endforeach

                      </select>
                </div>
                @error('agency_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            <div class="row">
              <div class="col-6">
                <label class="form-label">Experience Range<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="experiance_range" name="experiance_range" class="form-control @error('experiance_range') is-invalid @enderror" type="experiance_range" value="{{ old('experiance_range') }}">
                </div>
                @error('experiance_range')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Number of Employees<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="number_of_employees" name="number_of_employees" class="form-control @error('number_of_employees') is-invalid @enderror" type="text" value="{{ old('number_of_employees') }}">
                </div>
                @error('number_of_employees')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

            </div>
            <div class="row">
                <div>
                    <label class="form-label">Location<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="location" name="location" class="form-control @error('location') is-invalid @enderror" type="text" value="{{ old('location') }}">
                      <input type="hidden" id="latitude" name="latitude" value="1234">
                      <input type="hidden" id="longitude" name="longitude" value="1234">
                    </div>
                    @error('location')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                  </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <form class="row">
                        <label for="date" class="col-form-label">Start Date</label>
                        <div class="col-5">
                          <div class="input-group date" id="start_date">
                            <input type="text" class="form-control" id="start_date" name="start_date"/>
                            <span class="input-group-append">
                              <span class="input-group-text bg-light d-block">
                                <i class="fa fa-calendar"></i>
                              </span>
                            </span>
                          </div>
                        </div>
                      </form>
                </div>
                <div class="col-6">
                    <form class="row">
                        <label for="date" class="col-form-label">End Date</label>
                        <div class="col-5">
                          <div class="input-group date" id="end_date">
                            <input type="text" class="form-control" id="end_date" name="end_date"/>
                            <span class="input-group-append">
                              <span class="input-group-text bg-light d-block">
                                <i class="fa fa-calendar"></i>
                              </span>
                            </span>
                          </div>
                        </div>
                      </form>
                </div>
            </div>
            <div class="row">
                <div class = "col-6">
                    <label class="form-label">Payment Range<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="minimum_price" name="minimum_price" class="form-control @error('minimum_price') is-invalid @enderror" type="text" value="{{ old('minimum_price') }}">
                      <input id="maximum_price" name="maximum_price" class="form-control @error('maximum_price') is-invalid @enderror" type="text" value="{{ old('maximum_price') }}">
                    </div>
                    @error('location')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                  </div>
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Additional Note</label>
                <textarea class="form-control" id="note" name="note" rows="3"></textarea>
              </div>
            <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Save</button>
          </form>
        </div>
    </div>
  </div>
</div>
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#start_date').datepicker();
        $('#end_date').datepicker();
      });
</script>
@endsection
