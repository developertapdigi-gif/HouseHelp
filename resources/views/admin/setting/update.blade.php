@extends('admin.layouts.master')
@section('title')
   Settings
@endsection
@section('content')

    <div class="container-fluid middle-content dashboard-content">
        <div class="page-title">
            <h2 class="desktop-content"><i class="setting-black"></i>Settings</h2>

            <h2 class="mobile-content"><i class="setting-black"></i>Settings</h2>
        </div>
      <div class="skill-reg-form">
        <form id="createform" class="regular-form" action="{{ route('setting.update',$model->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="row mt-3">
            <label for="site_logo">Website Logo</label>
            @php
            if($model->site_logo && (File::exists(public_path($model->site_logo)))){
              $thumbnail_logo = asset($model->site_logo);
            }else{
              $thumbnail_logo = url('/').'/images/logo.png';
            }   
            @endphp
            <div class="col-4">
            <img src="{{$thumbnail_logo}}" height="80px" width="100px"/>
          </div>
             <div class="form-group">
                <input type="file" class="form-control @error('site_logo') is-invalid @enderror" name="site_logo" accept="image/*">
             </div>
         </div>
            <div class="row">
              <div class="col-4">
                <label class="form-label">Website Name<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="site_name" name="site_name" class="form-control @error('site_name') is-invalid @enderror" type="site_name" value="{{ $model->site_name }}">
                </div>
                @error('site_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              

              </div>
              <div class="row mt-3">
            <label for="site_logo">Website FavIcon</label>
            @php
            if($model->favicon && (File::exists(public_path($model->favicon)))){
              $thumbnail = asset($model->favicon);
            }else{
              $thumbnail = url('/').'/images/favicon.png';
            }   
            @endphp
            <div class="col-4">
            <img src="{{$thumbnail}}" height="70px" width="100px"/>
          </div>
             <div class="form-group">
                <input type="file" class="form-control @error('favicon') is-invalid @enderror" name="favicon" accept="image/*">
             </div>
         </div>
            <div class="row">
                <div class="col-12">
                <label class="form-label">Email<span class="text-danger">*</span></label>
                <div class="input-group">
                <input id="emails" name="emails" class="form-control @error('emails') is-invalid @enderror" type="email" value="{{ $model->emails }}" multiple>
                </div>
                @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                </div>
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
            <div class="row">
              <div class="col-6">
                <label class="form-label">Weekly Reminder</label>
                <div class="input-group">
                  <input id="weekly_reminder" name="weekly_reminder" min="0" class="form-control @error('weekly_reminder') is-invalid @enderror" type="number" value="{{ $model->weekly_reminder }}">
                </div>
              
              </div>
              <div class="col-6">
                <label class="form-label">Monthly Reminder</label>
                <div class="input-group">
                  <input id="monthly_reminder" name="monthly_reminder" min="0" class="form-control @error('monthly_reminder') is-invalid @enderror" type="number" value="{{ $model->monthly_reminder }}">
                </div>
              
              </div>
            </div>
            <div class="row">
              <div class="col-4">
                <label class="form-label">Facebook Link<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="fb_link" name="fb_link" class="form-control @error('fb_link') is-invalid @enderror" type="fb_link" value="{{ $model->fb_link }}">
                </div>
                @error('fb_link')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-4">
              <label class="form-label">Twitter Link<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="twitter_link" name="twitter_link" class="form-control @error('twitter_link') is-invalid @enderror" type="twitter_link" value="{{$model->twitter_link }}">
                </div>
                @error('twitter_link')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-4">
              <label class="form-label">Instagram Link<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="instagram_link" name="instagram_link" class="form-control @error('instagram_link') is-invalid @enderror" type="instagram_link" value="{{ $model->instagram_link }}">
                </div>
                @error('instagram_link')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

              </div>

            
            <div class="mt-5">
                <button class="btn btn-primary" type="submit">Save Changes</button>
            </div>
          </form>
        </div>
    </div>

@endsection
@section('script')
<script src="{{asset('js/additional-methods.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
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
        $('#latitude').val(place.geometry.location.lat());
        $('#longitude').val(place.geometry.location.lng());
    });
}

</script>
@endsection
