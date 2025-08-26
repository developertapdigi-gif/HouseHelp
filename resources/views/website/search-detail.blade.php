@extends('website.layouts.master')
@section('title')
Search Details
@endsection
@section('content')
@php
use App\Models\Setting;
$model = Setting::setting();
@endphp
<br>
<div class="service-section-margin job-detailpage">
  @if($text == 1)
  <div class="container service-section-margin service-detail">
    <div class="row">
      <div class="col-xl-8 col-lg-7 col-12">
        @php
        if($job->image && (File::exists(public_path($job->image)))){
        $thumbnail = asset($job->image);
        }else{
        $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
        }
        @endphp
        <img src="{{$thumbnail}}" width="100%">
        <div class="job-description mt-5">
          <h2>Job Title</h2>
          <p>{{ucfirst($job->title)}}
          </p>
        </div>
        @if($job->note)
        <div class="job-description mt-5">
          <h2>Job Description</h2>
          <p>{{$job->note}}
          </p>
        </div>
        @endif
        <div class="job-description">
          <h2>Skill & Experience</h2>
          <ul>
            <li>
              Skill Category : {{$job->skill?$job->skill->name:"NA"}}
            </li>
            <li>
              Experience : {{$job->badge?$job->badge->name ." (".$job->badge->minimum_range ." to ".$job->badge->maximum_range ."years)" : "NA"}}
            </li>

          </ul>
        </div>
        <hr>
      </div>
      <div class="col-xl-4 col-lg-5 col-12 ps-lg-5 ps-auto">
        <div class="detail-job-result">
          <div class="job-detail-page detail-img align-items-center">
            @if($job->status != 7)
            @php
            if($job->agency->logo && (File::exists(public_path($job->agency->logo )))){
              $thumbnail = asset($job->agency->logo );
            }elseif($job->agency->profile_picture && (File::exists(public_path($job->agency->profile_picture )))){
            $thumbnail = asset($job->agency->profile_picture );
            }else{
            $thumbnail = url('/').'/images/icons/new-profile.svg';
            }
            @endphp
            <img src="https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width="40" height = "40">
            <div>

              <h4>{{$job->agency->agency_name? $job->agency->agency_name : "NA"}}</h4>
              <span><input class="rating trader-rating trader_star-rating" max="5" step="0.05" style="--fill:orange;--value:{{$job->agency->over_all_rating??0}}" type="range" value="{{$job->agency->over_all_rating??0}}"></span>
            </div>
            @else
            <img src="{{ $model['favicon'] }}" width="40" height = "40">
            <div>

              <h4>{{$job->title}}</h4>
            </div>
            @endif
          </div>
          <h5>{{$job->agency->about_agency}}</h5>
          <div class="applying-job">
            <a class="btn btn-primary" href="#linksection">Apply Job</a>
            <!-- <a class="btn btn-primary btn-white save-job">Save Job</a> -->
          </div>
          <hr>
          <!-- <div class="job-detail-page">
            <img src="{{ asset('images/job-status.svg') }}" width="26" height="26">
            <div>
              <h4>Job Status</h4>
              <span>{{ ($job->status == 7)?"Approved":$job->getStatusValue($job->status)}}</span>
            </div>
          </div> -->
          <div class="job-detail-page">
            <img src="{{ asset('images/location.svg') }}" width="25" height="25">
            <div>
              <h4>Location</h4>
              <span>{{$job->location}}</span>
            </div>
          </div>
          <div class="job-detail-page">
            <img src="{{ asset('images/salary.svg') }}" width="25" height="25">
            <div>
              <h4>Payment</h4>
              <span>${{$job->minimum_price}} - ${{$job->maximum_price}}</span>
            </div>
          </div>
          <div class="job-detail-page">
            <img src="{{ asset('images/job-start.svg') }}" width="25" height="25">
            <div>
              <h4>Start Date</h4>
              <span>{{date('d M Y',strtotime($job->start_date))}}</span>
            </div>
          </div>
          <div class="job-detail-page">
            <img src="{{ asset('images/job-end.svg') }}" width="25" height="25">
            <div>
              <h4>End date</h4>
              <span>{{date('d M Y',strtotime($job->end_date))}}</span>
            </div>
          </div>
        </div>

      </div>
    </div>
    <div class="marquee-container marquee-space">
      <div class="row">
        <h3 class="mb-2">Recent jobs</h3>
        @if(count($recent_jobs))
        @foreach($recent_jobs as $_recent_job)
        @php
        if($_recent_job->image && (File::exists(public_path($_recent_job->image)))){
        $thumbnail = asset($_recent_job->image);
        }else{
        $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
        }
        @endphp
        <a href="{{route('get.resultdetail', [$_recent_job->id,$text]) }}" class="col-lg-3 scroll-card search-result job-outer">

          <img src="{{$thumbnail}}" />
          @if($_recent_job->status != 7)
          <div class="job_tag">
            <span>New</span>
          </div>
          @endif
          <div class="job_card">
            <h3>{{$_recent_job->skill?$_recent_job->skill->name:"NA"}}</h3>
             @if($_recent_job->status != 7)
            <h5 class="tradies">{{$_recent_job->agency?$_recent_job->agency->agency_name:"NA"}}</h5>
            @endif
          <h4>${{$_recent_job->minimum_price}} - ${{$_recent_job->maximum_price}}</h4>
          <h5>{{mb_strimwidth($_recent_job->location,0,30,'...')}}</h5>
          </div>
        </a>
        @endforeach
        @else
          <h5>No Result Found</h5>
        @endif

      </div>
    </div>
  </div>
