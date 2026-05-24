@extends('layouts.app')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap"
        rel="stylesheet">

    <style>
        /* Essential visibility fix */
        .booking-wrapper {
            padding: 100px 0;
            background: #ffffff;
            min-height: 100vh;
            display: block !important;
        }

        .theme-label {
            font-size: 0.75rem;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: #C5A059;
            font-weight: 700;
            display: block;
            margin-bottom: 10px;
        }

        .main-heading {
            font-family: 'Syne', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            color: #121212;
            margin-bottom: 40px;
        }

        .serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: #C5A059;
        }

        /* Clean Input Styling (Matching your Contact Page) */
        .form-group-custom {
            margin-bottom: 25px;
        }

        .artisan-input {
            border: none;
            border-bottom: 2px solid #f0f0f0;
            border-radius: 0;
            padding: 15px 5px;
            font-size: 1.1rem;
            width: 100%;
            transition: 0.3s;
        }

        .artisan-input:focus {
            outline: none;
            border-color: #C5A059;
            box-shadow: none;
        }

        .btn-reserve-main {
            background: #121212;
            color: #fff;
            border: none;
            padding: 20px 80px;
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 40px;
            transition: 0.4s;
            cursor: pointer;
        }

        .btn-reserve-main:hover {
            background: #C5A059;
            transform: translateY(-3px);
        }
    </style>

    <div class="booking-wrapper">
        <div class="container">
            <div class="text-center">
                <span class="theme-label">Reservations</span>
                <h1 class="main-heading">Book Your <span class="serif-italic">Stay</span></h1>
            </div>

            @if (session('success'))
                <div class="alert alert-success text-center mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <form action="{{ route('booktable.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 form-group-custom">
                                <input type="text" name="name" class="artisan-input" placeholder="Full Name" required>
                            </div>

                            <div class="col-md-6 form-group-custom">
                                <input type="email" name="email" class="artisan-input" placeholder="Email Address"
                                    required>
                            </div>

                            <div class="col-md-4 form-group-custom">
                                <input type="text" name="phone" class="artisan-input" placeholder="Phone Number"
                                    required>
                            </div>

                            <div class="col-md-4 form-group-custom">
                                <input type="date" name="date" class="artisan-input" required>
                            </div>

                            <div class="col-md-4 form-group-custom">
                                <input type="time" name="time" class="artisan-input" required>
                            </div>

                            <div class="col-md-12 form-group-custom">
                                <input type="number" name="people" class="artisan-input"
                                    placeholder="Number of People (e.g. 5)" required>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn-reserve-main">Reserve Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
