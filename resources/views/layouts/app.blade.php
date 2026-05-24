<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Bite & Brunch')</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <style>
        :root {
            --bg-bone: #FBFBF9;
            --charcoal: #1A1A1A;
            --accent-gold: #C5A059;
            --muted-stone: #757575;
            --porcelain: #FFFFFF;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-bone);
            color: var(--charcoal);
        }

        .syne-font {
            font-family: 'Syne', sans-serif;
        }

        #header {
            background: var(--porcelain);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 10px 0;
            transition: 0.3s;
        }

        .sitename {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: var(--charcoal) !important;
            margin: 0;
        }

        .sitename span {
            color: var(--accent-gold);
        }

        .navmenu a {
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--charcoal) !important;
        }

        .navmenu a:hover,
        .navmenu .active {
            color: var(--accent-gold) !important;
        }

        .search-container {
            position: relative;
            margin: 0 15px;
        }

        #search {
            border: 1px solid rgba(0, 0, 0, 0.08);
            padding: 6px 18px;
            font-size: 0.8rem;
            width: 180px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #f4f4f2;
        }

        #search:focus {
            width: 220px;
            border-color: var(--accent-gold);
            background: #fff;
            outline: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        #result {
            position: absolute;
            top: 120%;
            left: 0;
            width: 100%;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            display: none;
            overflow: hidden;
            z-index: 9999;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        #result ul li {
            padding: 10px 18px;
            transition: 0.2s;
            font-size: 0.85rem;
            border-bottom: 1px solid #f9f9f9;
        }

        #result ul li:hover {
            background: var(--bg-bone);
            color: var(--accent-gold);
        }

        .btn-getstarted {
            background: var(--charcoal) !important;
            color: #fff !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            font-size: 0.7rem !important;
            letter-spacing: 1px;
            padding: 10px 22px !important;
            border-radius: 50px !important;
            transition: 0.3s !important;
        }

        .btn-getstarted:hover {
            background: var(--accent-gold) !important;
            transform: translateY(-1px);
        }

        .offcanvas {
            background: var(--bg-bone);
            width: 350px !important;
        }

        .offcanvas-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        .cart-item {
            background: #fff;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: 0.3s;
        }

        .cart-item:hover {
            transform: translateY(-2px);
        }

        .cart-img {
            border-radius: 8px;
            object-fit: cover;
        }

        .btn-cart-view {
            background: var(--charcoal);
            color: #fff;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 12px;
            text-decoration: none;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-cart-view:hover {
            background: var(--accent-gold);
            color: #fff;
        }
    </style>
</head>

<body>
    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container position-relative d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto me-xl-0 text-decoration-none">
                <h1 class="sitename">BITE & BRUNCH<span>.</span></h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ route('home') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('events') }}">Events</a></li>
                    <li class="dropdown"><a href="#"><span>Menu</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('breakfast') }}">Breakfast</a></li>
                            <li><a href="{{ route('lunch') }}">Lunch</a></li>
                            <li><a href="{{ route('dinner') }}">Dinner</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar"
                            style="position:relative;">
                            <i class="bi bi-bag-heart fs-5"></i>
                            <span class="badge rounded-pill bg-dark"
                                style="position:absolute; top:0; right:-5px; font-size: 0.55rem;">
                                {{ session('cart') ? count(session('cart')) : 0 }}
                            </span>
                        </a>
                    </li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="search-container d-none d-lg-block">
                <input type="text" id="search" class="rounded-pill" placeholder="Search flavors..."
                    autocomplete="off">
                <div id="result"></div>
            </div>

            <a class="btn-getstarted" href="{{ route('booktable') }}">Reserve</a>
        </div>
    </header>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar">
        <div class="offcanvas-header border-bottom py-3">
            <h5 class="offcanvas-title">Your Selection</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @if (session('cart') && count(session('cart')) > 0)
                <div class="cart-items-wrapper">
                    @foreach (session('cart') as $key => $value)
                        <div class="cart-item d-flex align-items-center">
                            <img src="{{ asset('uploads/menus/' . $value['image']) }}" class="cart-img"
                                style="width: 55px; height: 55px;">
                            <div class="ms-3">
                                <p class="mb-0 fw-bold" style="font-size: 0.85rem;">{{ $value['name'] }}</p>
                                <p class="mb-0 text-muted" style="font-size: 0.75rem;">${{ $value['price'] }} ×
                                    {{ $value['quantity'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('cart') }}" class="btn-cart-view text-center">Checkout Now</a>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-bag-x fs-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3" style="font-size: 0.9rem;">Your cart is empty</p>
                </div>
            @endif
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        $('#search').on('keyup', function() {
            let query = $(this).val().trim();
            if (query.length === 0) {
                $('#result').hide();
                return;
            }
            $.ajax({
                url: "{{ route('live.search') }}",
                type: "GET",
                data: {
                    query: query
                },
                success: function(products) {
                    let html = '';
                    if (products.length > 0) {
                        html += '<ul class="list-unstyled mb-0">';
                        products.forEach(item => {
                            html += `<li>
                                <a href="/${item.type}" class="text-dark text-decoration-none d-block">
                                    <i class="bi bi-search me-2 opacity-50" style="font-size:0.75rem;"></i>${item.name}
                                </a>
                            </li>`;
                        });
                        html += '</ul>';
                    } else {
                        html =
                            '<p class="text-muted p-3 mb-0" style="font-size:0.75rem;">No flavors found...</p>';
                    }
                    $('#result').html(html).show();
                }
            });
        });

        $(document).click(function(event) {
            if (!$(event.target).closest('.search-container').length) {
                $('#result').hide();
            }
        });
    </script>
</body>

</html>
