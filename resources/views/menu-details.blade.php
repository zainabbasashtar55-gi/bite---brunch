@extends('layouts.app')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="menu-light-wrapper">

        <!-- HERO -->
        <section class="menu-hero-refined">
            <div class="hero-bg-overlay"></div>
            <div class="container text-center position-relative" style="z-index:2;">
                <span class="luxury-label" data-aos="fade-down">Signature Dish</span>
                <h1 class="hero-main-title syne-font" data-aos="zoom-out">
                    Culinary <br><span class="serif-italic-gold">Masterpiece</span>
                </h1>
                <p class="hero-sub-para mx-auto" data-aos="fade-up">
                    Experience the art of fine dining crafted with precision and passion.
                </p>
            </div>
        </section>

        <div class="container py-5">

            @if (session('success'))
                <div class="custom-alert-toast animate__animated animate__fadeInRight">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row justify-content-center">

                <div class="col-lg-8" data-aos="zoom-in">

                    <div class="artisan-details-card">

                        <div class="details-img-frame">
                            <img src="{{ asset('uploads/menus/' . $menu->image) }}" alt="{{ $menu->name }}">
                            <div class="floating-price">
                                <span class="currency">$</span>{{ number_format($menu->price, 2) }}
                            </div>
                        </div>

                        <div class="details-body text-center">

                            <h2 class="dish-name syne-font">{{ $menu->name }}</h2>

                            <div class="star-rating-minimal mx-auto mb-3">
                                <i class="bi bi-star-fill gold-icon"></i>
                                <span class="rating-val">4.9</span>
                            </div>

                            <p class="dish-description">
                                {{ $menu->description }}
                            </p>

                            <form action="{{ route('add.to.cart') }}" method="POST">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                <button type="submit" class="btn-artisan-cart mt-4">
                                    <span class="btn-text">Reserve Dish</span>
                                    <span class="btn-icon"><i class="bi bi-plus-lg"></i></span>
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <style>
        :root {
            --bg-bone: #FBFBF9;
            --porcelain: #fff;
            --charcoal: #1A1A1A;
            --accent-gold: #C5A059;
            --muted-stone: #757575;
            --border-light: rgba(0, 0, 0, 0.06);
        }

        body {
            background: var(--bg-bone);
            font-family: 'Inter', sans-serif;
        }

        .syne-font {
            font-family: 'Syne', sans-serif;
        }

        .serif-italic-gold {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: var(--accent-gold);
        }

        .menu-hero-refined {
            height: 60vh;
            display: flex;
            align-items: center;
            background: url('https://images.unsplash.com/photo-1547573854-74d2a71d0826?q=80&w=2070') center/cover;
            position: relative;
            margin-bottom: 60px;
        }

        .hero-bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(251, 251, 249, 0.85), var(--bg-bone));
        }

        .luxury-label {
            font-size: 0.8rem;
            letter-spacing: 5px;
            color: var(--accent-gold);
            font-weight: 700;
        }

        .hero-main-title {
            font-size: 4rem;
            font-weight: 800;
            color: var(--charcoal);
        }

        .hero-sub-para {
            max-width: 600px;
            color: var(--muted-stone);
            margin-top: 20px;
        }

        .artisan-details-card {
            background: var(--porcelain);
            border-radius: 24px;
            border: 1px solid var(--border-light);
            overflow: hidden;
            transition: 0.5s;
        }

        .artisan-details-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.08);
            border-color: var(--accent-gold);
        }

        .details-img-frame {
            position: relative;
            height: 420px;
            overflow: hidden;
        }

        .details-img-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 1s;
        }

        .artisan-details-card:hover img {
            transform: scale(1.08);
        }

        .floating-price {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #fff;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
        }

        .currency {
            color: var(--accent-gold);
        }

        .details-body {
            padding: 40px;
        }

        .dish-name {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .dish-description {
            color: var(--muted-stone);
            line-height: 1.8;
            font-size: 1rem;
        }

        .star-rating-minimal {
            background: #FFF9F0;
            padding: 5px 12px;
            border-radius: 50px;
            display: inline-block;
        }

        .gold-icon {
            color: var(--accent-gold);
        }

        .btn-artisan-cart {
            width: 100%;
            background: transparent;
            border: 1px solid var(--charcoal);
            padding: 15px;
            border-radius: 14px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
        }

        .btn-artisan-cart:hover {
            background: var(--charcoal);
            color: #fff;
        }

        .btn-icon {
            background: var(--accent-gold);
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .custom-alert-toast {
            position: fixed;
            top: 100px;
            right: 30px;
            background: var(--charcoal);
            color: #fff;
            padding: 15px 25px;
            border-radius: 12px;
            border-left: 5px solid var(--accent-gold);
        }
    </style>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
@endsection
