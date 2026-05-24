@extends('layouts.app')

@section('title', 'Our Master Chefs')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="light-chef-wrapper">

        <section class="chef-hero-system">
            <div class="chef-hero-left" data-aos="fade-right">
                <div class="hero-text-box">
                    <span class="luxury-label mb-3">Artisans of Taste</span>
                    <h1 class="hero-title syne-font">
                        Culinary <br><span class="serif-italic">Maestros</span>
                    </h1>
                    <p class="hero-subtitle">
                        Where every plate is a canvas and every flavor is a symphony.
                        Meet the architects behind the <span class="fw-bold">Bite & Brunch</span> legacy.
                    </p>

                    <div class="scroll-indicator mt-5">
                        <div class="mouse-icon"></div>
                        <span class="scroll-text">Discover Excellence</span>
                    </div>
                </div>
            </div>

            <div class="chef-hero-right" data-aos="zoom-out" data-aos-delay="200">
                <div class="main-image-frame">
                    <img src="{{ asset('assets/img/chefs-hero.png') }}" class="chef-portrait">
                    <div class="experience-badge">
                        <span class="exp-num">12+</span>
                        <span class="exp-text">Years of <br>Fine Dining</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="philosophy-section">
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-5" data-aos="fade-up">
                        <div class="portrait-stack">
                            <div class="main-frame">
                                <img src="{{ asset('assets/img/chefs-team.jpg') }}" class="team-img shadow-sm">
                            </div>
                            <div class="accent-frame"></div>
                            <div class="since-stamp">
                                <span class="stamp-top">Est.</span>
                                <span class="stamp-year">2012</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 offset-lg-1" data-aos="fade-left">
                        <div class="content-block">
                            <h6 class="category-tag">Our Philosophy</h6>
                            <h2 class="syne-font display-4 mb-4">The VIP <br><span class="outline-charcoal">Standard</span>
                            </h2>
                            <p class="philosophy-text mb-5">
                                At <strong>Bite & Brunch</strong>, we don't just hire cooks; we commission artists.
                                Each dish is a meticulously planned operation, designed to trigger nostalgia and wonder
                                simultaneously through scientific precision and soulful execution.
                            </p>

                            <div class="perk-list">
                                <div class="perk-item">
                                    <div class="perk-num">01</div>
                                    <div class="perk-body">
                                        <h6>Global Sourcing</h6>
                                        <p>Rare ingredients sourced from exclusive global producers.</p>
                                    </div>
                                </div>
                                <div class="perk-item">
                                    <div class="perk-num">02</div>
                                    <div class="perk-body">
                                        <h6>Precision Plating</h6>
                                        <p>Visual architecture meets the pinnacle of elite taste.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <style>
        /* =========================
           THE "BONE & GOLD" PALETTE
        ========================= */
        :root {
            --bg-bone: #FBFBF9;
            --porcelain: #FFFFFF;
            --accent-gold: #C5A059;
            --charcoal: #1A1A1A;
            --muted-grey: #757575;
            --border-soft: rgba(0, 0, 0, 0.05);
        }

        body {
            background-color: var(--bg-bone);
            font-family: 'Inter', sans-serif;
            color: var(--charcoal);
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

        /* Luxury Section Label */
        .luxury-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: var(--accent-gold);
            border-bottom: 2px solid var(--accent-gold);
            padding-bottom: 5px;
        }

        /* =========================
           HERO SYSTEM
        ========================= */
        .chef-hero-system {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            background: var(--bg-bone);
        }

        .chef-hero-left {
            display: flex;
            align-items: center;
            padding: 0 10%;
        }

        .hero-title {
            font-size: 5.5rem;
            line-height: 0.85;
            font-weight: 800;
            margin-top: 20px;
            letter-spacing: -2px;
        }

        .hero-subtitle {
            color: var(--muted-grey);
            font-size: 1.15rem;
            line-height: 1.8;
            margin-top: 35px;
            max-width: 480px;
        }

        /* Right Side Image Frame */
        .chef-hero-right {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F4F3F0;
            /* Slightly darker than bone for depth */
            position: relative;
        }

        .main-image-frame {
            width: 80%;
            height: 85%;
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.06);
        }

        .chef-portrait {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .experience-badge {
            position: absolute;
            bottom: 40px;
            right: 40px;
            background: var(--porcelain);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .exp-num {
            font-size: 3rem;
            font-weight: 800;
            display: block;
            color: var(--charcoal);
            font-family: 'Syne';
            line-height: 1;
        }

        .exp-text {
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--accent-gold);
            letter-spacing: 1px;
        }

        /* =========================
           PHILOSOPHY SECTION
        ========================= */
        .philosophy-section {
            padding: 140px 0;
            background: var(--porcelain);
        }

        .outline-charcoal {
            color: transparent;
            -webkit-text-stroke: 1px var(--charcoal);
            opacity: 0.3;
        }

        .category-tag {
            font-weight: 700;
            color: var(--accent-gold);
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        /* Portrait Stack */
        .portrait-stack {
            position: relative;
            padding: 20px;
        }

        .main-frame {
            position: relative;
            z-index: 2;
            border-radius: 40px;
            overflow: hidden;
        }

        .team-img {
            width: 100%;
            height: auto;
            display: block;
        }

        .accent-frame {
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100%;
            height: 100%;
            border: 2px solid var(--accent-gold);
            border-radius: 40px;
            z-index: 1;
        }

        .since-stamp {
            position: absolute;
            bottom: -20px;
            left: -20px;
            width: 110px;
            height: 110px;
            background: var(--charcoal);
            color: #FFF;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 3;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .stamp-year {
            font-family: 'Syne';
            font-size: 1.5rem;
            font-weight: 800;
        }

        /* Perks */
        .perk-item {
            display: flex;
            gap: 25px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border-soft);
        }

        .perk-num {
            font-family: 'Syne';
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent-gold);
        }

        .perk-body h6 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .perk-body p {
            color: var(--muted-grey);
            font-size: 0.95rem;
            margin: 0;
        }

        /* Scroll Icon */
        .mouse-icon {
            width: 22px;
            height: 35px;
            border: 2px solid #DDD;
            border-radius: 20px;
            display: inline-block;
            vertical-align: middle;
            position: relative;
            margin-right: 15px;
        }

        .mouse-icon::after {
            content: '';
            width: 4px;
            height: 4px;
            background: var(--accent-gold);
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 8px;
            border-radius: 50%;
            animation: scrollDown 2s infinite;
        }

        @keyframes scrollDown {
            0% {
                top: 8px;
                opacity: 1;
            }

            100% {
                top: 22px;
                opacity: 0;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .chef-hero-system {
                grid-template-columns: 1fr;
            }

            .chef-hero-right {
                height: 60vh;
                order: 1;
            }

            .chef-hero-left {
                order: 2;
                padding: 60px 20px;
                text-align: center;
            }

            .hero-title {
                font-size: 3.5rem;
            }

            .hero-subtitle {
                margin: 30px auto;
            }

            .experience-badge {
                bottom: 20px;
                right: 20px;
                padding: 15px;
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
