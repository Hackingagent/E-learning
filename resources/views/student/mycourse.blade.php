@extends('student.includes.layout')

@section('content')

    <!--? slider Area Start-->
    <section class="slider-area slider-area2">
        <div class="slider-active">
            <!-- Single Slider -->
            <div class="single-slider slider-height2">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8 col-lg-11 col-md-12">
                            <div class="hero__caption hero__caption2">
                                <h1 data-animation="bounceIn" data-delay="0.2s">My courses</h1>
                                <!-- breadcrumb Start-->
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('student.home') }}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">my courses</a></li>
                                    </ol>
                                </nav>
                                <!-- breadcrumb End -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Courses area start -->
    <div class="courses-area section-padding40 fix">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8">
                    @if(session()->has('success'))
                        <div class="alert alert-success">
                            <p>{{session()->get('success') }}</p>
                        </div>

                    @endif
                    <div class="section-tittle text-center mb-55">
                        <h2>My Courses Enrolled For</h2>

                    </div>
                </div>
            </div>
            <div class="row">

                @foreach ($courses as $course )
                    <div class="col-lg-4">
                        <div class="properties properties2 mb-30">
                            <div class="properties__card">
                                <div class="properties__img overlay1">
                                    <a href="#"><img src="{{ asset('storage/'.$course->file) }}" alt=""></a>
                                </div>
                                <div class="properties__caption">
                                    <p>User Experience</p>
                                    <h3><a href="#">{{$course->title}}</a></h3>
                                    <p>
                                        {{ $course->description }}
                                    </p>
                                    <div class="properties__footer d-flex justify-content-between align-items-center">
                                        <div class="restaurant-name">
                                            <div class="rating">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half"></i>
                                            </div>
                                            <p><span>(4.5)</span> based on 120</p>
                                        </div>
                                        {{-- <div class="price">
                                            <span>$135</span>
                                        </div> --}}
                                    </div>
                                    <a class="btn btn-primary" href="{{ route('student.course.details', $course->id) }}" >Follow Up</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8">
                    <div class="section-tittle text-center mt-40">
                        <a href="#" class="border-btn">Load More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses area End -->





@endsection