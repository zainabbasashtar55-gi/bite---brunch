@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="contact-page-wrapper">
        <section class="contact-hero">
            <div class="container text-center">
                <span class="luxury-label" data-aos="fade-down">Connect With Us</span>
                <h1 class="hero-main-title syne-font" data-aos="zoom-out" data-aos-delay="200">
                    Get in <span class="serif-italic-gold">Touch</span>
                </h1>
                <p class="hero-sub-para mx-auto" data-aos="fade-up" data-aos-delay="400">
                    Whether you're planning a private event or just want to say hello,
                    our team is here to provide an exceptional experience.
                </p>
            </div>
        </section>

        <div class="container pb-5">
            <div class="row g-0 artisan-contact-container" data-aos="fade-up">
                <div class="col-lg-5">
                    <div class="contact-info-panel">
                        <div class="info-content">
                            <h3 class="syne-font mb-4 text-white">Contact Info</h3>

                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                                <div>
                                    <h6>Location</h6>
                                    <p>123 Culinary Ave, Karachi, Pakistan</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-envelope-paper"></i></div>
                                <div>
                                    <h6>Email</h6>
                                    <p>concierge@artisan.com</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-telephone-outbound"></i></div>
                                <div>
                                    <h6>Phone</h6>
                                    <p>+92 300 0000000</p>
                                </div>
                            </div>

                            <div class="social-box mt-5">
                                <h6 class="text-uppercase mb-3"
                                    style="letter-spacing: 2px; font-size: 0.7rem; opacity: 0.7;">Follow Our Journey</h6>
                                <div class="d-flex gap-4">
                                    <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                                    <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-form-panel">
                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="artisan-input-group">
                                        <input type="text" name="name" required placeholder=" ">
                                        <label>Full Name</label>
                                        <div class="input-line"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="artisan-input-group">
                                        <input type="email" name="email" required placeholder=" ">
                                        <label>Email Address</label>
                                        <div class="input-line"></div>
                                    </div>
                                </div>
                                <div class="col-12 mb-4">
                                    <div class="artisan-input-group">
                                        <input type="text" name="subject" placeholder=" ">
                                        <label>Subject (Optional)</label>
                                        <div class="input-line"></div>
                                    </div>
                                </div>
                                <div class="col-12 mb-5">
                                    <div class="artisan-input-group">
                                        <textarea name="message" rows="4" required placeholder=" "></textarea>
                                        <label>How can we help you?</label>
                                        <div class="input-line"></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-artisan-submit">
                                        <span>Send Message</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="map-wrapper mt-5" data-aos="zoom-in">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d231433.2755250428!2d66.92053155184261!3d24.848419614534726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e0660293eb7%3A0xad6a50689b140685!2sKarachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1700000000000"
                    style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <a href="https://wa.me/923001234567" target="_blank" class="artisan-whatsapp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <div class="custom-toast" id="successModal">
        <div class="toast-content">
            <i class="bi bi-check-circle-fill text-success"></i>
            <div>
                <strong>Success!</strong>
                <p class="mb-0">Your message is on its way to our team.</p>
            </div>
            <button onclick="closeModal()" class="btn-close-toast">&times;</button>
        </div>
    </div>

    <style>
        :root {
            --bg-bone: #FBFBF9;
            --porcelain: #FFFFFF;
            --charcoal: #1A1A1A;
            --accent-gold: #C5A059;
            --muted-stone: #757575;
            --border-soft: rgba(0, 0, 0, 0.08);
        }

        .contact-page-wrapper {
            background-color: var(--bg-bone);
            min-height: 100vh;
            overflow-x: hidden;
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
        .contact-hero {
            padding: 80px 0 60px;
        }

        .luxury-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 5px;
            color: var(--accent-gold);
            margin-bottom: 20px;
            display: block;
        }

        .hero-main-title {
            font-size: 4.5rem;
            color: var(--charcoal);
            font-weight: 800;
        }

        .hero-sub-para {
            max-width: 550px;
            color: var(--muted-stone);
            font-size: 1.1rem;
            margin-top: 20px;
        }

        /* --- MAIN CONTAINER --- */
        .artisan-contact-container {
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.08);
            border-radius: 40px;
            overflow: hidden;
            background: var(--porcelain);
        }

        /* --- INFO PANEL (DARK) --- */
        .contact-info-panel {
            background: var(--charcoal);
            height: 100%;
            padding: 60px;
            color: #fff;
            display: flex;
            align-items: center;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 35px;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: var(--accent-gold);
            margin-right: 20px;
        }

        .info-item h6 {
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            color: var(--accent-gold);
        }

        .info-item p {
            margin: 0;
            opacity: 0.8;
            font-weight: 300;
        }

        .social-link {
            width: 45px;
            height: 45px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: 0.3s;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--accent-gold);
            border-color: var(--accent-gold);
            transform: translateY(-3px);
        }

        /* --- FORM PANEL (LIGHT) --- */
        .contact-form-panel {
            padding: 60px;
            background: var(--porcelain);
        }

        .artisan-input-group {
            position: relative;
            width: 100%;
        }

        .artisan-input-group input,
        .artisan-input-group textarea {
            width: 100%;
            border: none;
            background: transparent;
            padding: 15px 0;
            font-size: 1rem;
            color: var(--charcoal);
            outline: none;
            border-bottom: 1px solid var(--border-soft);
        }

        .artisan-input-group label {
            position: absolute;
            left: 0;
            top: 15px;
            color: var(--muted-stone);
            transition: 0.3s;
            pointer-events: none;
        }

        .input-line {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--accent-gold);
            transition: 0.4s;
        }

        .artisan-input-group input:focus~.input-line,
        .artisan-input-group textarea:focus~.input-line {
            width: 100%;
        }

        .artisan-input-group input:focus+label,
        .artisan-input-group input:not(:placeholder-shown)+label,
        .artisan-input-group textarea:focus+label,
        .artisan-input-group textarea:not(:placeholder-shown)+label {
            top: -10px;
            font-size: 0.75rem;
            color: var(--accent-gold);
            font-weight: 700;
        }

        .btn-artisan-submit {
            background: var(--charcoal);
            color: #fff;
            border: none;
            padding: 18px 40px;
            border-radius: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .btn-artisan-submit:hover {
            background: var(--accent-gold);
            transform: translateX(5px);
        }

        /* --- MAP --- */
        .map-wrapper {
            height: 400px;
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid var(--border-soft);
        }

        .map-wrapper iframe {
            width: 100%;
            height: 100%;
            grayscale: 100%;
            opacity: 0.7;
            transition: 0.5s;
        }

        .map-wrapper:hover iframe {
            grayscale: 0%;
            opacity: 1;
        }

        /* --- WHATSAPP --- */
        .artisan-whatsapp {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25D366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3);
            z-index: 1000;
            transition: 0.3s;
        }

        .artisan-whatsapp:hover {
            transform: scale(1.1) rotate(10deg);
            color: #fff;
        }

        /* --- TOAST --- */
        .custom-toast {
            position: fixed;
            top: 30px;
            right: -400px;
            z-index: 1001;
            transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .custom-toast.show {
            right: 30px;
        }

        .toast-content {
            background: #fff;
            padding: 20px 30px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #198754;
        }

        .btn-close-toast {
            border: none;
            background: transparent;
            font-size: 1.5rem;
            line-height: 1;
            color: #ccc;
        }

        @media (max-width: 991px) {
            .hero-main-title {
                font-size: 3rem;
            }

            .contact-info-panel,
            .contact-form-panel {
                padding: 40px;
            }
        }
    </style>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Toast Handling
        @if (session('success'))
            document.getElementById('successModal').classList.add('show');
            setTimeout(() => closeModal(), 5000);
        @endif

        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
        }
    </script>
@endsection
