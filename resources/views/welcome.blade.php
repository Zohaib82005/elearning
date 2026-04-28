    @extends('layouts.layout')
 @section('styles')
 <style>
    .course-item {
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .course-media {
        position: relative;
        height: 220px;
        background: #eef2f7;
    }

    .course-media img,
    .course-media video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .course-title {
        min-height: 48px;
        margin-bottom: 0;
    }
 </style>
@stop
 @section('content')
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


     

    <!-- Carousel Start -->
    
    <!-- Carousel End -->
 
    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
                <h1 class="mb-5">Popular Courses</h1>
            </div>
            <div class="row g-4 justify-content-center">
			@foreach($course as $item)
					

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item bg-light d-flex flex-column">
                        <div class="course-media">
                            @if($item->thumbnail)
                           @php
    $ext = pathinfo($item->thumbnail, PATHINFO_EXTENSION);
    $videoType = match($ext) {
        'mp4' => 'video/mp4',
        'mov' => 'video/quicktime',
        'avi' => 'video/x-msvideo',
        default => 'video/mp4'
    };
@endphp

                            
                             @if(in_array($ext, ['jpg','jpeg','png']))
                    <img class="img-fluid" src="{{ asset('storage/' . $item->thumbnail) }}" alt="image">
                @elseif(in_array($ext, ['mp4','mov','avi']))
                    <video controls>
                        <source src="{{ asset('storage/' . $item->thumbnail) }}" type="{{ $videoType }}">
                        Your browser does not support the video tag.
                    </video>
                @elseif($ext == 'pdf')
                    <div class="h-100 d-flex align-items-center justify-content-center">
                        <a href="{{ asset('storage/' . $item->thumbnail) }}" target="_blank" class="btn btn-outline-primary btn-sm">View PDF</a>
                    </div>
                @endif
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center text-muted">No preview</div>
                        @endif
							
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-3">
                               @auth
									 <a href="{{ url('course/show') }}" class="flex-shrink-0 btn btn-sm btn-primary px-3">Join Now</a>
                             
									 
									 @endauth

								@guest
									 <a href="{{ route('login') }}" class="flex-shrink-0 btn btn-sm btn-primary px-3">LogIn</a> 
									 
									 @endguest
							  
							</div>
                        </div>
                        <div class="text-center p-4 pb-3 d-flex align-items-center justify-content-center flex-grow-1">
                            
                           
                            <h5 class="course-title"> {{ $item->title }}</h5>
                        </div>
                         
                    </div>
                </div>
				
				@endforeach
                  </div>
        </div>
    </div>
    <!-- Courses End -->


   
    <!-- Testimonial End -->
    @stop    

    

    