    @extends('layouts.app')

    @section('title', 'Home')

    @section('content')

        <button>
            <a href="{{ route('recipe.search') }}" class="floating-recipe-badge" title="Search Recipes">
                <div class="badge-content">
                    <i class="bi bi-search-heart"></i>
                    <span class="badge-text">Search<br>Recipe</span>
                </div>
            </a>
        </button>

        <style>
            .floating-recipe-badge {
                position: fixed;
                bottom: 30px;
                right: 30px;
                z-index: 9999;
                background: linear-gradient(135deg, #b40000 0%, #ff6b6b 100%);
                color: white;
                border-radius: 50%;
                width: 80px;
                height: 80px;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                box-shadow: 0 8px 25px rgba(180, 0, 0, 0.4);
                transition: all 0.3s ease;
                animation: float-badge 3s ease-in-out infinite;
            }

            .floating-recipe-badge:hover {
                transform: translateY(-5px) scale(1.1);
                box-shadow: 0 15px 35px rgb(200, 200, 200);
                color: rgb(97, 0, 0)
            }

            .badge-content {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                line-height: 1.2;
            }

            .badge-content i {
                font-size: 24px;
                margin-bottom: 2px;
            }

            .badge-text {
                font-size: 10px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            @keyframes float-badge {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-10px);
                }
            }

            /* Pulse ring animation */
            .floating-recipe-badge::before {
                content: '';
                position: absolute;
                width: 100%;
                height: 100%;
                border-radius: 50%;
                background: rgba(180, 0, 0, 0.3);
                animation: pulse-ring 2s ease-out infinite;
                z-index: -1;
            }

            @keyframes pulse-ring {
                0% {
                    transform: scale(1);
                    opacity: 1;
                }

                100% {
                    transform: scale(1.6);
                    opacity: 0;
                }
            }

            @media (max-width: 768px) {
                .floating-recipe-badge {
                    width: 65px;
                    height: 65px;
                    bottom: 20px;
                    right: 20px;
                }

                .badge-content i {
                    font-size: 20px;
                }

                .badge-text {
                    font-size: 9px;
                }
            }
        </style>




        <main class="main">

            @if (session('success'))
                <div class="alert alert-success fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <!-- Hero Section -->
            <section id="hero" class="hero section light-background">

                <div class="container">
                    <div class="row gy-4 justify-content-center justify-content-lg-between">
                        <div class="col-lg-5 order-2 order-lg-1 d-flex flex-column justify-content-center ">
                            <h1 data-aos="fade-up" style="font-size: 62px">Enjoy Your Healthy<br>Delicious Food With Bite &
                                Brunch
                            </h1>

                            <div class="d-flex" data-aos="fade-up" data-aos-delay="200">
                                <a href="{{ route('booktable') }}" class="btn-get-started">Booka a Table</a>

                            </div>
                        </div>
                        <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
                            <img src="assets/img/hero-img.png" class="img-fluid animated" alt="">
                        </div>
                    </div>
                </div>

            </section><!-- /Hero Section -->

            <!-- About Section -->
            <section id="about" class="about section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>About Us<br></h2>
                    <p><span>Learn More</span> <span class="description-title">About Us</span></p>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row gy-4">
                        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                            <img src="assets/img/about.jpg" class="img-fluid mb-4" alt="">
                            <div class="book-a-table">
                                <a href="{{ route('booktable') }}" class="btn-get-started">Book a Table</a>
                            </div>
                        </div>
                        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="250">
                            <div class="content ps-0 ps-lg-5">

                                <p class="fst-italic">
                                    At <strong>Bite & Brunch</strong>, we serve food that feels like home — crafted with
                                    passion, quality, and a love for fresh flavors.
                                </p>

                                <ul>
                                    <li><i class="bi bi-check-circle-fill"></i>
                                        <span>Fresh, premium ingredients sourced daily for unbeatable taste.</span>
                                    </li>
                                    <li><i class="bi bi-check-circle-fill"></i>
                                        <span>Comforting recipes prepared with a modern twist and authentic flavor.</span>
                                    </li>
                                    <li><i class="bi bi-check-circle-fill"></i>
                                        <span>A warm, inviting dining experience that brings people together — one bite at a
                                            time.</span>
                                    </li>
                                </ul>

                                <p>
                                    Whether you're craving a wholesome brunch, a flavorful meal, or a quick snack that
                                    satisfies,
                                    Bite & Brunch promises freshness, quality, and memorable taste in every plate.
                                </p>

                                <div class="position-relative mt-4">
                                    <img src="assets/img/about-2.jpg" class="img-fluid" alt="">
                                    <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8"
                                        class="glightbox pulsating-play-btn"></a>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

            </section><!-- /About Section -->

            <!-- Why Us Section -->
            <section id="why-us" class="why-us section light-background">

                <div class="container">

                    <div class="row gy-4">

                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="why-box">
                                <h3>Why Choose Bite & Brunch</h3>
                                <p>
                                    At Bite & Brunch, we believe great food should be simple, fresh, and unforgettable.
                                    From handpicked ingredients to chef-crafted flavors, we bring you meals that feel
                                    comforting,
                                    satisfying, and full of taste — every single time.
                                </p>
                                <div class="text-center">
                                    <a href="#" class="more-btn"><span>Learn More</span> <i
                                            class="bi bi-chevron-right"></i></a>
                                </div>
                            </div>
                        </div><!-- End Why Box -->

                        <div class="col-lg-8 d-flex align-items-stretch">
                            <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

                                <div class="col-xl-4">
                                    <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                        <i class="bi bi-clipboard-data"></i>
                                        <h4>Fresh & Quality Ingredients</h4>
                                        <p>Every dish starts with premium, carefully selected ingredients to ensure rich
                                            flavor
                                            and consistency.</p>
                                    </div>
                                </div><!-- End Icon Box -->

                                <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
                                    <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                        <i class="bi bi-gem"></i>
                                        <h4>Chef-Crafted Flavors</h4>
                                        <p>Our chefs blend creativity with expertise, delivering meals that are both
                                            delicious
                                            and memorable.</p>
                                    </div>
                                </div><!-- End Icon Box -->

                                <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
                                    <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                        <i class="bi bi-inboxes"></i>
                                        <h4>Comfort You Can Taste</h4>
                                        <p>Whether it’s brunch or a quick bite, we serve food that warms your heart and
                                            satisfies your cravings.</p>
                                    </div>
                                </div><!-- End Icon Box -->

                            </div>
                        </div>

                    </div>

                </div>

            </section><!-- /Why Us Section -->

            <!-- Stats Section -->
            <section id="stats" class="stats section dark-background">
                <img src="assets/img/stats-bg.jpg" alt="" data-aos="fade-in">

                <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
                    <div class="row gy-4">

                        <!-- Clients -->
                        <div class="col-lg-4 col-md-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1"
                                    class="purecounter"></span>
                                <p>Clients</p>
                            </div>
                        </div>

                        <!-- Mega Events -->
                        <div class="col-lg-4 col-md-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="51" data-purecounter-duration="1"
                                    class="purecounter"></span>
                                <p>Mega Events</p>
                            </div>
                        </div>

                        <!-- Workers -->
                        <div class="col-lg-4 col-md-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="32" data-purecounter-duration="1"
                                    class="purecounter"></span>
                                <p>Workers</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>



            <!-- Testimonials Section -->
            <section id="testimonials" class="testimonials section light-background">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>TESTIMONIALS</h2>
                    <p>What Are They <span class="description-title">Saying About Us</span></p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="swiper init-swiper">
                        <script type="application/json" class="swiper-config">
                {
                "loop": true,
                "speed": 600,
                "autoplay": {
                    "delay": 5000
                },
                "slidesPerView": "auto",
                "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                }
                }
            </script>
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="row gy-4 justify-content-center">
                                        <div class="col-lg-6">
                                            <div class="testimonial-content">
                                                <p>
                                                    <i class="bi bi-quote quote-icon-left"></i>
                                                    <span>Bite and brunch is an amazing restaurant! and amazing
                                                        taste!</span>
                                                    <i class="bi bi-quote quote-icon-right"></i>
                                                </p>
                                                <h3>Saul Goodman</h3>
                                                <h4>Ceo &amp; Founder</h4>
                                                <div class="stars">
                                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 text-center">
                                            <img src="assets/img/testimonials/testimonials-1.jpg"
                                                class="img-fluid testimonial-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="row gy-4 justify-content-center">
                                        <div class="col-lg-6">
                                            <div class="testimonial-content">
                                                <p>
                                                    <i class="bi bi-quote quote-icon-left"></i>
                                                    <span>Export tempor illum tamen malis malis eram quae irure esse
                                                        labore quem
                                                        cillum quid cillum eram malis quorum velit fore eram velit sunt
                                                        aliqua
                                                        noster fugiat irure amet legam anim culpa.</span>
                                                    <i class="bi bi-quote quote-icon-right"></i>
                                                </p>
                                                <h3>Sara Wilsson</h3>
                                                <h4>Designer</h4>
                                                <div class="stars">
                                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 text-center">
                                            <img src="assets/img/testimonials/testimonials-2.jpg"
                                                class="img-fluid testimonial-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="row gy-4 justify-content-center">
                                        <div class="col-lg-6">
                                            <div class="testimonial-content">
                                                <p>
                                                    <i class="bi bi-quote quote-icon-left"></i>
                                                    <span>Enim nisi quem export duis labore cillum quae magna enim sint
                                                        quorum
                                                        nulla quem veniam duis minim tempor labore quem eram duis noster
                                                        aute
                                                        amet eram fore quis sint minim.</span>
                                                    <i class="bi bi-quote quote-icon-right"></i>
                                                </p>
                                                <h3>Jena Karlis</h3>
                                                <h4>Store Owner</h4>
                                                <div class="stars">
                                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 text-center">
                                            <img src="assets/img/testimonials/testimonials-3.jpg"
                                                class="img-fluid testimonial-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="row gy-4 justify-content-center">
                                        <div class="col-lg-6">
                                            <div class="testimonial-content">
                                                <p>
                                                    <i class="bi bi-quote quote-icon-left"></i>
                                                    <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa
                                                        multos
                                                        export minim fugiat minim velit minim dolor enim duis veniam
                                                        ipsum anim
                                                        magna sunt elit fore quem dolore labore illum veniam.</span>
                                                    <i class="bi bi-quote quote-icon-right"></i>
                                                </p>
                                                <h3>John Larson</h3>
                                                <h4>Entrepreneur</h4>
                                                <div class="stars">
                                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                        class="bi bi-star-fill"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 text-center">
                                            <img src="assets/img/testimonials/testimonials-4.jpg"
                                                class="img-fluid testimonial-img" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div><!-- End testimonial item -->

                        </div>
                        <div class="swiper-pagination"></div>
                    </div>

                </div>

            </section><!-- /Testimonials Section -->

            <!-- Events Section -->
            <section id="events" class="events section dark-background">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Events</h2>
                    <p><span>Explore</span> <span class="description-title">Our Events</span></p>
                </div><!-- End Section Title -->
                <div class="container mt-5">
                    <div class="row g-4">
                        <!-- Event Cards Loop (Example 3 Cards) -->
                        @php
                            $events = [
                                [
                                    'title' => 'Event 1',
                                    'desc' => 'Short description about Event 1.',
                                    'img' => 'assets/img/events-1.jpg',
                                    'link' => 'events1',
                                ],
                                [
                                    'title' => 'Event 2',
                                    'desc' => 'Short description about Event 2.',
                                    'img' => 'assets/img/events-2.jpg',
                                    'link' => 'events1',
                                ],
                                [
                                    'title' => 'Event 3',
                                    'desc' => 'Short description about Event 3.',
                                    'img' => 'assets/img/events-4.jpg',
                                    'link' => 'events1',
                                ],
                            ];
                        @endphp

                        @foreach ($events as $event)
                            <div class="col-md-4">
                                <div class="card event-card shadow-sm border-0 rounded overflow-hidden">
                                    <!-- Background Image -->
                                    <div class="card-img-top"
                                        style="height: 220px; background-size: cover; background-position: center; background-image: url('{{ $event['img'] }}'); transition: transform 0.5s ease;">
                                    </div>

                                    <!-- Card Body -->
                                    <div class="card-body text-center">
                                        <h5 class="card-title">{{ $event['title'] }}</h5>
                                        <p class="card-text">{{ $event['desc'] }}</p>
                                        <a href="{{ $event['link'] }}"
                                            style="color: #b40000;  border: 1px solid #b40000;border-radius: 10px"
                                            class="btn  btn-sm">Customize Event</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Custom Styles -->
                <style>
                    .event-card {
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        cursor: pointer;
                    }

                    .event-card:hover {
                        transform: translateY(-10px);
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
                    }

                    .event-card .card-img-top {
                        transition: transform 0.5s ease;
                    }

                    .event-card:hover .card-img-top {
                        transform: scale(1.1);
                    }

                    .event-card .btn {
                        transition: background-color 0.3s ease, transform 0.3s ease;
                    }

                    .event-card .btn:hover {

                        transform: translateY(-2px);
                    }
                </style>


                <!-- Chefs Section -->
                <section id="chefs" class="chefs section">

                    <!-- Section Title -->
                    <div class="container section-title" data-aos="fade-up">
                        <h2>chefs</h2>
                        <p><span>Our</span> <span class="description-title">Proffesional Chefs<br></span></p>
                    </div><!-- End Section Title -->

                    <div class="container">

                        <div class="row gy-4">

                            <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                                <div class="team-member">
                                    <div class="member-img">
                                        <img src="assets/img/chefs/chefs-1.jpg" class="img-fluid" alt="">
                                        <div class="social">
                                            <a href=""><i class="bi bi-twitter-x"></i></a>
                                            <a href=""><i class="bi bi-facebook"></i></a>
                                            <a href=""><i class="bi bi-instagram"></i></a>
                                            <a href=""><i class="bi bi-linkedin"></i></a>
                                        </div>
                                    </div>
                                    <div class="member-info">
                                        <h4>Walter White</h4>
                                        <span>Master Chef</span>
                                        <p>
                                            With over 15 years of culinary mastery, Walter specializes in crafting bold
                                            flavors
                                            and comforting dishes. His passion for creativity and perfection reflects in
                                            every
                                            plate.
                                        </p>
                                    </div>
                                </div>
                            </div><!-- End Chef Team Member -->

                            <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
                                <div class="team-member">
                                    <div class="member-img">
                                        <img src="assets/img/chefs/chefs-2.jpg" class="img-fluid" alt="">
                                        <div class="social">
                                            <a href=""><i class="bi bi-twitter-x"></i></a>
                                            <a href=""><i class="bi bi-facebook"></i></a>
                                            <a href=""><i class="bi bi-instagram"></i></a>
                                            <a href=""><i class="bi bi-linkedin"></i></a>
                                        </div>
                                    </div>
                                    <div class="member-info">
                                        <h4>Sarah Johnson</h4>
                                        <span>Pastry Expert</span>
                                        <p>
                                            Known for her delicate pastries and signature desserts, Sarah turns simple
                                            ingredients
                                            into sweet masterpieces. Every treat she creates is crafted with precision and
                                            love.
                                        </p>
                                    </div>
                                </div>
                            </div><!-- End Chef Team Member -->

                            <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
                                <div class="team-member">
                                    <div class="member-img">
                                        <img src="assets/img/chefs/chefs-3.jpg" class="img-fluid" alt="">
                                        <div class="social">
                                            <a href=""><i class="bi bi-twitter-x"></i></a>
                                            <a href=""><i class="bi bi-facebook"></i></a>
                                            <a href=""><i class="bi bi-instagram"></i></a>
                                            <a href=""><i class="bi bi-linkedin"></i></a>
                                        </div>
                                    </div>
                                    <div class="member-info">
                                        <h4>William Anderson</h4>
                                        <span>Head Cook</span>
                                        <p>
                                            William brings comfort and creativity to the kitchen with his skill in modern
                                            cooking
                                            techniques.
                                            His dishes blend flavor, freshness, and authenticity in every bite.
                                        </p>
                                    </div>
                                </div>
                            </div><!-- End Chef Team Member -->

                        </div>

                    </div>

                </section><!-- /Chefs Section -->

                <!-- Book A Table Section -->


                <!-- Gallery Section -->
                <section id="gallery" class="gallery section light-background">

                    <!-- Section Title -->
                    <div class="container section-title" data-aos="fade-up">
                        <h2>Gallery</h2>
                        <p><span>Check</span> <span class="description-title">Our Gallery</span></p>
                    </div><!-- End Section Title -->

                    <div class="container" data-aos="fade-up" data-aos-delay="100">

                        <div class="swiper init-swiper">
                            <script type="application/json" class="swiper-config">
                {
                "loop": true,
                "speed": 600,
                "autoplay": {
                    "delay": 5000
                },
                "slidesPerView": "auto",
                "centeredSlides": true,
                "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                },
                "breakpoints": {
                    "320": {
                    "slidesPerView": 1,
                    "spaceBetween": 0
                    },
                    "768": {
                    "slidesPerView": 3,
                    "spaceBetween": 20
                    },
                    "1200": {
                    "slidesPerView": 5,
                    "spaceBetween": 20
                    }
                }
                }
            </script>
                            <div class="swiper-wrapper align-items-center">
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-1.jpg"><img
                                            src="assets/img/gallery/gallery-1.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-2.jpg"><img
                                            src="assets/img/gallery/gallery-2.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-3.jpg"><img
                                            src="assets/img/gallery/gallery-3.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-4.jpg"><img
                                            src="assets/img/gallery/gallery-4.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-5.jpg"><img
                                            src="assets/img/gallery/gallery-5.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-6.jpg"><img
                                            src="assets/img/gallery/gallery-6.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-7.jpg"><img
                                            src="assets/img/gallery/gallery-7.jpg" class="img-fluid" alt=""></a>
                                </div>
                                <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                        href="assets/img/gallery/gallery-8.jpg"><img
                                            src="assets/img/gallery/gallery-8.jpg" class="img-fluid" alt=""></a>
                                </div>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>

                    </div>

                </section><!-- /Gallery Section -->

                <!-- Contact Section -->


        </main>

        <footer id="footer" class="footer dark-background">

            <div class="container">
                <div class="row gy-3">
                    <div class="col-lg-3 col-md-6 d-flex">
                        <i class="bi bi-geo-alt icon"></i>
                        <div class="address">
                            <h4>Address</h4>
                            <p>A108 Adam Street</p>
                            <p>New York, NY 535022</p>
                            <p></p>
                        </div>

                    </div>

                    <div class="col-lg-3 col-md-6 d-flex">
                        <i class="bi bi-telephone icon"></i>
                        <div>
                            <h4>Contact</h4>
                            <p>

                                <strong>Email:</strong> <span>info@example.com</span><br>
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex">
                        <i class="bi bi-clock icon"></i>
                        <div>
                            <h4>Opening Hours</h4>
                            <p>
                                <strong>Mon-Sat:</strong> <span>11AM - 23PM</span><br>
                                <strong>Sunday</strong>: <span>Closed</span>
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <h4>Follow Us</h4>
                        <div class="social-links d-flex">
                            <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="container copyright text-center mt-4">
                <p>© <span>Copyright</span> <strong class="px-1 sitename">Yummy</strong> <span>All Rights Reserved</span>
                </p>
                <div class="credits">
                    <!-- All the links in the footer should remain intact. -->
                    <!-- You can delete the links only if you've purchased the pro version. -->
                    <!-- Licensing information: https://bootstrapmade.com/license/ -->
                    <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                    Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a
                        href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div>

        </footer>

        <!-- Scroll Top -->
        <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
                class="bi bi-arrow-up-short"></i></a>

        <!-- Preloader -->
        <div id="preloader"></div>

        <!-- Vendor JS Files -->
        <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/vendor/php-email-form/validate.js"></script>
        <script src="assets/vendor/aos/aos.js"></script>
        <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
        <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
        <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

        <!-- Main JS File -->
        <script src="assets/js/main.js"></script>

    @endsection
