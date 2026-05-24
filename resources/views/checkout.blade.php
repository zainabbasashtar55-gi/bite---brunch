@extends('layouts.app')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Playfair+Display:ital,wght@0,600;1,600&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --accent-gold: #C5A059;
            --dark-obsidian: #121212;
            --soft-stone: #FBFBF9;
        }

        .checkout-section {
            background-color: var(--soft-stone);
            padding: 80px 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .luxury-label {
            font-size: 0.75rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent-gold);
            font-weight: 700;
            display: block;
            margin-bottom: 10px;
        }

        .syne-title {
            font-family: 'Syne', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--dark-obsidian);
            letter-spacing: -1px;
        }

        .serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: var(--accent-gold);
        }

        /* --- FORM STYLING --- */
        .checkout-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.02);
        }

        .form-group-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.25rem;
            margin: 30px 0 20px 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .artisan-input {
            border: none;
            border-bottom: 2px solid #f0f0f0;
            border-radius: 0;
            padding: 12px 5px;
            font-size: 1rem;
            transition: 0.3s;
            background: transparent;
            margin-bottom: 15px;
        }

        .artisan-input:focus {
            box-shadow: none;
            border-color: var(--accent-gold);
            background: transparent;
        }

        /* --- ORDER SUMMARY STYLING --- */
        .summary-box {
            background: var(--dark-obsidian);
            color: #fff;
            padding: 30px;
            border-radius: 4px;
            position: sticky;
            top: 100px;
        }

        .item-row {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px 0;
        }

        .item-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .item-meta {
            font-size: 0.8rem;
            color: #aaa;
        }

        .total-price {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            color: var(--accent-gold);
        }

        .btn-place-order {
            background: var(--accent-gold);
            color: #fff;
            border: none;
            padding: 18px;
            font-family: 'Syne', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            width: 100%;
            margin-top: 25px;
            transition: 0.4s;
            font-weight: 700;
        }

        .btn-place-order:hover {
            background: #fff;
            color: var(--dark-obsidian);
            transform: translateY(-3px);
        }
    </style>

    <div class="checkout-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="luxury-label">Final Step</span>
                <h1 class="syne-title">Complete Your <span class="serif-italic">Order</span></h1>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-0 border-0 mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="checkout-card">
                        <form id="checkout-form" action="{{ route('checkout.place') }}" method="POST">
                            @csrf

                            <h4 class="form-group-title">Delivery Details</h4>
                            <div class="row">
                                <div class="col-12">
                                    <label class="small text-muted text-uppercase fw-bold">Full Name</label>
                                    <input type="text" name="customer_name" class="form-control artisan-input"
                                        placeholder="e.g. Julianne Moore" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted text-uppercase fw-bold">Contact Number</label>
                                    <input type="text" name="contact_number" class="form-control artisan-input"
                                        placeholder="+1 (555) 000-0000" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted text-uppercase fw-bold">City</label>
                                    <input type="text" name="city" class="form-control artisan-input"
                                        placeholder="City" required>
                                </div>
                                <div class="col-12">
                                    <label class="small text-muted text-uppercase fw-bold">Address Line</label>
                                    <input type="text" name="address_line1" class="form-control artisan-input"
                                        placeholder="Street name and House number" required>
                                </div>
                            </div>

                            <h4 class="form-group-title mt-5">Payment Method</h4>
                            <div class="mb-3">
                                <select id="payment-method" name="payment_method" class="form-control artisan-input"
                                    required>
                                    <option value="cod">Cash on Delivery</option>
                                    <option value="card">Secure Card Payment (Stripe)</option>
                                </select>
                                <p class="text-muted small mt-2">
                                    <i class="bi bi-shield-lock me-1"></i> Card payments are processed securely.
                                </p>
                            </div>

                            <button id="place-order-btn" type="submit" class="btn btn-place-order d-lg-none">Place
                                Order</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="summary-box shadow-lg">
                        <h3 class="syne-title text-white mb-4" style="font-size: 1.8rem;">Order Summary</h3>

                        @if (session('cart') && count(session('cart')) > 0)
                            @php $total = 0; @endphp
                            @foreach (session('cart') as $item)
                                <div class="item-row d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="item-name">{{ $item['name'] }}</div>
                                        <div class="item-meta">Quantity: {{ $item['quantity'] }} ×
                                            ${{ number_format($item['price'], 2) }}</div>
                                    </div>
                                    <div class="fw-bold">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                </div>
                                @php $total += $item['price'] * $item['quantity']; @endphp
                            @endforeach

                            <div class="d-flex justify-content-between mt-4">
                                <span class="text-uppercase letter-spacing-2">Total Amount</span>
                                <span class="total-price">${{ number_format($total, 2) }}</span>
                            </div>

                            <button type="button" onclick="document.getElementById('checkout-form').submit();"
                                class="btn btn-place-order mt-4 d-none d-lg-block">
                                Confirm & Place Order
                            </button>
                        @else
                            <div class="text-center py-4">
                                <p class="mb-0 text-muted">Your artisan selection is empty.</p>
                                <a href="{{ url('/menu') }}"
                                    class="btn btn-link text-white text-decoration-none mt-2 small">Back to Menu</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const form = document.getElementById('checkout-form');
        const paymentSelect = document.getElementById('payment-method');

        form.addEventListener('submit', function(e) {
            if (paymentSelect.value === 'card') {
                return true; // Normal submission leads to your Stripe logic
            }
        });
    </script>
@endsection
