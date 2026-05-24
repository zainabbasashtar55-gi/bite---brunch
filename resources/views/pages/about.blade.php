@extends('layouts.app')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --accent-gold: #C5A059;
            --dark-bg: #121212;
            --glass: rgba(255, 255, 255, 0.9);
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* --- HERO --- */
        .about-hero {
            position: relative;
            width: 100%;
            height: 60vh;
            min-height: 400px;
            background-color: var(--dark-bg);
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url("{{ asset('assets/img/download.jpg') }}");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            z-index: 1;
        }

        .hero-title {
            font-family: 'Syne', sans-serif;
            color: #ffffff;
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hero-subtext {
            font-family: 'Playfair Display', serif;
            color: var(--accent-gold);
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            font-style: italic;
            line-height: 1.6;
            max-width: 700px;
            margin: 0 auto;
        }

        /* --- CONTENT WRAPPER --- */
        .content-wrapper {
            padding: 80px 0;
            background: #ffffff;
            position: relative;
            z-index: 2;
        }

        .label-gold {
            color: var(--accent-gold);
            letter-spacing: 4px;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            display: block;
            margin-bottom: 15px;
        }

        /* --- IMAGE --- */
        .story-img-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .story-img-container img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* --- TEAM --- */
        .team-card-new {
            margin-bottom: 30px;
        }

        .team-card-new img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--accent-gold);
            margin-bottom: 15px;
        }

        /* --- ANIMATIONS --- */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .fade-up.aos-animate {
            opacity: 1;
            transform: translateY(0);
        }

        .zoom-in {
            opacity: 0;
            transform: scale(0.85);
            transition: all 0.6s ease-out;
        }

        .zoom-in.aos-animate {
            opacity: 1;
            transform: scale(1);
        }

        .slide-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: all 0.6s ease-out;
        }

        .slide-left.aos-animate {
            opacity: 1;
            transform: translateX(0);
        }
    </style>

    <!-- HERO SECTION -->
    <section class="about-hero">
        <div class="container" data-aos="zoom-in">
            <span class="label-gold" style="color: #fff; opacity: 0.8;">Our DNA</span>
            <h1 class="hero-title">The Art of <span
                    style="font-family: 'Playfair Display'; font-style: italic; color: var(--accent-gold);">Brunch</span>
            </h1>
            <p class="hero-subtext" data-aos="fade-up" data-aos-delay="300">
                Bite & Brunch is more than a morning meal—it's a carefully curated experience where passion meets the plate.
                Our artisans transform simple ingredients into unforgettable moments.
            </p>
        </div>
    </section>

    <!-- STORY SECTION -->
    <section class="content-wrapper">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="story-img-container">
                        <img src="{{ asset('assets/img/about.jpg') }}" alt="Our Story Image">
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1" data-aos="fade-left">
                    <span class="label-gold">Our Story</span>
                    <h2 style="font-family: 'Syne'; font-size: 2.5rem;" class="mb-4">Where passion meets the plate.</h2>
                    <p class="text-muted">At <strong>Bite & Brunch</strong>, we don't hire cooks; we commission artists.
                        Every dish is designed to trigger nostalgia and wonder simultaneously.</p>
                    <p class="text-muted">Founded in 2024, our mission is to redefine the morning ritual through artisan
                        ingredients and world-class service.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TEAM SECTION -->
    <section class="content-wrapper" style="background: #F9F9F9;">
        <div class="container text-center">
            <span class="label-gold">The Artisans</span>
            <h2 style="font-family: 'Syne';" class="mb-5" data-aos="fade-up">Behind the Scenes</h2>

            <div class="row">
                <div class="col-md-4 team-card-new" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{ asset('assets/img/chefs/chefs-1.jpg') }}" alt="Chef 1">
                    <h5 class="fw-bold">Johnathan Ross</h5>
                    <p class="text-muted small uppercase">Executive Chef</p>
                </div>
                <div class="col-md-4 team-card-new" data-aos="fade-up" data-aos-delay="200">
                    <img src="{{ asset('assets/img/chefs/chefs-2.jpg') }}" alt="Chef 2">
                    <h5 class="fw-bold">Elena Vance</h5>
                    <p class="text-muted small uppercase">Operations Manager</p>
                </div>
                <div class="col-md-4 team-card-new" data-aos="fade-up" data-aos-delay="300">
                    <img src="{{ asset('assets/img/chefs/chefs-3.jpg') }}" alt="Chef 3">
                    <h5 class="fw-bold">Marcus Thorne</h5>
                    <p class="text-muted small uppercase">Sous Chef</p>
                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
@endsection
