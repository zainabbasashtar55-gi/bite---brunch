@extends('layouts.check')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: radial-gradient(circle at top right, #2c2c2c, #1a1a1a);
            font-family: 'Outfit', sans-serif;
            color: #eeeeee;
        }

        /* Sidebar - Matching Borders */
        .sidebar {
            width: 100px;
            background: rgba(0, 0, 0, 0.2);
            min-height: 100vh;
            padding: 40px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar a {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ff8800;
            border-radius: 16px;
            color: #ff8800;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #ff8800;
            color: #fff;
            box-shadow: 0 0 20px rgba(255, 136, 0, 0.4);
        }

        /* Headings */
        .section-heading {
            font-weight: 800;
            font-size: 38px;
            color: #ffffff;
            margin-bottom: 35px;
        }

        .sub-heading {
            font-size: 28px;
            font-weight: 700;
            margin: 40px 0 20px 0;
            color: #f0f0f0;
        }

        /* Stats Cards */
        .top-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 22px;
        }

        .stat-card h4 {
            font-size: 14px;
            color: #aaa;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            font-size: 30px;
            font-weight: 800;
        }

        /* Active List Table */
        .list-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 25px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            color: #ff8800;
            border-bottom: 2px solid #333;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #333;
        }

        /* Active Buttons */
        .btn-action {
            padding: 8px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .edit-link {
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
            border: 1px solid #4ade80;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .add-btn {
            background: #ff8800;
            color: #000;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            float: right;
        }
    </style>

    <div class="dashboard-wrapper" style="display: flex;">
        <div class="sidebar">
            <a href="#"><i data-lucide="layout-dashboard"></i></a>
            <a href="#"><i data-lucide="utensils"></i></a>
            <a href="#"><i data-lucide="users"></i></a>
            <a href="#"><i data-lucide="log-out"></i></a>
        </div>

        <div class="main" style="flex: 1; padding: 40px 50px;">
            <h1 class="section-heading">Restaurant Dashboard</h1>

            <div class="top-cards">
                <div class="stat-card">
                    <h4>Total Orders</h4>
                    <h2>120</h2>
                </div>
                <div class="stat-card">
                    <h4>Total Customers</h4>
                    <h2>85</h2>
                </div>
                <div class="stat-card">
                    <h4>Total Revenue</h4>
                    <h2 style="color: #4ade80;">$3,450</h2>
                </div>
                <div class="stat-card" style="border: 1px solid #ff8800;">
                    <h4>Total Items</h4>
                    <h2 style="color: #ff8800;">{{ $menus->count() }}</h2>
                </div>
            </div>

            <div style="margin-top: 40px;">
                <a href="{{ route('menus.create') }}" class="add-btn">+ Add Dish</a>
                <h2 class="sub-heading" style="margin-top: 0;">Menu Inventory</h2>

                <div class="list-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $menu)
                                <tr>
                                    <td>
                                        <img src="{{ $menu->image ? asset('uploads/menus/' . $menu->image) : 'https://via.placeholder.com/50' }}"
                                            style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">
                                    </td>
                                    <td style="font-weight: 600;">{{ $menu->name }}</td>
                                    <td><span
                                            style="background: #333; padding: 4px 10px; border-radius: 20px; font-size: 11px; color: #ff8800;">{{ strtoupper($menu->type) }}</span>
                                    </td>
                                    <td style="font-weight: 700;">${{ number_format($menu->price, 2) }}</td>
                                    <td>
                                        <div style="display: flex; gap: 10px;">
                                            <a href="{{ route('menus.edit', $menu->id) }}" class="btn-action edit-link">
                                                <i data-lucide="edit-3" style="width: 16px;"></i>
                                            </a>
                                            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST"
                                                onsubmit="return confirm('Pakka delete karna hai?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action delete-btn">
                                                    <i data-lucide="trash-2" style="width: 16px;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <h2 class="sub-heading">Popular Dishes</h2>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                @foreach ($menus->take(4) as $menu)
                    <div style="background: #1e1e1e; width: 220px; padding: 15px; border-radius: 20px;">
                        <img src="{{ $menu->image ? asset('uploads/menus/' . $menu->image) : 'https://via.placeholder.com/150' }}"
                            style="width: 100%; height: 130px; object-fit: cover; border-radius: 15px;">
                        <h6>{{ $menu->name }}</h6>
                        <div style="color: #ff4d4d; font-weight: 700;">${{ number_format($menu->price, 2) }}</div>
                    </div>
                @endforeach
            </div>

            <h2 class="sub-heading">Revenue Analytics</h2>
            <div style="background: rgba(255, 255, 255, 0.04); padding: 25px; border-radius: 25px; max-width: 800px;">
                <canvas id="liveChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        const ctx = document.getElementById('liveChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [{
                    label: 'Revenue',
                    data: [500, 1200, 900, 1800, 1450],
                    borderColor: '#ff8800',
                    backgroundColor: 'rgba(255, 136, 0, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
