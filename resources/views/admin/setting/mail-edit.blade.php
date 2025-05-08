@extends('admin.layouts.master')
@section('title')
   Mail Settings
@endsection
@section('content')

    <div class="container-fluid middle-content dashboard-content">
        <div class="page-title">
            <h2 class="desktop-content"><i class="setting-black"></i>Mail Settings</h2>

            <h2 class="mobile-content"><i class="setting-black"></i>Mail Settings</h2>
        </div>
      <div class="skill-reg-form">
        <form id="createform" class="regular-form" action="{{ route('setting.maileditpost',$model->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          
            <div class="row">
              <div class="col-6">
                <label class="form-label">Mail Host<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="mail_host" name="mail_host" class="form-control @error('mail_host') is-invalid @enderror" type="text" value="{{ $model->mail_host }}">
                </div>
                @error('mail_host')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label class="form-label">Mail Port<span class="text-danger">*</span></label>
                <div class="input-group">
                  <input id="mail_port" name="mail_port" class="form-control @error('mail_port') is-invalid @enderror" type="text" value="{{ $model->mail_port }}">
                </div>
                @error('mail_port')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

              </div>
            <div class="row">
                <div class="col-6">
                  <label class="form-label">Mail Username<span class="text-danger">*</span></label>
                  <div class="input-group">
                  <input id="mail_username" name="mail_username" class="form-control @error('mail_username') is-invalid @enderror" type="email" value="{{ $model->mail_username }}" multiple>
                  </div>
                  @error('mail_username')
                      <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-6">
                  <label class="form-label">Mail Password<span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input id="mail_password" name="mail_password" class="form-control @error('mail_password') is-invalid @enderror" type="password" value="{{ $model->mail_password }}">
                  </div>
                  @error('mail_password')
                      <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
            </div>
            
            <div class="row">
              
            
              <div class="col-6">
                <label class="form-label">Mail Encryption<span class="text-danger">*</span></label>
                <div class="input-group">
                        <select name="mail_encryption" class="form-control form-select @error('mail_encryption') is-invalid @enderror" aria-label="mail_encryption" id="mail_encryption">                       
                        <option value="" @if(!old('mail_encryption')) {{ 'selected' }} @endif>Select Mail Encryption</option>
                            @foreach (['tls'=>'TLS','ssl'=>'SSL'] as $key=> $encryption)
                            <option value="{{ $key }}" @if($key == $model->mail_encryption) {{ 'selected' }} @endif>{{ $encryption }}</option>
                            @endforeach
                          </select>
                    </div>
                @error('mail_encryption')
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
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?key={{config('app.places_key')}}&libraries=places,geometry&callback=initialize&loading=async"></script>
<script type="text/javascript">
function initialize() {
        const input = document.getElementById('address');
        const autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.setComponentRestrictions({
        country: ["au","in"],
    });
    autocomplete.addListener('place_changed', function() {
        const place = autocomplete.getPlace();
        $('#latitude').val(place.geometry.location.lat());
        $('#longitude').val(place.geometry.location.lng());
    });
}

</script>
@endsection
