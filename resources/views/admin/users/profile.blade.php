@extends('admin.layouts.master')
@section('title')
   My Profile
@endsection
@section('content')
<div class="container skill-reg-form pb-5">
  <div class="page-title">
     <h2 class="mobile-hide"><i class="profile-black"></i>Profile</h2>
  </div>
  @if(Auth::user()->hasRole('agency') && empty($model->agency_name) )
   <div class="row">
      <div class="col-12">
        <div class="d-flex flex-column flex-sm-row bg-danger p-3 mb-3 text-white">
           <span class="svg-icon svg-icon-2hx svg-icon-danger me-4 mb-5 mb-sm-0">
             <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><path fill="#ffffff" d="M21.99 4c0-1.1-.89-2-1.99-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4zM18 14H6v-2h12zm0-3H6V9h12zm0-3H6V6h12z"/></svg>
            </span>
            <div class="d-flex flex-column pe-0 pe-sm-10">
              <h4 class="fw-bold">Warning</h4>
              <span>{{ __('Your account is incomplete, Please fill out all required fields.') }}</span>
            </div>
        </div>
      </div>
  </div>
  @endif
  <div class="row  py-1">
    <div class="col-12 col-lg-10 m-auto">
      <form id="createform" class="regular-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
          <div class="row">
            <div class="col-6">
              <label class="form-label">First Name</label>
              <div class="form-group">
                <input id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" type="text" value="{{ $model->first_name }}">
              </div>
              @error('first_name')
                  <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-6">
              <label class="form-label">Last Name</label>
              <div class="form-group">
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
              <div class="form-group">
                <input id="email" name="email" class="form-control @error('email') is-invalid @enderror" type="email" value="{{ $model->email }}">
              </div>
              @error('email')
                  <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-6">
              <label class="form-label">Mobile</label>
              <div class="form-group">
                <input id="mobile" name="mobile" class="form-control @error('mobile') is-invalid @enderror" type="text" value="{{ $model->mobile }}">
              </div>
              @error('mobile')
                  <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <!-- <div class="row mt-3">
             <label for="profile_picture">Profile Picture</label>
              <div class="form-group">
                 <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" accept="image/*">
              </div>
          </div> -->
            <div class="row">  
                  <div class="col-md-12">        
                            <label>Upload Profile Picture</label>                         
                                    <div id="imgzone"  class="dropzone upload_dropZone" style="height:auto;border:0">
                                        <div id="upload-label">
                                <i class="bi bi-upload bold-upload" id="display-bold" onclick="$('.dropzone').get(0).dropzone.hiddenFileInput.click()"></i>
                            </div> </div>
                                    <div class="fallback">                            
                                        <input type="hidden" name="profile_picture" id="filenames" value="{{$model->profile_picture}}" />
                                    </div>
                  </div>
            </div>
          <div class="row">
              <div class="mt-5">
                <button class="btn btn-primary" type="submit">Update Profile</button>
              </div>
          </div>
        </form>
    </div>
  </div>
  <hr/>
  @hasrole('admin')
  @else
  @if(Auth::user()->user_type == 2)
  <div class="row py-1 mt-3">
    <div class="col-12 col-lg-10 m-auto">
      <form class="regular-form" action="{{ route('updateagency') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-6">
              <label class="form-label">Agency Name</label>
              <div class="form-group">
                <input id="agency_name" name="agency_name" class="form-control @error('agency_name') is-invalid @enderror" type="text" value="{{ $model->agency_name }}">
              </div>
              @error('agency_name')
                  <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
        </div>
        <div class="row">
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">About Agency</label>
                    <textarea class="form-control" id="about_agency" name="about_agency" rows="6\4" value="{{  $model->about_agency }}">{{$model->about_agency}}</textarea>
                </div>
            </div>
        <div class="row">
            <div>
                <label class="form-label">Location<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="address" name="address" class="form-control @error('address') is-invalid @enderror" type="text" value="{{ $model->address }}">
                  <input type="hidden" id="latitude" name="latitude" value="{{$model->latitude }}">
                  <input type="hidden" id="longitude" name="longitude" value="{{ $model->longitude }}">
                  <input type="hidden" id="street" name="street" value="{{ $model->street }}">
                  <input type="hidden" id="city" name="city" value="{{ $model->city }}">
                  <input type="hidden" id="pincode" name="pincode" value="{{ $model->pincode }}">
                  <input type="hidden" id="state" name="state" value="{{ $model->state }}">
                  <input type="hidden" id="country" name="country" value="{{ $model->country }}">
                </div>
                @error('address')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label for="facebook_url">Facebook Url</label>
            <input type="url" name="facebook_url" id="facebook_url" class="form-control" pattern="https://.*" size="30" value="{{ $model->facebook_url }}"/>
          </div>
          <div class="col-md-4">
            <label for="linkedin_url">Linkedin Url</label>
            <input type="url" name="linkedin_url" id="linkedin_url" class="form-control" pattern="https://.*" size="30" value="{{ $model->linkedin_url }}"/>
          </div>
          <div class="col-md-4">
            <label for="twitter_url">Twitter Url</label>
            <input type="url" name="twitter_url" id="twitter_url" class="form-control" pattern="https://.*" size="30" value="{{ $model->twitter_url }}"/>
          </div>
        </div>
        <!-- <div class="row">
            <div class="col-8">
                <label for="logo">Agency Logo</label>
                 <div class="form-group">
                    <input type="file" class="form-control @error('logo') is-invalid @enderror" name="logo" accept="image/*">
                 </div>
             </div>
        </div> -->
        <div class="row">  
                    <div class="col-md-12">        
                            <label>Agency Logo</label>                         
                                    <div id="logozone"  class="dropzone dropzone_logo upload_dropZone_logo" style="height:auto;border:0">
                                        <div id="upload-label-logo">
                                <i class="bi bi-upload bold-upload-logo" id="display-bold-logo" onclick="$('.dropzone_logo').get(0).dropzone.hiddenFileInput.click()"></i>
                            </div> </div>
                                    <div class="fallback">                            
                                        <input type="hidden" name="logo" id="filenames_logo" value="{{$model->logo}}" />
                                    </div>
                    </div>
                </div>
        <div class="row">
              <div class="mt-5">
                <button class="btn btn-primary" type="submit">Update Agency Details</button>
              </div>
          </div>
        <!-- <div class="submit-buttons">
            <button type="submit" class="btn btn-primary">Update Agency Details</button>
         </div> -->
      </form>
    </div>
  </div>
  @endif
</hr>
  @endhasrole
  <div class="row  py-1 mt-3">
    <div class="col-12 col-lg-10 m-auto">
      <form class="regular-form" action="{{ route('changepassword') }}" method="POST">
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
        <div class="row">
              <div class="mt-5">
                <button class="btn btn-primary" type="submit">Update password</button>
              </div>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection
@section('script')
<style>
  #upload-label-logo {
    background: rgba(231, 97, 92, 0);
    color: #fff;
    position: absolute;
    height: 65px;
    left: 0;
    right: 0;
    margin-right: auto;
    margin-left: auto;
    min-width: 15%;
    text-align: center;
    cursor: pointer;
    z-index: 99;
}
#upload-label-logo i {
    text-align: center;
    display: block;
    color: #cccccc;
    height: 74px;
    font-size: 40px;
    position: absolute;
    top: -24px;
    left: 0;
    right: 0;
    margin-right: auto;
    margin-left: auto;
    cursor: pointer;
}
i.bold-upload-logo {
    display: block;
    font-weight: bold;
    text-align: center;
    justify-content: center;
    margin-left: auto;
    margin-right: auto;
    font-size: 40px;
    color: #d8d8d8;
}
</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet" />
{{-- ...Some more scripts... --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script type="text/javascript">
  Dropzone.autoDiscover = false;  
var dropzone = new Dropzone('div#imgzone', {
    url: "{{ route('user.storeMedia') }}",
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    addRemoveLinks:true,
    thumbnailWidth: 200,
    uploadMultiple: false,
    maxFiles: 1,
    clickable: true,
    //clickable: "#upload-label",
    dictDefaultMessage: "Drag & Drop or click to upload image",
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
    $('#filenames').val('');
});

Dropzone.autoDiscover = false;  
var dropzonelogo = new Dropzone('div#logozone', {
    url: "{{ route('user.storeMedia') }}",
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    addRemoveLinks:true,
    thumbnailWidth: 200,
    uploadMultiple: false,
    maxFiles: 1,
    clickable: true,
    //clickable: "#upload-label",
    dictDefaultMessage: "Drag & Drop or click to upload logo",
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
        },

        submitHandler: function(form) {
           form.submit();
        }
    });
</script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?key=AIzaSyCrmh8yLjd1qXmwHaN-v9UKNoZ3mtRB6W8&libraries=places,geometry&callback=initialize&loading=async"></script>
<script type="text/javascript">
    function initialize() {
            const input = document.getElementById('address');
            const autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.setComponentRestrictions({
            country: ["in","ae"],
        });
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            console.log(place);
            $('#latitude').val(place.geometry.location.lat());
            $('#longitude').val(place.geometry.location.lng());
            for (var i = 0; i < place.address_components.length; i++) {
              for (var j = 0; j < place.address_components[i].types.length; j++) {
                if (place.address_components[i].types[j] == "postal_code") { /* pincode */
                  $('#pincode').val(place.address_components[i].long_name);
                }else  if (place.address_components[i].types[j] == "route") {
                    $('#street').val(place.address_components[i].long_name);
                }else  if (place.address_components[i].types[j] == "locality") {
                    $('#city').val(place.address_components[i].long_name);
                }else if (place.address_components[i].types[j] == "administrative_area_level_1") {
                    $('#state').val(place.address_components[i].long_name);
                }else  if (place.address_components[i].types[j] == "country") {
                    $('#country').val(place.address_components[i].long_name);
                }
              }
            }
        });
    }
</script>
@endsection
