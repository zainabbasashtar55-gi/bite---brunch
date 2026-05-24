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
            grid-template-columns: repeat(4, 1fr);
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
            font-size: 28px;
            font-weight: 800;
            color: #fff;
        }

        .stat-card.primary .stat-value {
            color: #ff8800;
        }

        .stat-card.primary {
            border-color: rgba(255, 136, 0, 0.2);
        }

        /* Filters */
        .filters-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-btn {
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid #2a2a2a;
            background: #1a1a1a;
            color: #888;
            font-family: 'Outfit', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: rgba(255, 136, 0, 0.1);
            border-color: rgba(255, 136, 0, 0.3);
            color: #ff8800;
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

        .order-id {
            font-weight: 700;
            color: #ff8800;
            font-family: monospace;
        }

        .customer-name {
            font-weight: 600;
            color: #fff;
        }

        .customer-email {
            font-size: 12px;
            color: #666;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .status-processing {
            background: rgba(33, 150, 243, 0.1);
            color: #2196f3;
        }

        .status-completed {
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .amount {
            font-weight: 800;
            color: #ff8800;
            font-size: 16px;
        }

        .btn-action {
            padding: 8px 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-view {
            background: rgba(255, 136, 0, 0.1);
            color: #ff8800;
            border: 1px solid rgba(255, 136, 0, 0.3);
        }

        .btn-view:hover {
            background: #ff8800;
            color: #000;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state i {
            margin-bottom: 15px;
            color: #333;
            font-size: 48px;
        }

        .empty-state h3 {
            color: #888;
            margin-bottom: 8px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
        }

        .pagination a,
        .pagination span {
            padding: 10px 16px;
            border-radius: 10px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            color: #888;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: rgba(255, 136, 0, 0.1);
            color: #ff8800;
            border-color: rgba(255, 136, 0, 0.3);
        }

        .pagination .active span {
            background: linear-gradient(135deg, #ff8800, #ff5500);
            color: #000;
            border: none;
            font-weight: 700;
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

            .filters-bar {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon"><i class="fas fa-utensils"></i></div>
            <h2>RestoAdmin</h2>
        </div>

        <div class="nav-section">
            <div class="nav-label">Main Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('menus.index') }}" class="nav-item">
                <i class="fas fa-utensils"></i>
                <span>Menus</span>
            </a>
            <a href="{{ route('admin.orders') }}" class="nav-item active">
                <i class="fas fa-shopping-cart"></i>
                <span>Orders</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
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
                <h1>Orders</h1>
                <p>Manage all customer orders</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                </div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ $orders->total() ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                </div>
                <div class="stat-label">Pending</div>
                <div class="stat-value">{{ $pendingCount ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                </div>
                <div class="stat-label">Processing</div>
                <div class="stat-value">{{ $processingCount ?? 0 }}</div>
            </div>

            <div class="stat-card primary">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                </div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">${{ number_format($totalRevenue ?? 0, 2) }}</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-bar">
            <a href="{{ route('admin.orders') }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All
                Orders</a>
            <a href="{{ route('admin.orders', ['status' => 'pending']) }}"
                class="filter-btn {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
            <a href="{{ route('admin.orders', ['status' => 'processing']) }}"
                class="filter-btn {{ request('status') == 'processing' ? 'active' : '' }}">Processing</a>
            <a href="{{ route('admin.orders', ['status' => 'completed']) }}"
                class="filter-btn {{ request('status') == 'completed' ? 'active' : '' }}">Completed</a>
            <a href="{{ route('admin.orders', ['status' => 'cancelled']) }}"
                class="filter-btn {{ request('status') == 'cancelled' ? 'active' : '' }}">Cancelled</a>
        </div>

        <!-- Orders Table -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">All Orders</h3>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="order-id">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="customer-name">{{ $order->customer_name ?? 'Guest' }}</div>
                                    <div class="customer-email">{{ $order->customer_email ?? '' }}</div>
                                </td>
                                <td>{{ $order->items_count ?? count($order->items ?? []) }} items</td>
                                <td class="amount">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                                <td>
                                    <span class="status-badge status-{{ $order->status ?? 'pending' }}">
                                        <i class="fas fa-circle" style="font-size: 6px;"></i>
                                        {{ ucfirst($order->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td style="color: #888; font-size: 13px;">
                                    {{ $order->created_at ? $order->created_at->format('M d, Y h:i A') : 'N/A' }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-action btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-shopping-cart"></i>
                                        <h3>No orders found</h3>
                                        <p>Orders will appear here when customers place them</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $orders->links() }}
            </div>
        </div>
    </main>
@endsection
