@extends('admin.layouts.master')
@section('title')
 Post Detail
@endsection
@section('content')

<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                <h2 class="mobile-hide all_post"><img src="{{(asset('/images/icons/svg/view-post.svg'))}}"> Post Detail</h2>
                    
                </div>
                <div class="post-job">
                    <div class="row white-background">
                        <div class="col-md-12 col-lg-7 border-right">
                            <div class="row">
                                <div class="col-md-12 col-lg-5 border-right company-detail">
                                @php   
                                    if($model->author->profile_picture){
                                        $thumbnail = asset($model->author->profile_picture);
                                    }else{
                                        $thumbnail = asset('/images/icons/user.svg');
                                    }                       
                                @endphp
                                    <img class="m-auto" src="{{$thumbnail}}" />
                                    <h4>{{$model->author->first_name}}</h4>
                                    <p><i class="bi bi-geo-alt-fill me-1"></i>{{$model->author->address}}</p>
                                    
                                </div>
                                <div class="col-md-12 col-lg-7 company-detail-1">
                                    <h4> Detail</h4>

                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <b>Post Title</b>
                                        <p>{{ $model->title }}</p>
                                    </div>
                                    
                                </div>
                                @if($model->location)
                                <div class="row mt-3">
                                    
                                    <div class="col-md-12">
                                    <b>Post Address</b>
                                    <p>{{$model->location}}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-5 job-desc">
                            <h4> Post Description</h4>
                            <p>{{$model->content}}</p>
                        </div>
                    </div>
                    <div class="row white-background">

   <!-- Slides with indicators -->
    <div class="row" style="margin-top:10px; border-top:1px #f2f3f8 solid; padding-top:20px;">
    <div class="col-md-2"></div>
    <div class="col-md-8">
    <div class="row bg-white border border-neutral-200 rounded-lg lg:rounded-2xl p-4 mb-8 image_size">
        <div class="gallery">
            @foreach($model->gallery as $_gallery)
                <div class="col-md-3 gap-4 m-auto mt-2">
                    @php 
                        if($_gallery->type == 2){
                    @endphp
                    
                        <video class="aspect-square object-cover w-full cursor-pointer" width="200" height="360" controls>
                            <source src="{{asset($_gallery->path)}}"  type="video/mp4">
                        </video>
                        
                    @php 
                        }else{
                    @endphp
                        <a href="#" class="lightbox-trigger">
                            <img  src="{{asset($_gallery->path)}}"  data-fullsize="{{asset($_gallery->path)}}" alt="..."/>
                        </a> 
                                               
                        @php
                            }
                        @endphp
                </div>
            @endforeach
            
        </div>
    </div>
    </div>
    
     <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <div class="lightbox-content">
            <!-- Close Button -->
            <span class="close-btn" onclick="closeLightbox()">&times;</span>
            <!-- Lightbox Image -->
            <img id="lightboxImage" src="" alt="Lightbox Image">
            <!-- Navigation Buttons -->
            <button class="prev" onclick="moveImage(-1)">&#10094;</button>
            <button class="next" onclick="moveImage(1)">&#10095;</button>
        </div>
    </div>

               
     </div>
    </div>
@endsection
@section('script')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<style>
        /* Style for the gallery */
        .gallery {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .gallery a {
            display: block;
            width: 150px;
            height: 150px;
        }
        .gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
        }

        /* Lightbox Styles */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .lightbox-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
        }
        .lightbox img {
            width: 100%;
            height: auto;
            max-height: 600px;
        }

        /* Navigation Buttons */
        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 30px;
            color: white;
            background-color: rgba(0, 0, 0, 0.6);
            padding: 10px;
            border: none;
            cursor: pointer;
        }
        .prev {
            left: 10px;
        }
        .next {
            right: 10px;
        }

        /* Close Button */
        .close-btn {
            top: 10px;
            right: 10px;
            font-size: 30px;
            color: white;
            cursor: pointer;
        }
    </style>
      <script>
        // Initialize an empty array to store full-size images URLs
        const images = [];

        // Get all the gallery images and extract their data-fullsize URLs
        document.querySelectorAll('.gallery a').forEach((link, index) => {
            const fullSizeUrl = link.querySelector('img').getAttribute('data-fullsize');
            images.push(fullSizeUrl);
        });

        let currentIndex = 0;

        // Open the lightbox and display the selected image
        function openLightbox(index) {
            currentIndex = index;
            document.getElementById('lightbox').style.display = 'flex';
            document.getElementById('lightboxImage').src = images[currentIndex];
        }

        // Close the lightbox
        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }

        // Navigate to previous or next image
        function moveImage(direction) {
            currentIndex = (currentIndex + direction + images.length) % images.length;
            document.getElementById('lightboxImage').src = images[currentIndex];
        }

        // Attach event listeners to each image to open lightbox when clicked
        document.querySelectorAll('.lightbox-trigger').forEach((trigger, index) => {
            trigger.addEventListener('click', () => openLightbox(index));
        });
    </script>

@endsection