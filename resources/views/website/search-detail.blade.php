@extends('website.layouts.master')
@section('title')
Search Details
@endsection
@section('content')


<div class="top-content banner-outer">
        <div class="row skill-title text-center">
            <h1>
                Search Details
            </h1>
            

            <ul class="skill-breadcrumbs d-flex justify-content-center">
                <li><a href='/'>Home</a> <i class="bi bi-arrow-right"></i></li>
                <li>Search Results</li>
            </ul>
        </div>
    </div>
<div class = "container service-section-margin">
      @if($text == 1)
      <div class = "container service-section-margin">
      <div class = "row">
        <div class ="col-lg-8">
            @php   
              if($job->image && (File::exists(public_path($job->image)))){
                $thumbnail = asset($job->image);
              }else{
                $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
              } 
            @endphp
            <img src="{{$thumbnail}}" width = "100%">
            <div class ="job-description mt-5">
            <h2>Job Description</h2>
            <p>{{$job->note}}
            </p>
            </div>
            
            <div class ="job-description">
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
            <!-- <div class = "d-flex">
             <h3>Share this post</h3>
              <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i>Facebook</a>
              <a href="https://www.instagram.com/" target="_blank"><i class="bi bi-instagram"></i>Instagram</a>
              <a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i>Linkedin</a>
            </div> -->
        </div>
        <div class = "col-lg-4 ps-5">
          <div class = "detail-job-result">
            <div class = "d-flex">
              <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
              
            <h4>{{$job->agency->agency_name? $job->agency->agency_name : "NA"}}</h4>
            <span><input class="rating trader-rating trader_star-rating"  max="5"  step="0.05" style="--fill:orange;--value:{{$job->agency->over_all_rating??0}}" type="range" value="{{$job->agency->over_all_rating??0}}"></span> 
            </div>
            </div>
            <h5>{{$job->agency->about_agency}}</h5>
            <a class ="btn btn-primary">Apply Job</a>
            <a class ="btn btn-primary btn-white save-job">Save Job</a> 
            <hr>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Job Status</h4>
            <span>{{ $job->getStatusValue($job->status)}}</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Location</h4>
            <span>{{$job->location}}</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Payment</h4>
            <span>${{$job->minimum_price}} - ${{$job->maximum_price}}</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Start Date</h4>
            <span>{{date('d M Y',strtotime($job->start_date))}}</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>End date</h4>
            <span>{{date('d M Y',strtotime($job->end_date))}}</span>
            </div>
            </div>
           <!--  <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Experince</h4>
            <span>2 Years</span>
            </div>
            </div> -->
            <!-- <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Designation</h4>
            <span>Product Designer</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Qualification</h4>
            <span>Bachelor Degree, Master’s Degree</span>
            </div>
            </div> -->
              <!-- <hr> -->
            <!-- <div>
              <h2>Contact Info</h2>
              <div class = "d-flex">
              <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
              <h4>Location</h4>
              </div>
              <div class = "d-flex">
              <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
              <h4>Contact</h4>
              </div>
              <div class = "d-flex">
              <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
              <h4>Email</h4>
              </div>
              <div class = "d-flex">
              <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
              <h4>Time</h4>
            </div> -->
          </div>
          
      </div>
      </div>
      <div class ="marquee-container">
          <div class = "row search-rslt">
                  <h3>Recent jobs</h3>
                  @if($recent_jobs)
                  @foreach($recent_jobs as $_recent_job)
                    @php   
                    if($_recent_job->image && (File::exists(public_path($_recent_job->image)))){
                      $thumbnail = asset($_recent_job->image);
                    }else{
                      $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
                    } 
                    @endphp
                <a href="{{route('get.resultdetail', [$_recent_job->id,$text]) }}" class ="col-lg-3 scroll-card search-result">
          
                    <img src="{{$thumbnail}}" />
                  <div class = "job_tag">
                    <span>New</span>
                  </div>
                  <div class = "job_card">
                    <h3>{{$_recent_job->skill?$_recent_job->skill->name:"NA"}}</h3>
                  </div>
                </a>
              @endforeach
              
              @endif
              
          </div>
        </div>
      @elseif($text == 2)
      <div class = "container service-section-margin">
      <div class = "row">
        <div class ="col-lg-8">
              @php   
              if($trader->profile_picture  && (File::exists(public_path($trader->profile_picture )))){
                $thumbnail = asset($trader->profile_picture );
              }else{
                $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
              } 
            @endphp
            <img src="{{$thumbnail}}" width = "100%">
            <div class ="job-description mt-5">
            <h2>Info</h2>
            <p>ABN (Australian Business number) : {{$trader->abn_acn??"NA"}}
            </p>
            </div>
            <div class ="job-description">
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
            <!-- <div class = "d-flex">
             <h3>Share this post</h3>
              <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i>Facebook</a>
              <a href="https://www.instagram.com/" target="_blank"><i class="bi bi-instagram"></i>Instagram</a>
              <a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i>Linkedin</a>
            </div> -->
        </div>
        <div class = "col-lg-4 ps-5">
          <div class = "detail-job-result">
            <div class = "d-flex">
              <img src = "{{$thumbnail}}" width ="40">
            <div>
            <h4>{{$trader->first_name . " " . $trader->last_name}}</h4>
            <span><input class="rating trader-rating trader_star-rating"  max="5"  step="0.05" style="--fill:orange;--value:{{$trader->over_all_rating??0}}" type="range" value="{{$trader->over_all_rating??0}}"></span>
            </div>
            </div>
            <h5>{{$trader->address}}</h5>
            <!-- <a class ="btn btn-primary">Apply Job</a>
            <a class ="btn btn-primary btn-white save-job">Save Job</a>  -->
            <!-- <hr> -->
            <!-- <div class = "d-flex">
              <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div> -->
           <!--  <h4>Job Type</h4>
            <span>Full-time / Remote</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Location</h4>
            <span>Dallas, Texas Remote Friendly</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Salary</h4>
            <span>$35k - $45k</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Date posted</h4>
            <span>1 Hours ago</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Expiration date</h4>
            <span>August 07, 2025</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Experince</h4>
            <span>2 Years</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Designation</h4>
            <span>Product Designer</span>
            </div>
            </div>
            <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <div>
            <h4>Qualification</h4>
            <span>Bachelor Degree, Master’s Degree</span>
            </div>
            </div> -->
              <!-- <hr> -->
            <!-- <div>
              <h2>Contact Info</h2>
              <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <h4>Location</h4>
            </div> -->
            <!-- <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <h4>Contact</h4>
            </div> -->
            <!-- <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <h4>Email</h4>
            </div> -->
            <!-- <div class = "d-flex">
            <img src = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg" width ="40">
            <h4>Time</h4>
            </div> -->
          </div>
          
      </div>
      </div>
      <div class ="marquee-container">
          <div class = "row search-rslt">
                  <h3>Similar Traders</h3>
                  @if($recent_jobs)
                  @foreach($recent_jobs as $_recent_job)
                    @php   
                    if($_recent_job->profile_picture && (File::exists(public_path($_recent_job->profile_picture)))){
                      $thumbnail = asset($_recent_job->profile_picture);
                    }else{
                      $thumbnail = "https://cdn.prod.website-files.com/6390e14cc734a931f8327343/679c74b3164f379f7f08c8f3_679c74441827c33928d93627_Inner-image.jpeg";
                    } 
                    @endphp
                <a href="{{route('get.resultdetail', [$_recent_job->id,$text]) }}" class ="col-lg-3 scroll-card search-result">
          
                    <img src="{{$thumbnail}}" />
                  <div class = "job_tag">
                    <span>New</span>
                  </div>
                  <div class = "job_card">
                    <h3>{{$_recent_job->first_name ." ". $_recent_job->last_name}}</h3>
                  </div>
                  </a>
              @endforeach
              
              @endif
              
          </div>
        </div>
      @endif
        
    <div class="container-fluid">
        <div class="mid-content skill-about-content">
            <div class="row about-cont">
                <div class="col-lg-6 col-sm-12 col-md-12">
                    <div class="contact-left-content about-mobile-background">
                     <div class="about-left-banner pe-0">
                        <img class="img-fluid desktop-image" src="../images/about-mobile-background.png" />
                        <img class="overlap-image img-fluid" src="../images/about-mobile-1.png" />
                     </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <h4>Welcome to Tradehook</h4>

                    <div class="about-detail">
                        <h5>Your gateway to quality tradespeople services and job opportunities!</h5>
                        <p>At Tradehook, we believe in the power of skilled tradespeople and the difference they make in our daily lives. From crafting beautiful homes to fixing essential utilities, tradies are the backbone of our communities. We are dedicated to connecting these talented professionals with the opportunities they deserve and providing clients with access to the best tradesmen for their needs</p>

                        <br>
                         <h5>Our Mission</h5>
                        <p>Our mission is simple yet profound: to create a seamless, reliable, and efficient platform where tradies can find meaningful work and companies can hire the best talent for their projects. We aim to bridge the gap between demand and supply in the trades industry, fostering a community of trust, excellence, and mutual benefit.</p>

                            <br>
                         <h5>Our Story</h5>
                        <p>Tradehook was born out of a passion for supporting skilled workers and recognizing their invaluable contributions. Our founder saw a need for a centralised platform that could not only help tradies showcase their skills but also streamline the job-finding process.</p>

                    </div>

                </div>
            </div>

          
                <div class="clients-ads">
                <div class="col-md-12 text-center">
                    <div class="sub-heading-logo">
                    Building trust around Australia…
                    </div>  
                </div>
                <div class="client-logo-section mb-md-5 mb-4">
                <div class="row">
                <div class=""> Collaborations coming soon..</div>
                </div>
            </div>
            </div>
        </div>
    </div>
   

  
    <section class="about-blue-footer about_skilled_trades mt-3">
        <div class="container">
        <div class="row about-blue-footer-right">
                <div class="col-xl-5 col-lg-4  col-md-0">
                  <div class="abt-img-box">
                  <img class="abt-mob-img" src="../images/psd-images/mobile1.png"/>
                  <img class="abt-arrow-img" src="../images/psd-images/roll-arrow.png"/>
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
