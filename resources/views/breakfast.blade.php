@extends('layouts.app')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="menu-light-wrapper">
        <section class="menu-hero-refined">
            <div class="hero-bg-overlay"></div>
            <div class="container text-center position-relative" style="z-index: 2;">
                <span class="luxury-label" data-aos="fade-down">Midday Excellence</span>
                <h1 class="hero-main-title syne-font" data-aos="zoom-out" data-aos-delay="200">
                    The Breakfast <br><span class="serif-italic-gold">Experience</span>
                </h1>
                <p class="hero-sub-para mx-auto" data-aos="fade-up" data-aos-delay="400">
                    Fuel your morning with a symphony of flavors designed to inspire and satisfy.
                </p>
                <div class="scroll-wrapper mt-5">
                    <div class="mouse-scroll"></div>
                </div>
            </div>
        </section>

        <div class="container py-5">
            @if (session('success'))
                <div class="custom-alert-toast animate__animated animate__fadeInRight">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            <div class="row g-5">
                @foreach ($breakfasts as $index => $item)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="artisan-menu-card">
                            <div class="card-img-frame">
                                <img src="{{ asset('uploads/menus/' . $item->image) }}" alt="{{ $item->name }}"
                                    class="menu-img">
                                <div class="img-curtain"></div>
                                <div class="floating-price">
                                    <span class="currency">$</span>{{ number_format($item->price, 2) }}
                                </div>
                                <a href="{{ route('menu.details', $item->id) }}" class="btn-minimal-view">
                                    Explore Dish
                                </a>
                            </div>

                            <div class="card-body-content">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="dish-name syne-font">{{ $item->name }}</h5>
                                    <div class="star-rating-minimal">
                                        <i class="bi bi-star-fill gold-icon"></i>
                                        <span class="rating-val">4.8</span>
                                    </div>
                                </div>

                                <p class="dish-description">
                                    {{ Str::limit($item->description, 90) }}
                                </p>

                                <div class="card-action-footer">
                                    <form action="{{ route('add.to.cart') }}" method="POST" class="w-100">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                        <button type="submit" class="btn-artisan-cart">
                                            <span class="btn-text">Reserve Dish</span>
                                            <span class="btn-icon"><i class="bi bi-plus-lg"></i></span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        /* === SAME CSS AS BREAKFAST PAGE === */
        :root {
            --bg-bone: #FBFBF9;
            --porcelain: #FFFFFF;
            --charcoal: #1A1A1A;
            --accent-gold: #C5A059;
            --muted-stone: #757575;
            --border-light: rgba(0, 0, 0, 0.06);
        }

        body {
            background-color: var(--bg-bone);
            font-family: 'Inter', sans-serif;
            color: var(--charcoal);
        }

        .syne-font {
            font-family: 'Syne', sans-serif;
        }

        .serif-italic-gold {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 500;
            color: var(--accent-gold);
        }

        /* --- HERO --- */
        .menu-hero-refined {
            height: 65vh;
            display: flex;
            align-items: center;
            position: relative;
            background: url('https://images.unsplash.com/photo-1547573854-74d2a71d0826?q=80&w=2070&auto=format&fit=crop') center/cover;
            margin-bottom: 60px;
        }

        .hero-bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(251, 251, 249, 0.8), var(--bg-bone));
        }

        .luxury-label {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 5px;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
        }

        .hero-main-title {
            font-size: 4.5rem;
            line-height: 0.9;
            font-weight: 800;
            color: var(--charcoal);
        }

        .hero-sub-para {
            max-width: 600px;
            color: var(--muted-stone);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-top: 25px;
        }

        .scroll-wrapper .mouse-scroll {
            width: 25px;
            height: 42px;
            border: 2px solid var(--muted-stone);
            border-radius: 20px;
            margin: auto;
            position: relative;
        }

        .scroll-wrapper .mouse-scroll:after {
            content: "";
            width: 3px;
            height: 8px;
            background: var(--accent-gold);
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
            animation: scrollLine 2s infinite;
        }

        @keyframes scrollLine {
            0% {
                opacity: 1;
                top: 8px;
            }

            100% {
                opacity: 0;
                top: 25px;
            }
        }

        /* --- ARTISAN CARD UI --- */
        .artisan-menu-card {
            background: var(--porcelain);
            border-radius: 24px;
            padding: 12px;
            border: 1px solid var(--border-light);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .artisan-menu-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.08);
            border-color: var(--accent-gold);
        }

        .card-img-frame {
            position: relative;
            height: 280px;
            border-radius: 18px;
            overflow: hidden;
        }

        .menu-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .artisan-menu-card:hover .menu-img {
            transform: scale(1.08);
        }

        .floating-price {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--porcelain);
            color: var(--charcoal);
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            z-index: 3;
        }

        .currency {
            color: var(--accent-gold);
            margin-right: 2px;
        }

        .btn-minimal-view {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: var(--charcoal);
            color: #fff;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            opacity: 0;
            transition: 0.4s;
            z-index: 3;
        }

        .artisan-menu-card:hover .btn-minimal-view {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* --- CARD BODY --- */
        .card-body-content {
            padding: 25px 15px 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .dish-name {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .dish-description {
            color: var(--muted-stone);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .star-rating-minimal {
            background: #FFF9F0;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .gold-icon {
            color: var(--accent-gold);
        }

        /* --- BUTTON UI --- */
        .btn-artisan-cart {
            width: 100%;
            background: transparent;
            border: 1px solid var(--charcoal);
            color: var(--charcoal);
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }

        .btn-artisan-cart:hover {
            background: var(--charcoal);
            color: #fff;
        }

        .btn-icon {
            background: var(--accent-gold);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 0.7rem;
        }

        /* --- TOAST --- */
        .custom-alert-toast {
            position: fixed;
            top: 100px;
            right: 30px;
            z-index: 1000;
            background: var(--charcoal);
            color: #fff;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border-left: 5px solid var(--accent-gold);
        }

        @media (max-width: 768px) {
            .hero-main-title {
                font-size: 3rem;
            }

            .menu-hero-refined {
                height: 50vh;
            }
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
