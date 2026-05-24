@extends('layouts.check')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --gold: #d4a373;
            --gold-light: #e9c46a;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-hover: rgba(255, 255, 255, 0.12);
        }

        .bb-page {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(15, 15, 15, 0.92), rgba(30, 20, 10, 0.85)),
                url('https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
            padding: 40px 20px;
        }

        .bb-card {
            background: var(--glass);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            box-shadow:
                0 40px 120px rgba(0, 0, 0, 0.9),
                0 0 0 1px rgba(255, 255, 255, 0.05) inset;
            overflow: hidden;
            animation: cardReveal 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .bb-card:hover {
            transform: translateY(-2px);
            box-shadow:
                0 50px 140px rgba(0, 0, 0, 0.95),
                0 0 0 1px rgba(255, 255, 255, 0.08) inset;
        }

        .bb-left {
            background:
                linear-gradient(180deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.85) 100%),
                url('https://images.unsplash.com/photo-1604908554168-3b0b7d3f69c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            position: relative;
            min-height: 500px;
        }

        .bb-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 40%, rgba(0, 0, 0, 0.7) 100%);
            pointer-events: none;
        }

        .bb-left-content {
            position: relative;
            z-index: 1;
        }

        .bb-left h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            color: #fff;
        }

        .bb-left .tagline {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        .bb-left .brand-icon {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .bb-right {
            padding: 55px 50px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .bb-title {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #fff;
        }

        .bb-subtitle {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 32px;
            font-weight: 400;
        }

        .bb-input-group {
            margin-bottom: 20px;
        }

        .bb-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }

        .bb-input {
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 14px 18px;
            color: #fff;
            font-size: 15px;
            width: 100%;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            outline: none;
        }

        .bb-input::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        .bb-input:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .bb-input:focus {
            background: rgba(255, 255, 255, 0.14);
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(212, 163, 115, 0.2), 0 0 20px rgba(212, 163, 115, 0.1);
        }

        .bb-input.is-invalid {
            border-color: #e74c3c;
            box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.15);
        }

        .bb-btn {
            background: linear-gradient(135deg, var(--gold) 0%, #c8956c 50%, var(--gold-light) 100%);
            background-size: 200% 200%;
            border: none;
            border-radius: 50px;
            padding: 15px 28px;
            font-weight: 600;
            font-size: 15px;
            letter-spacing: 1.5px;
            color: #1a1a1a;
            width: 100%;
            cursor: pointer;
            transition: all 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }

        .bb-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .bb-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 50px rgba(212, 163, 115, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            background-position: 100% 100%;
        }

        .bb-btn:hover::after {
            left: 100%;
        }

        .bb-btn:active {
            transform: translateY(-1px) scale(0.99);
        }

        .bb-footer {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.6);
        }

        .bb-footer a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: color 0.3s ease;
        }

        .bb-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .bb-footer a:hover {
            color: var(--gold-light);
        }

        .bb-footer a:hover::after {
            width: 100%;
        }

        .bb-alert {
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 14px;
            border: 1px solid;
            animation: slideDown 0.5s ease forwards;
        }

        .bb-alert-success {
            background: rgba(40, 167, 69, 0.15);
            border-color: rgba(40, 167, 69, 0.3);
            color: #75b798;
        }

        .bb-alert-danger {
            background: rgba(220, 53, 69, 0.15);
            border-color: rgba(220, 53, 69, 0.3);
            color: #ea868f;
        }

        .fade-step {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .fade-1 {
            animation-delay: 0.2s;
        }

        .fade-2 {
            animation-delay: 0.35s;
        }

        .fade-3 {
            animation-delay: 0.5s;
        }

        .fade-4 {
            animation-delay: 0.65s;
        }

        .fade-5 {
            animation-delay: 0.8s;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cardReveal {
            from {
                opacity: 0;
                transform: scale(0.97) translateY(20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Decorative elements */
        .gold-line {
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
            border-radius: 3px;
            margin-bottom: 20px;
        }

        @media (max-width: 991px) {
            .bb-left {
                min-height: 280px;
                padding: 40px 30px;
            }

            .bb-right {
                padding: 40px 30px;
            }
        }

        @media (max-width: 767px) {
            .bb-page {
                padding: 20px 15px;
                align-items: flex-start;
                padding-top: 40px;
            }

            .bb-left {
                display: none;
            }

            .bb-right {
                padding: 35px 25px;
            }

            .bb-title {
                font-size: 28px;
            }
        }
    </style>

    <div class="bb-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="row bb-card g-0">

                        <!-- Left Panel -->
                        <div class="col-lg-5 bb-left">
                            <div class="bb-left-content">
                                <div class="brand-icon">🍽️</div>
                                <h2>Bite & Brunch</h2>
                                <p class="tagline">Crafted flavors. Timeless taste. Join our culinary family.</p>
                            </div>
                        </div>

                        <!-- Right Panel -->
                        <div class="col-lg-7 bb-right">
                            <div class="gold-line fade-step fade-1"></div>
                            <h3 class="bb-title fade-step fade-1">Create Account</h3>
                            <p class="bb-subtitle fade-step fade-2">Join the Bite & Brunch experience</p>

                            @if (session('success'))
                                <div class="bb-alert bb-alert-success fade-step fade-2">
                                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="bb-alert bb-alert-danger fade-step fade-2">
                                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="bb-input-group fade-step fade-2">
                                    <label class="bb-label">Full Name</label>
                                    <input type="text" name="name" value="{{ old('name') }}"
                                        class="bb-input @error('name') is-invalid @enderror" placeholder="John Doe"
                                        required>
                                </div>

                                <div class="bb-input-group fade-step fade-3">
                                    <label class="bb-label">Email Address</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="bb-input @error('email') is-invalid @enderror" placeholder="your@email.com"
                                        required>
                                </div>

                                <div class="bb-input-group fade-step fade-4">
                                    <label class="bb-label">Password</label>
                                    <input type="password" name="password"
                                        class="bb-input @error('password') is-invalid @enderror"
                                        placeholder="Create a strong password" required>
                                </div>

                                <div class="bb-input-group fade-step fade-4">
                                    <label class="bb-label">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="bb-input"
                                        placeholder="Confirm your password" required>
                                </div>

                                <button type="submit" class="bb-btn fade-step fade-5">
                                    CREATE ACCOUNT
                                </button>
                            </form>

                            <p class="bb-footer fade-step fade-5">
                                Already have an account?
                                <a href="{{ route('login') }}">Sign In</a>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
