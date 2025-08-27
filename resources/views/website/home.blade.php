@extends('website.layouts.master')
@section('title')
Home
@endsection
@section('content')
  <div class="top-content banner-outer">
    <div class="row mt-md-5 mt-4  banner">
      <div class="col-md-6 col-sm-12 app-btn">
        <h1>The app built for more visibility, more jobs and more collaborations.</h1>
        <h3>Showcase your skills, explore tailored job opportunities and collaborate with leading tradies and construction companies across Australia for FREE.</h3>
        <div class="d-flex download-btn social-ads">
          <a href="#">
            <div class="applestore social-media-banners d-flex me-3 me-xs-0 mb-xs-3">
              <i class="bi bi-apple white-icn"></i>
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
</div>

          <!--<a href="#"><img class="me-3 mb-2 social-media-banner" src="{{ asset('images/googleplay-btn.svg') }}"></a>-->

        </div>
        <div class="col-md-6 col-12 banner_img1">
            <img src = "{{ asset('images/banner-2.png') }}" />
        </div>
      </div>

    </div>
  </div>
  <div class = "container text-center empower-tools">
    <h2 class = "mid-title dream-job">Your next job starts here</h2>
    <form id="createform" class="regular-form search-form" action="{{ route('searchform') }}" method="get">
      <div class = "row justify-content-center">
        <div class ="col-xl-8 col-lg-9 col-md-11 col-12 search-outside">
          <div class ="input-group job-search">
            <div class="search_iconbar"> 
              <i class="bi bi-search"></i>
            <input type = "search" class = "form-control search-jobs search-field" placeholder = "Look up tradies or jobs near you" name="search_input">
            </div>
            <hr>
            <input type = "search" class = "form-control search-field location-select" placeholder = "location" name="search_location">
          </div>

            <div class="switch-field">
              <input type="radio" id="radio-one" name="search_type" value="1"/>
              <label for="radio-one">Jobs</label>
              <input type="radio" id="radio-two" name="search_type" value="2" />
              <label for="radio-two">Tradies</label>
            </div>
          <button type = "button " class ="btn search-btn">Search</button>
        </div>
      </div>
    </form>
  </div>
  @if(count($jobs))
  <div class ="container-fluid d-none" id="jobs-home">
    <div class = "marquee-container marquee-space swiper">
      <div class="marquee-track marquee-left swiper-wrapper job-card-1">
        
        @foreach($jobs as $_job)
        @php   
          if($_job->image && (File::exists(public_path($_job->image)))){
            $thumbnail = asset($_job->image);
          }else{
            $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
          }                                                  
        @endphp
          
        <div class = "job-outer swiper-slide">
          <a class ="scroll-card" href ="{{route('get.resultdetail', [$_job->id,1]) }}">
      
            <img src="{{$thumbnail}}" />
          <!-- <div class = "job_tag">
            <span>New</span>
          </div> -->
          <div class = "job_card">
            <h3>{{$_job->SkillCategory?$_job->SkillCategory->name:'NA'}}</h3>
            <!-- <h5 class = "tradies">agency1</h5> -->
            <h4>${{$_job->minimum_price}} - ${{$_job->maximum_price}}</h4>
            <h5>{{mb_strimwidth($_job->location,0,30,'...')}}</h5>
          </div>
        </a>
        </div>
        @endforeach
        

      </div>
    </div>
