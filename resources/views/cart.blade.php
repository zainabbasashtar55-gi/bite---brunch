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

        .cart-section {
            background-color: var(--soft-stone);
            padding: 100px 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .luxury-label {
            font-size: 0.75rem;
            letter-spacing: 5px;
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
            margin-bottom: 40px;
        }

        .serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: var(--accent-gold);
        }

        /* --- CART ITEMS --- */
        .cart-card {
            background: #ffffff;
            border: none;
            border-radius: 4px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.04);
            padding: 30px;
        }

        .cart-item {
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 0;
            transition: 0.3s;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 20px;
        }

        .item-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            color: var(--dark-obsidian);
            margin-bottom: 5px;
        }

        .item-price-meta {
            font-size: 0.9rem;
            color: #888;
        }

        /* --- BUTTONS --- */
        .btn-remove {
            background: transparent;
            color: #e74c3c;
            border: 1px solid #e74c3c;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 5px 12px;
            border-radius: 0;
            transition: 0.3s;
        }

        .btn-remove:hover {
            background: #e74c3c;
            color: white;
        }

        .total-container {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid var(--dark-obsidian);
            text-align: right;
        }

        .total-amount-text {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            color: var(--dark-obsidian);
        }

        .btn-artisan-checkout {
            background: var(--dark-obsidian);
            color: white;
            border: none;
            padding: 18px 40px;
            font-family: 'Syne', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 20px;
            transition: 0.4s;
            text-decoration: none;
            width: 100%;
            text-align: center;
        }

        .btn-artisan-checkout:hover {
            background: var(--accent-gold);
            color: white;
            transform: translateY(-3px);
        }

        .empty-cart-msg {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1.5rem;
            color: #888;
        }
    </style>

    <div class="cart-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="luxury-label">Your Selection</span>
                <h1 class="syne-title">Shopping <span class="serif-italic">Cart</span></h1>
            </div>

            @if (session('success'))
                <div class="alert alert-success rounded-0 border-0 mb-4" style="background: #f4efe6; color: #121212;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cart-card">
                        @if (session('cart') && count(session('cart')) > 0)
                            <div class="cart-items-list">
                                @foreach (session('cart') as $key => $value)
                                    <div class="cart-item d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('uploads/menus/' . $value['image']) }}"
                                                alt="{{ $value['name'] }}" class="cart-image">
                                            <div>
                                                <div class="item-name">{{ $value['name'] }}</div>
                                                <div class="item-price-meta">
                                                    ${{ number_format($value['price'], 2) }} × {{ $value['quantity'] }}
                                                </div>
                                                <div class="fw-bold mt-1" style="color: var(--accent-gold);">
                                                    Subtotal: ${{ number_format($value['price'] * $value['quantity'], 2) }}
                                                </div>
                                            </div>
                                        </div>

                                        <form action="{{ route('remove.from.cart', $key) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-remove">Remove Item</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            @php $total = 0; @endphp
                            @foreach (session('cart') as $value)
                                @php $total += $value['price'] * $value['quantity']; @endphp
                            @endforeach

                            <div class="total-container">
                                <span class="luxury-label" style="margin-bottom: 0;">Grand Total</span>
                                <div class="total-amount-text">${{ number_format($total, 2) }}</div>

                                <div class="row justify-content-end mt-3">
                                    <div class="col-md-5">
                                        <a href="/checkout" class="btn-artisan-checkout">Proceed to Checkout</a>
                                        <a href="/menu"
                                            class="btn btn-link text-muted mt-2 d-block text-center small text-decoration-none">
                                            ← Continue Sourcing
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <p class="empty-cart-msg">Your artisan basket is currently empty.</p>
                                <a href="/menu" class="btn-artisan-checkout d-inline-block w-auto px-5 mt-4">Discover Our
                                    Menu</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
