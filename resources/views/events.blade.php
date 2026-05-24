@extends('layouts.app')

@section('title', 'Customize Premium Event')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="light-theme-wrapper py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">

                    <div class="text-center mb-5" data-aos="fade-down">
                        <span class="luxury-label mb-3">Bespoke Planning</span>
                        <h1 class="display-4 syne-font fw-800 text-dark">Craft Your <span
                                class="serif-italic">Masterpiece</span></h1>
                        <p class="text-muted fs-5">Refine every detail of your exclusive gathering.</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-custom-success mb-4 animate__animated animate__fadeIn">
                            <i class="bi bi-check2-all me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <div class="porcelain-card" data-aos="fade-up">
                        <form action="{{ route('events.store') }}" method="POST" id="eventForm">
                            @csrf

                            <input type="hidden" id="price_per_person" value="500">
                            <input type="hidden" name="total_amount" id="total_amount_input">

                            <div class="row g-4">
                                <div class="col-md-12">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Event Designation</label>
                                        <input type="text" name="name" class="luxury-input"
                                            placeholder="e.g. The Sapphire Anniversary" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Calendar Date</label>
                                        <input type="date" name="date" class="luxury-input" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Commencement Time</label>
                                        <input type="time" name="time" class="luxury-input" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Expected Attendees</label>
                                        <input type="number" name="people" id="people" class="luxury-input"
                                            placeholder="Min. 1" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Occasion Type</label>
                                        <select name="type" class="luxury-input">
                                            <option value="Birthday">Birthday Celebration</option>
                                            <option value="Anniversary">Private Anniversary</option>
                                            <option value="Corporate">Corporate Gala</option>
                                            <option value="Other">Custom Experience</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Culinary Direction</label>
                                        <input type="text" name="menu" class="luxury-input"
                                            placeholder="e.g. Continental, Seafood" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Primary Contact</label>
                                        <input type="text" name="contact_number" class="luxury-input"
                                            placeholder="+92 ..." required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="input-group-luxury">
                                        <label class="luxury-input-label">Aesthetic Vision & Special Requests</label>
                                        <textarea name="description" rows="3" class="luxury-input" placeholder="Share your dreams for this event..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="summary-checkout-bar mt-5">
                                <div class="total-box">
                                    <span class="summary-title">ESTIMATED INVESTMENT</span>
                                    <div class="total-amount-display syne-font">
                                        <span class="currency-label">PKR</span>
                                        <span id="total_amount_text">0</span>
                                    </div>
                                </div>
                                <button type="submit" class="luxury-submit-btn">
                                    <span>Finalize Reservation</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        :root {
            --bg-ivory: #F9F8F6;
            --porcelain: #FFFFFF;
            --accent-gold: #C5A059;
            --deep-charcoal: #1A1A1A;
            --muted-grey: #8E8E93;
            --soft-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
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
            font-weight: 600;
            color: var(--accent-gold);
        }

        .fw-800 {
            font-weight: 800;
        }

        /* Luxury Section Label */
        .luxury-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--accent-gold);
            padding-bottom: 5px;
            border-bottom: 2px solid var(--accent-gold);
        }

        /* Porcelain Card */
        .porcelain-card {
            background: var(--porcelain);
            border-radius: 30px;
            padding: 60px;
            border: 1px solid rgba(0, 0, 0, 0.04);
            box-shadow: var(--soft-shadow);
        }

        /* Input Styling */
        .input-group-luxury {
            margin-bottom: 10px;
        }

        .luxury-input-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--muted-grey);
            margin-bottom: 10px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .luxury-input {
            width: 100%;
            background: #FDFDFD;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            padding: 15px 20px;
            color: var(--deep-charcoal);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .luxury-input:focus {
            outline: none;
            border-color: var(--accent-gold);
            background: #FFF;
            box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.1);
        }

        /* Summary Bar */
        .summary-checkout-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 30px;
            background: #FDFCFB;
            border: 1px solid rgba(197, 160, 89, 0.15);
            border-radius: 20px;
        }

        .summary-title {
            font-size: 0.65rem;
            font-weight: 800;
            color: var(--muted-grey);
            display: block;
            letter-spacing: 2px;
        }

        .total-amount-display {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--deep-charcoal);
        }

        .currency-label {
            font-size: 1rem;
            color: var(--accent-gold);
            font-weight: 600;
            margin-right: 5px;
        }

        /* Luxury Submit Button */
        .luxury-submit-btn {
            background: var(--deep-charcoal);
            color: #FFF;
            border: none;
            padding: 18px 40px;
            border-radius: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.4s ease;
        }

        .luxury-submit-btn:hover {
            background: var(--accent-gold);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(197, 160, 89, 0.3);
        }

        .alert-custom-success {
            background: #F0F9F4;
            border: 1px solid #C6E7D5;
            color: #1E4631;
            border-radius: 12px;
            padding: 15px 20px;
            font-weight: 500;
        }

        /* Date/Time Picker Styling */
        ::-webkit-calendar-picker-indicator {
            opacity: 0.4;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .porcelain-card {
                padding: 30px;
            }

            .summary-checkout-bar {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .luxury-submit-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        function updateTotal() {
            let people = parseInt(document.getElementById("people").value) || 0;
            let price = parseInt(document.getElementById("price_per_person").value) || 0;
            let total = people * price;

            const totalText = document.getElementById("total_amount_text");
            const totalInput = document.getElementById("total_amount_input");

            totalText.innerText = total.toLocaleString();
            totalInput.value = total;
        }

        document.getElementById("people").addEventListener("input", updateTotal);
        window.addEventListener("load", updateTotal);
    </script>
@endsection