</div>
@endif
@if(count($merged))
  <div class ="container-fluid" id="mix-home">
    <div class = "marquee-container marquee-space swiper">
      <div class="marquee-track marquee-left swiper-wrapper job-card-1">
        @foreach ($merged as $item)
        @if ($item instanceof App\Models\User)
        @php             if($item->profile_picture && (File::exists(public_path($item->profile_picture)))){
            $thumbnail = asset($item->profile_picture);
          }else{
            $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
          }                                                  
        @endphp
            <div class = "job-outer swiper-slide">
          <a class ="scroll-card" href ="{{route('get.resultdetail', [$item->id,2]) }}">
      
            <img src="{{$thumbnail}}" />
          <div class = "job_tag">
            <span>{{$item->skillCategory->name}}</span>
          </div> 
          <div class = "job_card">
            <h3>{{$item->first_name . " " . $item->last_name}}</h3>
            <!-- <h5 class = "tradies">agency1</h5> -->
            <!-- <h4>${{$item->minimum_price}} - ${{$item->maximum_price}}</h4> -->
            <h5>{{mb_strimwidth($item->address,0,30,'...')}}</h5>
            <h5>{{$item->badge?$item->badge->name:''}}</h5>
          </div>
        </a>
        </div>
         @elseif ($item instanceof App\Models\Job)
         @php   
          if($item->image && (File::exists(public_path($item->image)))){
            $thumbnail = asset($item->image);
          }else{
            $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
          }                                                  
        @endphp
            <div class = "job-outer swiper-slide">
          <a class ="scroll-card" href ="{{route('get.resultdetail', [$item->id,1]) }}">
      
            <img src="{{$thumbnail}}" />
          <!-- <div class = "job_tag">
            <span>New</span>
          </div> -->
          <div class = "job_card">
            <h3>{{$item->SkillCategory?$item->SkillCategory->name:'NA'}}</h3>
            <!-- <h5 class = "tradies">agency1</h5> -->
            <h4>${{$item->minimum_price}} - ${{$item->maximum_price}}</h4>
            <h5>{{mb_strimwidth($item->location,0,30,'...')}}</h5>
          </div>
        </a>
        </div>
        @endif
    @endforeach

      </div>
    </div>
</div>
@endif
@if(count($traders))
<div class ="container-fluid d-none" id="trader-home">
    <div class = "marquee-container marquee-space swiper">
      <div class="marquee-track marquee-left swiper-wrapper job-card-1">
        
        @foreach($traders as $_trader)
        @php   
          if($_trader->profile_picture && (File::exists(public_path($_trader->profile_picture)))){
            $thumbnail = asset($_trader->profile_picture);
          }else{
            $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
          }                                                  
        @endphp
          
        <div class = "job-outer swiper-slide">
          <a class ="scroll-card" href ="{{route('get.resultdetail', [$_trader->id,2]) }}">
      
            <img src="{{$thumbnail}}" />
          <div class = "job_tag">
            <span>{{$item->skillCategory?$item->skillCategory->name:''}}</span>
          </div> 
          <div class = "job_card">
            <h3>{{$_trader->first_name . " " . $_trader->last_name}}</h3>
            <!-- <h5 class = "tradies">agency1</h5> -->
            <!-- <h4>${{$_trader->minimum_price}} - ${{$_trader->maximum_price}}</h4> -->
            <h5>{{mb_strimwidth($_trader->address,0,30,'...')}}</h5>
            <h5>{{$_trader->badge?$_trader->badge->name:''}}</h5>
          </div>
        </a>
        </div>
        @endforeach
       

      </div>
    </div>
</div>
 @endif
  <section class="empower-tools container">
    <h2 class="mid-title">
    Empowering Aussie tradies with innovative tools to thrive in today’s competition  
    </h2>
    <div class="empower-images community justify-content-center desktop-content1 row">
      <div class="col-lg-3 col-md-3 col-12"><img src="{{ asset('images/Screen_1.png') }}" />
        <p>Showcase your work</p>
      </div>
      <div class="col-lg-3 col-md-3 col-12"><img src="{{ asset('images/Screen-4.png') }}" />
        <p>Connect with community</p>
      </div>
      <div class="col-lg-3 col-md-3 col-12"><img src="{{ asset('images/Screen-2.png') }}" />
        <p>Smart and direct job matching</p>
      </div>
      <div class="col-lg-3 col-md-3 col-12"><img src="{{ asset('images/mobile_screen.png') }}" />
        <p>Automated job Recommendations</p>
      </div>
    </div>


    <div id="carouselExampleControls" class="carousel slide mobile-content1" data-bs-ride="carousel">
    <ol class="carousel-indicators app-image-indicators">
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="3" aria-label="Slide 3"></button>
  </ol>
      <div class="carousel-inner competition">
        <div class="carousel-item active" >
          <div>
            <img class="d-block" src="{{ asset('images/Screen_1.png') }}"  />
            <p>Showcase your work</p>
          </div>
        </div>
        <div class="carousel-item">
          <div>
            <img class="d-block" src="{{ asset('images/Screen-4.png') }}" />
            <p>Connect with community</p>
          </div>
        </div>
        <div class="carousel-item">
          <div>
            <img class="d-block" src="{{ asset('images/Screen-2.png') }}"/>
            <p>Smart and direct job matching</p>
          </div>
        </div>
        <div class="carousel-item">
          <div>
            <img class="d-block" src="{{ asset('images/mobile_screen.png') }}"/>
            <p>Automated job Recommendations</p>
          </div>
        </div>
      </div>

    
    </div>

  </section>

 <section class="slider-section">
    <div class = "trade-people-slider">
    <h2 class="mid-title">
    Explore the platform to connect with skilled tradespeople
    </h2>
    <p class="slider-sub-detail">Tap into a vast network of job ready tradies, hire the right people for your jobs in minutes and manage them well online.</p>
