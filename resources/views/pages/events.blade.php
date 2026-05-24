@extends('layouts.app')

@section('title', 'Premium Events')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,500&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="light-theme-wrapper py-5 overflow-hidden">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="luxury-label mb-3">Exclusivity Awaits</span>
                <h1 class="display-3 fw-800 syne-font text-dark mb-3">Elevate Your <span
                        class="serif-italic">Experience</span></h1>
                <p class="text-muted mx-auto fs-5 max-w-600">We don't just host events; we curate legacies. Discover our
                    bespoke collection of premium gatherings.</p>
            </div>

            <div class="row g-5">
                @php
                    $events = [
                        [
                            'title' => 'Friday Live BBQ Night',
                            'desc' =>
                                'Fresh grill station with live music, unlimited starters, and signature smoky flavors every Friday.',
                            'img' => 'assets/img/events-1.jpg',
                            'tag' => 'Weekly',
                        ],
                        [
                            'title' => 'Sunday Family Brunch',
                            'desc' =>
                                'Kids eat free, buffet spread, and dessert bar. Perfect weekend plan for the whole family.',
                            'img' => 'assets/img/events-2.jpg',
                            'tag' => 'Popular',
                        ],
                        [
                            'title' => 'Desi Food Festival',
                            'desc' =>
                                'Limited-time special menu featuring authentic karahi, biryani, and handi specialties.',
                            'img' => 'assets/img/events-3.jpg',
                            'tag' => 'Limited',
                        ],
                        [
                            'title' => 'Birthday Celebration Deal',
                            'desc' =>
                                'Free custom cake, decorated table setup, and 20% off on group bookings of 10+ guests.',
                            'img' => 'assets/img/events-4.jpg',
                            'tag' => 'Book Now',
                        ],
                    ];
                @endphp

                @foreach ($events as $index => $event)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                        <div class="gallery-card">
                            <div class="card-img-wrapper">
                                <div class="zoom-effect">
                                    <img src="{{ asset($event['img']) }}" alt="{{ $event['title'] }}" class="main-img">
                                </div>
                                <div class="status-badge">{{ $event['tag'] }}</div>
                            </div>

                            <div class="card-details">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="syne-font h4 m-0 text-dark">{{ $event['title'] }}</h3>
                                    <div class="share-btn-minimal"><i class="bi bi-share"></i></div>
                                </div>

                                <p class="event-description">{{ $event['desc'] }}</p>

                                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                    <a href="{{ route('events.create') }}" class="btn-minimalist">
                                        <span>Customize Now</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <span class="price-hint">Request Quote</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        /* =========================
                                                   PREMIUM LIGHT PALETTE
                                                ========================= */
        :root {
            --bg-ivory: #F9F8F6;
            /* Soft stone/bone color */
            --accent-gold: #C5A059;
            --deep-charcoal: #1A1A1A;
            --soft-border: rgba(0, 0, 0, 0.06);
            --muted-text: #6C757D;
        }

        body {
            background-color: var(--bg-ivory);
            font-family: 'Inter', sans-serif;
            color: var(--deep-charcoal);
        }

        .syne-font {
            font-family: 'Syne', sans-serif;
        }

        .serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 500;
            color: var(--accent-gold);
        }

        .fw-800 {
            font-weight: 800;
            letter-spacing: -1px;
        }

        .max-w-600 {
            max-width: 600px;
        }

        /* Header Styling */
        .luxury-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--accent-gold);
            padding: 5px 0;
            border-bottom: 2px solid var(--accent-gold);
        }

        /* =========================
                                                   GALLERY CARD DESIGN
                                                ========================= */
        .gallery-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid var(--soft-border);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            overflow: hidden;
            height: 100%;
        }

        .gallery-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.08);
        }

        .card-img-wrapper {
            position: relative;
            height: 280px;
            margin: 12px;
            border-radius: 18px;
            overflow: hidden;
        }

        .zoom-effect {
            height: 100%;
            transition: transform 1.2s ease;
        }

        .main-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-card:hover .zoom-effect {
            transform: scale(1.1);
        }

        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--deep-charcoal);
            text-transform: uppercase;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Card Content */
        .card-details {
            padding: 15px 25px 25px 25px;
        }

        .event-description {
            color: var(--muted-text);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }


        .btn-minimalist {
            text-decoration: none;
            color: var(--deep-charcoal);
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-minimalist:hover {
            color: var(--accent-gold);
            gap: 12px;
        }

        .share-btn-minimal {
            color: var(--muted-text);
            cursor: pointer;
            transition: 0.3s;
        }

        .share-btn-minimal:hover {
            color: var(--deep-charcoal);
        }

        .price-hint {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--accent-gold);
            text-transform: uppercase;
            letter-spacing: 1px;
        }


        [data-aos] {
            pointer-events: none;
        }

        .aos-animate {
            pointer-events: auto;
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
