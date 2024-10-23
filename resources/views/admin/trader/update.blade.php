@extends('admin.layouts.master')
@section('title')
  Update Trader
@endsection
@section('content')

<div class="container-fluid middle-content dashboard-content">
        <div class="page-title">
            <h2 class="desktop-content"><i class="traders-black"></i>Update Trader</h2>
    
            <h2 class="mobile-content"><i class="traders-black"></i>Update Trader</h2>
            <div class="right-title">
            <a href="{{ route('trader.index') }}">
              <button class="primary-btn blue-button"><i class="fas fa-eye btn-eye"></i>View All Traders</button>
</a>
            </div>
        </div>
      <div class="skill-reg-form">
          <form id="createform" class="regular-form" action="{{ route('trader.update',$model->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <!-- <div class="row">
                            <div class="col-md-12">
                                <label for="upload" class="form-label">Upload Picture</label>
                                <fieldset class="upload_dropZone text-center mb-3 p-4">

                                    <legend class="visually-hidden">Image uploader</legend>

                                    <i class="bi bi-upload bold-upload"></i>

                                    
                                    <input id="upload_image_background" type="file" class="form-control @error('profile_picture') is-invalid @enderror position-absolute invisible " name="profile_picture" accept="image/*">

                                    <label class="btn btn-upload mb-3" for="upload_image_background">Drag &amp; Drop or click to upload image
                                        </label>

                                    <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">
                                    </div>

                                </fieldset>
                            </div>
                        </div> -->
                        <div class="row">  
                          <div class="col-md-12">        
                            <label>Upload Picture</label>                         
                                    <div id="imgzone"  class="dropzone upload_dropZone" style="height:auto;border:0">
                                        <div id="upload-label">
                                          <i class="bi bi-upload bold-upload" id="display-bold" onclick="$('.dropzone').get(0).dropzone.hiddenFileInput.click()"></i>
                                        </div> 
                                    </div>
                                    <div class="fallback">                            
                                        <input type="hidden" name="profile_picture" id="filenames" value="{{old('filenames')}}" />
                                    </div>
                            </div>
                        </div>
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
              <div class="row">
                <div>
                    <label class="form-label">Location<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="address" name="address" class="form-control @error('address') is-invalid @enderror" type="text" value="{{ $model->address }}">
                      <input type="hidden" id="latitude" name="latitude" value="{{ $model->latitude }}">
                      <input type="hidden" id="longitude" name="longitude" value="{{ $model->longitude }}">
                    </div>
                    @error('location')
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
              <div class="col-6">
                <label class="form-label">Agency<span class="text-danger">*</span></label>
                <div class="input-group">

                    <select name="agency_id" class="form-control form-select" aria-label="Default select example">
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
              <div class="col-6">
                <label class="form-label">Status<span class="text-danger">*</span></label>
                <div class="input-group">

                    <select name="status" class="form-control form-select" aria-label="Default select example">
                        <!--option value="0">Select Status</option-->
                        @foreach ($status as $key=>$statusvalue)
                            <option value="{{ $key }}" {{ ($key == $model->status)?'selected':''}}>{{ $statusvalue }}</option>
                        @endforeach

                      </select>
                </div>
                @error('status')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-6">
                <label class="form-label">Skill Category<span class="text-danger">*</span></label>
                <div class="input-group">

                    <select name="skill_category_id" class="form-control form-select" aria-label="Default select example">
                        <option value="">Select Skill Category</option>
                        @foreach ($skill_categories as $skillcategory)
                            <option value="{{ $skillcategory->id}}" {{ ($skillcategory->id == $model->skill_category_id)?'selected':''}}>{{ $skillcategory->name }}</option>
                        @endforeach

                      </select>
                </div>
                @error('skill_category_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Badge<span class="text-danger">*</span></label>
                <div class="input-group">

                  <select name="badge_id" class="form-control form-select" aria-label="Default select example">
                      <option value="">Select Badge</option>
                      @foreach ($badges as $badge)
                          <option value="{{ $badge->id}}" {{ ($badge->id == $model->badge_id)?'selected':''}}>{{ $badge->name }}</option>
                      @endforeach

                    </select>
                  </div>
                  @error('badge_id')
                  <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
            </div>
            <div class="row">
              <div class="mt-5">
              <button class="btn btn-primary" type="submit">Update Trader</button>
                <a href="{{ route('trader.index') }}" class="btn btn-primary black-button">Cancel</a>
                <a href="" class="btn btn-secondary btn btn-primary">Reset</a>
              </div>
            </div>
            <!-- <button class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0" type="submit">Save</button> -->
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
            },
            skill_category_id:{
                required:true,
            },
            badge_id:{
                required:true,
            }
        },

        submitHandler: function(form) {
           form.submit();
        }
    });
</script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet" />
{{-- ...Some more scripts... --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?key=AIzaSyCrmh8yLjd1qXmwHaN-v9UKNoZ3mtRB6W8&libraries=places,geometry&callback=initialize&loading=async"></script>
<script type="text/javascript">
  Dropzone.autoDiscover = false;  
var dropzone = new Dropzone('div#imgzone', {
    url: "{{ route('agent.storeImage') }}",
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    addRemoveLinks:true,
    thumbnailWidth: 200,
    uploadMultiple: false,
    maxFiles: 1,
    acceptedFiles: ".jpeg,.jpg,.png,.gif,.webp",
    success: function(file, response) {
        $('#filenames').val(response.name);    
        if($('#filenames').val(response.name)){
            $('#upload-label').css('visibility', 'hidden');
        }        
    },     
    init: function() {
      this.on("maxfilesexceeded", function(file) {
            this.removeAllFiles();
            this.addFile(file);
      });
    }     
});  
let mockFile = { name: "{{$model->profile_picture}}",size:100};
if(mockFile.name){
    $('#upload-label').css('visibility', 'hidden');
    dropzone.displayExistingFile(mockFile,"{{asset($model->profile_picture)}}");  
}
$('.dz-remove').on('click',function(){
    $('#upload-label').css('visibility', 'visible');
});
    function initialize() {
            const input = document.getElementById('address');
            const autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.setComponentRestrictions({
            country: ["in","ae"],
        });
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            $('#latitude').val(place.geometry.location.lat());
            $('#longitude').val(place.geometry.location.lng());
        });
    }
</script>
@endsection
