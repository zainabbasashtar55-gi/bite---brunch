@extends('layouts.check')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0f0f0f;
            font-family: 'Outfit', sans-serif;
            color: #e0e0e0;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #1a1a1a;
            min-height: 100vh;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #2a2a2a;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 25px;
            border-bottom: 1px solid #2a2a2a;
            margin-bottom: 20px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ff8800, #ff5500);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 18px;
        }

        .sidebar-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        .nav-section {
            margin-bottom: 20px;
        }

        .nav-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #666;
            padding: 0 10px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 12px;
            color: #999;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-item:hover {
            background: rgba(255, 136, 0, 0.1);
            color: #ff8800;
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(255, 136, 0, 0.2), rgba(255, 85, 0, 0.1));
            color: #ff8800;
            border: 1px solid rgba(255, 136, 0, 0.3);
        }

        .nav-item i {
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 20px 10px 0;
            border-top: 1px solid #2a2a2a;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 12px;
            background: #222;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff8800, #ff5500);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 14px;
        }

        .user-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
        }

        .user-info p {
            font-size: 12px;
            color: #666;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px 40px;
            min-height: 100vh;
        }

        /* Header */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 5px;
        }

        .header-title p {
            color: #888;
            font-size: 14px;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 136, 0, 0.3);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 136, 0, 0.1);
            color: #ff8800;
            font-size: 20px;
        }

        .stat-label {
            font-size: 13px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #fff;
        }

        .stat-card.primary .stat-value {
            color: #ff8800;
        }

        .stat-card.primary {
            border-color: rgba(255, 136, 0, 0.2);
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 35px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 24px;
            border-radius: 14px;
            border: 1px solid #2a2a2a;
            background: #1a1a1a;
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .action-btn:hover {
            background: rgba(255, 136, 0, 0.1);
            border-color: rgba(255, 136, 0, 0.3);
            color: #ff8800;
        }

        .action-btn.primary {
            background: linear-gradient(135deg, #ff8800, #ff5500);
            border: none;
            color: #000;
        }

        .action-btn.primary:hover {
            box-shadow: 0 5px 25px rgba(255, 136, 0, 0.4);
            transform: translateY(-2px);
        }

        /* Table */
        .content-card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .card-action {
            font-size: 13px;
            color: #ff8800;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            color: #888;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            border-bottom: 1px solid #2a2a2a;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #222;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        .menu-image {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
            background: #2a2a2a;
        }

        .menu-name {
            font-weight: 700;
            color: #fff;
        }

        .type-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .type-veg {
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
        }

        .type-nonveg {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .type-vegan {
            background: rgba(33, 150, 243, 0.1);
            color: #2196f3;
        }

        .menu-price {
            font-weight: 800;
            color: #ff8800;
            font-size: 16px;
        }

        .btn-action {
            padding: 10px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .edit-link {
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
            border: 1px solid #4ade80;
        }

        .edit-link:hover {
            background: #4ade80;
            color: #000;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .delete-btn:hover {
            background: #ef4444;
            color: #fff;
        }

        .action-group {
            display: flex;
            gap: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #666;
        }

        .empty-state i {
            margin-bottom: 15px;
            color: #333;
            font-size: 40px;
        }

        .empty-state h3 {
            color: #888;
            margin-bottom: 8px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                flex-wrap: wrap;
            }
        }
    </style>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon"><i class="fas fa-utensils"></i></div>
            <h2>Bite & Brunch</h2>
        </div>

        <div class="nav-section">
            <div class="nav-label">Main Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('menus.index') }}" class="nav-item">
                <i class="fas fa-utensils"></i>
                <span>Menus</span>
            </a>
            <a href="{{ route('admin.orders') }}" class="nav-item">
                <i class="fas fa-shopping-cart"></i>
                <span>Orders</span>
            </a>
            {{-- <a href="{{ route('admin.users') }}" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a> --}}
        </div>

        <div class="nav-section">
            <div class="nav-label">System</div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-item"
                    style="width: 100%; background: none; border: none; cursor: pointer; text-align: left; color: #999;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-avatar">{{ substr(Auth::user()->name ?? 'A', 0, 2) }}</div>
                <div class="user-info">
                    <h4>{{ Auth::user()->name ?? 'Admin' }}</h4>
                    <p>Restaurant Manager</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <div class="top-header">
            <div class="header-title">
                <h1>Dashboard</h1>
                <p>Manage your restaurant from one place</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="{{ route('menus.create') }}" class="action-btn primary">
                <i class="fas fa-plus"></i> Add New Dish
            </a>
            <a href="#" class="action-btn" onclick="exportMenu()">
                <i class="fas fa-download"></i> Export Menu
            </a>

        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                </div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ number_format($totalOrders ?? 0) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
                <div class="stat-label">Total Customers</div>
                <div class="stat-value">{{ number_format($totalCustomers ?? 0) }}</div>
            </div>

            <div class="stat-card primary">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                </div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">${{ number_format($totalRevenue ?? 0, 2) }}</div>
            </div>
        </div>

        <!-- Menu Table -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">Menu Items</h3>
                <a href="{{ route('menus.create') }}" class="action-btn primary"
                    style="padding: 10px 18px; font-size: 13px;">
                    <i class="fas fa-plus"></i> Add Dish
                </a>
            </div>
            <div class="table-container">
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
                        @forelse ($menus as $menu)
                            <tr>
                                <td>
                                    <img src="{{ $menu->image ? asset('uploads/menus/' . $menu->image) : 'https://via.placeholder.com/50' }}"
                                        class="menu-image" alt="{{ $menu->name }}">
                                </td>
                                <td class="menu-name">{{ $menu->name }}</td>
                                <td>
                                    <span class="type-badge type-{{ $menu->type }}">
                                        {{ $menu->type }}
                                    </span>
                                </td>
                                <td class="menu-price">${{ number_format($menu->price, 2) }}</td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('menus.edit', $menu->id) }}" class="btn-action edit-link"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST"
                                            onsubmit="return confirm('Delete {{ $menu->name }}?')"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action delete-btn" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-utensils"></i>
                                        <h3>No menu items found</h3>
                                        <p>Add your first dish to get started</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Export Menu to CSV
        function exportMenu() {
            const rows = document.querySelectorAll('table tbody tr');
            let csv = 'Name,Type,Price\n';
            rows.forEach(row => {
                const name = row.querySelector('.menu-name')?.textContent;
                const type = row.querySelector('.type-badge')?.textContent?.trim();
                const price = row.querySelector('.menu-price')?.textContent?.replace('$', '');
                if (name) csv += `"${name}","${type}",${price}\n`;
            });
            const blob = new Blob([csv], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'menu-export-{{ date('Y-m-d') }}.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }
    </script>
@endsection
