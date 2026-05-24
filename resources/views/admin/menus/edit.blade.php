@extends('layouts.check')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary-orange: #ff8800;
            --deep-dark: #121212;
            --card-bg: rgba(255, 255, 255, 0.05);
            --border-glow: rgba(255, 136, 0, 0.2);
        }

        body {
            background: radial-gradient(circle at 0% 0%, #1a1a1a 0%, #0d0d0d 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            margin: 0;
        }

        /* Sidebar - Sleek & Floating */
        .sidebar {
            width: 100px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            min-height: 100vh;
            padding: 40px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 35px;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            position: fixed;
            z-index: 10;
        }

        .sidebar a {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid var(--border-glow);
            border-radius: 20px;
            color: var(--primary-orange);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .sidebar a:hover {
            background: var(--primary-orange);
            color: #000;
            transform: scale(1.1) rotate(5deg);
        }

        /* Main Content area */
        .main-content {
            margin-left: 100px;
            padding: 60px 80px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Big Bold Headings */
        .hero-title {
            font-size: 52px;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 10px;
            background: linear-gradient(to right, #ffffff, #ff8800);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 18px;
            color: #888;
            margin-bottom: 50px;
        }

        /* Glassmorphic Form Card */
        .premium-card {
            background: var(--card-bg);
            backdrop-filter: blur(30px);
            border-radius: 40px;
            padding: 50px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            max-width: 850px;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.6);
        }

        /* Modern Form Elements */
        .form-label {
            color: #ccc;
            font-weight: 700;
            margin-bottom: 12px;
            display: block;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .custom-input {
            width: 100%;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 18px 24px;
            border-radius: 20px;
            color: #fff;
            font-size: 16px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .custom-input:focus {
            outline: none;
            border-color: var(--primary-orange);
            background: rgba(0, 0, 0, 0.5);
        }

        /* Enhanced Submit Button */
        .btn-premium {
            background: linear-gradient(45deg, #ff8800, #ff4d4d);
            color: #000;
            width: 100%;
            padding: 20px;
            border-radius: 24px;
            font-weight: 800;
            font-size: 20px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.4s;
        }

        .btn-premium:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(255, 136, 0, 0.4);
            color: #fff;
        }

        .back-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .image-preview-container {
            margin-top: -10px;
            margin-bottom: 30px;
            text-align: center;
        }

        .image-preview {
            height: 140px;
            width: 140px;
            border-radius: 25px;
            object-fit: cover;
            border: 3px solid var(--primary-orange);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
    </style>

    <div class="admin-layout" style="display: flex;">

        <nav class="sidebar">
            <a href="{{ route('menus.index') }}"><i data-lucide="layout-grid"></i></a>
            <a href="#"><i data-lucide="shopping-bag"></i></a>
            <a href="#"><i data-lucide="users-round"></i></a>
            <a href="#"><i data-lucide="settings-2"></i></a>
        </nav>

        <div class="main-content">
            <a href="{{ route('menus.index') }}" class="back-nav">
                <i data-lucide="chevron-left"></i> BACK TO INVENTORY
            </a>

            <h1 class="hero-title">Refine Dish</h1>
            <p class="hero-subtitle">Update your culinary details and maintain your menu's excellence.</p>

            <div class="premium-card">
                <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div>
                            <label class="form-label">Dish Name</label>
                            <input type="text" name="name" class="custom-input" value="{{ old('name', $menu->name) }}"
                                required>
                        </div>
                        <div>
                            <label class="form-label">Update Price ($)</label>
                            <input type="number" step="0.01" name="price" class="custom-input"
                                value="{{ old('price', $menu->price) }}" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div>
                            <label class="form-label">Serving Time</label>
                            <select name="type" class="custom-input" required>
                                <option value="breakfast" {{ $menu->type == 'breakfast' ? 'selected' : '' }}>Breakfast
                                </option>
                                <option value="lunch" {{ $menu->type == 'lunch' ? 'selected' : '' }}>Lunch</option>
                                <option value="dinner" {{ $menu->type == 'dinner' ? 'selected' : '' }}>Dinner</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Change Visual / Image</label>
                            <input type="file" name="image" class="custom-input" accept="image/*"
                                onchange="previewImage(event)">
                        </div>
                    </div>

                    <label class="form-label">Description</label>
                    <textarea name="description" class="custom-input" rows="4">{{ old('description', $menu->description) }}</textarea>

                    {{-- Image Preview Section --}}
                    <div class="image-preview-container">
                        @if ($menu->image)
                            <label class="form-label">Current Visual</label>
                            <img src="{{ asset('uploads/menus/' . $menu->image) }}" id="preview" class="image-preview">
                        @else
                            <img id="preview" class="image-preview d-none">
                        @endif
                    </div>

                    <button type="submit" class="btn-premium">
                        <i data-lucide="refresh-cw"></i> UPDATE MASTERPIECE
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('preview');
                output.src = reader.result;
                output.classList.remove('d-none');
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
