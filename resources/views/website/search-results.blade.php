@extends('website.layouts.master')
@section('title')
Search Results
@endsection
@section('content')


<div class="top-content banner-outer">
  <!-- <div class="row skill-title text-center">
    <h1>
      Search Results
    </h1>


    <ul class="skill-breadcrumbs d-flex justify-content-center">
      <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
      <li>Search Results</li>
    </ul>
  </div> -->
  <div class="container text-center pb-5">
    <form id="createform" class="regular-form" action="{{ route('searchform') }}" method="get">
      <div class="row justify-content-center skill-title">
        <div class="col-8 search-outside">
          <div class="input-group job-search">
            <input type="search" class="form-control" placeholder="Enter Job Title, Keywords" name="search_input" value="{{$_GET['search_input']??''}}">
            <i class="bi bi-search"></i>
          </div>
          <!-- <select class="form-select" name="search_type">
            <option value=1 @if($text==1) {{ 'selected' }} @endif>Jobs</option>
            <option value=2 @if($text==2) {{ 'selected' }} @endif>Tradiees</option>
          </select> -->
             <div class="switch-field">
                <input type="radio" id="radio-one" name="search_type" value="1" @if($text==1) {{ 'checked' }} @endif/>
                <label for="radio-one">Jobs</label>
                <input type="radio" id="radio-two" name="search_type" value="2" @if($text==2) {{'checked' }} @endif/>
                <label for="radio-two">Tradiees</label>
            </div>
          <button type="button " class="btn search-btn">Search</button>
        </div>
      </div>
    </form>
  </div>
</div>
<div class="container">
  <h3 class="mt-4 ms-3">Search Results</h3>
  <div class="marquee-container pt-0">
    <div class="row search-rslt">
      @if($text == 1)
      @if(count($jobs))
      @foreach($jobs as $_job)
      @php
      if($_job->image && (File::exists(public_path($_job->image)))){
      $thumbnail = asset($_job->image);
      }else{
      $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
      }
      @endphp
      <a href="{{route('get.resultdetail', [$_job->id,$text]) }}" class="col-lg-3 scroll-card search-result job-outer">
        <img src="{{$thumbnail}}" />
        @if($_job->status != 7)
        <div class="job_tag">
          <span>New</span>
        </div>
        @endif
        <div class="job_card">
          <h3>{{$_job->SkillCategory?$_job->SkillCategory->name:'NA'}}</h3>
           @if($_job->status != 7)
            <h5 class="tradies">{{$_job->agency?$_job->agency->agency_name:"NA"}}</h5>
            @endif
          <h4>${{$_job->minimum_price}} - ${{$_job->maximum_price}}</h4>
          <h5>{{mb_strimwidth($_job->location,0,30,'...')}}</h5>
        </div>
      </a>
      @endforeach
      @else
      No Result Found
      @endif
      @elseif($text == 2)
      @if(count($traders))
      @foreach($traders as $_trader)
      @php
      if($_trader->profile_picture && (File::exists(public_path($_trader->profile_picture)))){
      $thumbnail = asset($_trader->profile_picture);
      }else{
      $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
      }
      @endphp
      <a href="{{route('get.resultdetail', [$_trader->id,$text]) }}" class="col-lg-3 scroll-card search-result job-outer">
        <img src="{{$thumbnail}}" />
        <!-- <div class="job_tag">
          <span>New</span>
        </div> -->
        <div class="job_card">
          <h3>{{$_trader->first_name?$_trader->first_name:'NA'}}</h3>
          <!-- <h5 class="tradies">agency1</h5>
          <h4>$100.00 - $500.00</h4> -->
          <h5>{{mb_strimwidth($_trader->address,0,30,'...')}}</h5>
        </div>
      </a>
      @endforeach
      @else
      No Result Found
      @endif
      @endif
    </div>
  </div>
  <!-- Pagination -->
  <div class="container">
    <div class="row">
      <div class="col-12 col-md-12">
        <div class="pagination__row">
          @if($jobs)
          {{ $jobs->onEachSide(5)->withQueryString()->links() }}
          @elseif($traders)
          {{ $traders->onEachSide(5)->withQueryString()->links() }}
          @endif
        </div>
      </div>
    </div>
  </div>
  <!-- Pagination end -->
</div>

<section class="about-blue-footer about_skilled_trades mt-3">
  <div class="container">
    <div class="row about-blue-footer-right">
      <div class="col-xl-5 col-lg-4  col-md-0">
        <div class="abt-img-box">
          <img class="abt-mob-img" src="../images/psd-images/mobile1.png" />
          <img class="abt-arrow-img" src="../images/psd-images/roll-arrow.png" />
        </div>
      </div>
      <div class="col-xl-7 col-lg-8 col-md-12 abt-blue-desc">
        <h3>Connecting Skilled trades of Australia to their Community</h3>
        <p>We encourage diversity in hiring of women and underrepresented groups </p>


        <div class="d-flex mt-lg-5 mt-4 about-download">
          <a href="#">
            <div class="applestore whitestore social-media-banners d-flex me-3 me-xs-0 mb-xs-3">
              <i class="bi bi-apple blue-icn"></i>
              <div>
                <p>Download on the</p>
                <b>Apple Store</b>
              </div>
            </div>

          </a>

          <a href="#">
            <div class="googlestore social-media-banners d-flex">
              <i class="bi bi-google-play white-icn"></i>
              <div>
                <p>Get it on</p>
                <b>Google Play</b>
              </div>
            </div>

          </a>

          <!--<a href="#"><img class="me-3 mb-2 social-media-banner" src="../images/googleplay-btn.svg"></a>-->

        </div>
      </div>
    </div>
  </div>

</section>

@endsection