</div>
    <div class="container-fluid text-center my-3 slider-home"> 


        <!-----------------new slider--------->
        <section class="center_slider slider">
          <div>
            <img src="{{ asset('images/psd-images/home-slider-img-1.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/psd-images/home-slider_image_2.png') }}">
          </div>
          <div>
            <img src="{{ asset('images/psd-images/home-slider-img-3.png') }}">
          </div>

        </section>

      </div>
    </div>

  </section>
  <section class="blue-footer">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-xl-9 col-md-8 col-8 post-job">
          <h3>Post a Job</h3>
          <p>Start hiring the tradies far or near you with confidence.</p>
        </div>
        <div class="col-xl-3 col-md-4 col-4 start-trial">
         <a href="{{ route('user.register') }}"> <button class="skill-primary-btn white-btn strt-now"><text>Start Now</text> <p class="blue-circle post-btn"><img
                src="{{ asset('images/icons/start-now.png') }}" /></p></button></a>

        </div>
      </div>
    </div>

  </section>

  @endsection

  @section('script')
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script type="text/javascript">
document.addEventListener("DOMContentLoaded", function () {
    const totalSlides = document.querySelectorAll(".swiper .swiper-slide").length;
    const isMobile = window.innerWidth <= 480;

    const swiper = new Swiper(".swiper", {
        speed: 10000,
        initialSlide: 0,
        loop: true,
        loopedSlides: totalSlides,
        zoom: true,
        keyboard: true,
        pagination: false,
        navigation: false,

        autoplay: (isMobile && totalSlides > 1) || (!isMobile && totalSlides >= 5) ? {
            delay: 1,
            disableOnInteraction: false
        } : false,

        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            480: {
                slidesPerView: 2
            },
            765: {
                slidesPerView: 2
            },
            1000: {
                slidesPerView: 5
            },
            1200: {
                slidesPerView: 6
            },
            1440: {
                slidesPerView: 5
            }
        },
    });
});

  const selectedTypes = document.querySelectorAll('input[name="search_type"]');
  selectedTypes.forEach(selectedType => {
    selectedType.addEventListener('change', () => {
      const selected = document.querySelector('input[name="search_type"]:checked');
      console.log(selected);
      if (selected.value == 1) {
        $('#trader-home').addClass('d-none');
        $('#jobs-home').removeClass('d-none');
        $('#mix-home').addClass('d-none');
      }else if(selected.value == 2){
        $('#jobs-home').addClass('d-none');
        $('#trader-home').removeClass('d-none');
        $('#mix-home').addClass('d-none');
      }
    });
  });
  document.addEventListener("DOMContentLoaded", function () {
    const marqueeTrack = document.querySelector(".marquee-trackw");
    const jobCount = document.querySelectorAll(".marquee-trackw .job-outer").length;

    if (jobCount <= 5) {
        marqueeTrack.classList.add("no-scroll");
    }
});
</script>
@endsection