</diV>
@elseif($text == 2)
<div class="container service-section-margin service-detail">
  <div class="row">
    <div class="col-xl-8 col-lg-7 col-12">
      @php
      if($trader->profile_picture && (File::exists(public_path($trader->profile_picture )))){
      $thumbnail = asset($trader->profile_picture );
      }else{
      $thumbnail = url('/').'/images/icons/new-profile.svg';
      }
      @endphp
      @if(count($trader->posts))
      <div class="row detail-image2">
      @foreach ($trader->posts as $post)
        @php $media = $post->oneImageOrVideo; @endphp
        @if($media)
          @if($media->type == 1)
          <div class="col-md-3 col-6">
            <a href="{{route('get.trader.post.detail',$post->id)}}"><img src="{{ asset($media->path) }}" alt="Post Image" swidth="100%"></a>
          </div>
          @elseif($media->type == 2)
              
              <div class="col-md-3 col-6">
            <video width="300" controls>
                  <source src="{{ asset($media->path) }}" type="video/mp4">
                  Your browser does not support the video tag.
              </video>
          </div>
          @endif
        @else
          <h5>No Result Found</h5>   
        @endif
      @endforeach
      
      </div>
      @endif
     <!--  <div class="job-description mt-5">
        <h2>{{$trader->first_name . " " . $trader->last_name}}</h2>
        
      </div> -->
      <div class="job-description">
        <h2>Skill & Experience</h2>
        <ul>
          <li>
            Skill Category : {{$trader->skillCategory?$trader->skillCategory->name:"NA"}}
          </li>
          <li>
            Experience : {{$trader->badge?$trader->badge->name ." (".$trader->badge->minimum_range ." to ".$trader->badge->maximum_range ."years)" : "NA"}}
          </li>


        </ul>
      </div>
      <hr>
    </div>
    <div class="col-xl-4 col-lg-5 col-12 ps-lg-5 ps-auto">
      <div class="detail-job-result">
        <div class="job-detail-page">
          <img src="{{$thumbnail}}" width="40" height="40">
          <div>
            <h4>{{$trader->first_name . " " . $trader->last_name}}</h4>
            <span><input class="rating trader-rating trader_star-rating" max="5" step="0.05" style="--fill:orange;--value:{{$trader->over_all_rating??0}}" type="range" value="{{$trader->over_all_rating??0}}"></span>
          </div>
          <div class="w-100 text-end"><a class="btn hired" href="/login">Hired</a></div>
        </div>
        <div class="job-detail-page">
          <img src="{{ asset('images/location.svg') }}" width="25" height="25">
          <!--  <h5>{{$trader->address}}</h5> -->
         <div>
            @php 
              $split = explode(',',$trader->address);
            @endphp  
            @foreach($split as $_split)
              <h5>{{$_split}}</h5>
            @endforeach
          </div>
        </div>
      </div>

    </div>
  </div>
  <div class="marquee-container marquee-space">
    <div class="row">
      <h3 class="mb-2">Similar Tradies</h3>
      @if(count($recent_jobs))
        @foreach($recent_jobs as $_recent_job)
          @php
          if($_recent_job->profile_picture && (File::exists(public_path($_recent_job->profile_picture)))){
          $thumbnail = asset($_recent_job->profile_picture);
          }else{
          $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
          }
          @endphp
        <a href="{{route('get.resultdetail', [$_recent_job->id,$text]) }}" class="col-lg-3 scroll-card search-result job-outer">

          <img src="{{$thumbnail}}" />
          <div class="job_tag">
            <span>New</span>
          </div>
          <div class="job_card">
            <h3>{{$_recent_job->first_name ." ". $_recent_job->last_name}}</h3>
            <h5>{{Str::limit($_recent_job->address,30)}}</h5>
          </div>
        </a>
        @endforeach
      @else
        <h5>No Result Found</h5>
      @endif

    </div>
  </div>
</div>
    </div>
  @endif


  <section class="about-blue-footer about_skilled_trades mt-3" id="linksection">
    <div class="container">
      <div class="row about-blue-footer-right">
        <div class="col-xl-5 col-lg-4  col-md-0">
          <div class="abt-img-box">
            <img class="abt-mob-img" src="{{url('/')}}/images/psd-images/mobile1.png" />
            <img class="abt-arrow-img" src="{{url('/')}}/images/psd-images/roll-arrow.png" />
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