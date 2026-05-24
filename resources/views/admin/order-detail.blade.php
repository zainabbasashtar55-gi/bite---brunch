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

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 12px;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            color: #999;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 136, 0, 0.1);
            color: #ff8800;
            border-color: rgba(255, 136, 0, 0.3);
        }

        /* Order Header Card */
        .order-header-card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .order-id-display {
            font-size: 24px;
            font-weight: 800;
            color: #ff8800;
            font-family: monospace;
        }

        .order-date {
            color: #888;
            font-size: 14px;
            margin-top: 4px;
        }

        .status-badge-large {
            padding: 10px 24px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-processing {
            background: rgba(33, 150, 243, 0.1);
            color: #2196f3;
            border: 1px solid rgba(33, 150, 243, 0.3);
        }

        .status-completed {
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.3);
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Grid Layout */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .detail-card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
        }

        .detail-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-card-title i {
            color: #ff8800;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #222;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #888;
            font-size: 14px;
        }

        .detail-value {
            color: #fff;
            font-weight: 600;
            font-size: 14px;
        }

        /* Items Table */
        .items-card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .item-row {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #222;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .item-img {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            object-fit: cover;
            background: #2a2a2a;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 700;
            color: #fff;
            font-size: 15px;
        }

        .item-type {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        .item-qty {
            color: #888;
            font-size: 14px;
        }

        .item-price {
            font-weight: 800;
            color: #ff8800;
            font-size: 16px;
        }

        /* Summary */
        .summary-card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 14px;
        }

        .summary-row.total {
            border-top: 2px solid #2a2a2a;
            margin-top: 10px;
            padding-top: 20px;
        }

        .summary-row.total .summary-value {
            font-size: 24px;
            font-weight: 800;
            color: #ff8800;
        }

        /* Status Update */
        .status-update {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            padding: 25px;
            margin-top: 25px;
        }

        .status-form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .status-select {
            background: #222;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 12px 18px;
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            outline: none;
            min-width: 200px;
        }

        .status-select:focus {
            border-color: #ff8800;
        }

        .btn-update {
            padding: 12px 28px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff8800, #ff5500);
            border: none;
            color: #000;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-update:hover {
            box-shadow: 0 5px 25px rgba(255, 136, 0, 0.4);
            transform: translateY(-2px);
        }

        /* Alert */
        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(74, 222, 128, 0.1);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.2);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .order-header-card {
                flex-direction: column;
                align-items: flex-start;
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
            <a href="{{ route('admin.users') }}" class="nav-item">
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
                <h1>Order Details</h1>
                <p>View and manage order information</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Order Header -->
        <div class="order-header-card">
            <div>
                <div class="order-id-display">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="order-date">
                    <i class="fas fa-calendar-alt"></i>
                    {{ $order->created_at ? $order->created_at->format('F d, Y \a\t h:i A') : 'N/A' }}
                </div>
            </div>
            <div class="status-badge-large status-{{ $order->status ?? 'pending' }}">
                <i class="fas fa-circle" style="font-size: 8px;"></i>
                {{ ucfirst($order->status ?? 'pending') }}
            </div>
        </div>

        <!-- Customer & Order Info -->
        <div class="detail-grid">
            <!-- Customer Info -->
            <div class="detail-card">
                <div class="detail-card-title">
                    <i class="fas fa-user"></i> Customer Information
                </div>
                <div class="detail-row">
                    <span class="detail-label">Name</span>
                    <span class="detail-value">{{ $order->customer_name ?? 'Guest' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $order->customer_email ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone</span>
                    <span class="detail-value">{{ $order->customer_phone ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Address</span>
                    <span class="detail-value">{{ $order->customer_address ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Order Info -->
            <div class="detail-card">
                <div class="detail-card-title">
                    <i class="fas fa-info-circle"></i> Order Information
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Method</span>
                    <span class="detail-value">{{ ucfirst($order->payment_method ?? 'cash') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Status</span>
                    <span class="detail-value"
                        style="color: {{ ($order->payment_status ?? 'pending') == 'paid' ? '#4ade80' : '#ffc107' }}">
                        {{ ucfirst($order->payment_status ?? 'pending') }}
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Items</span>
                    <span class="detail-value">{{ $order->items->count() ?? 0 }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Order Type</span>
                    <span class="detail-value">{{ ucfirst($order->order_type ?? 'delivery') }}</span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="items-card">
            <div class="detail-card-title">
                <i class="fas fa-shopping-bag"></i> Order Items
            </div>
            @forelse($order->items ?? [] as $item)
                <div class="item-row">
                    <img src="{{ $item->menu->image ? asset('uploads/menus/' . $item->menu->image) : 'https://via.placeholder.com/60' }}"
                        class="item-img" alt="{{ $item->menu->name ?? 'Item' }}">
                    <div class="item-info">
                        <div class="item-name">{{ $item->menu->name ?? 'Unknown Item' }}</div>
                        <div class="item-type">{{ ucfirst($item->menu->type ?? '') }}</div>
                    </div>
                    <div class="item-qty">x{{ $item->quantity ?? 1 }}</div>
                    <div class="item-price">${{ number_format($item->price ?? 0, 2) }}</div>
                </div>
            @empty
                <div style="text-align: center; padding: 30px; color: #666;">
                    <i class="fas fa-shopping-bag" style="font-size: 32px; margin-bottom: 10px;"></i>
                    <p>No items found in this order</p>
                </div>
            @endforelse
        </div>

        <!-- Order Summary -->
        <div class="detail-grid">
            <div></div>
            <div class="summary-card">
                <div class="detail-card-title">
                    <i class="fas fa-receipt"></i> Order Summary
                </div>
                <div class="summary-row">
                    <span class="detail-label">Subtotal</span>
                    <span
                        class="detail-value">${{ number_format($order->subtotal ?? ($order->total_amount ?? 0), 2) }}</span>
                </div>
                <div class="summary-row">
                    <span class="detail-label">Tax</span>
                    <span class="detail-value">${{ number_format($order->tax ?? 0, 2) }}</span>
                </div>
                <div class="summary-row">
                    <span class="detail-label">Delivery Fee</span>
                    <span class="detail-value">${{ number_format($order->delivery_fee ?? 0, 2) }}</span>
                </div>
                <div class="summary-row">
                    <span class="detail-label">Discount</span>
                    <span class="detail-value"
                        style="color: #4ade80;">-${{ number_format($order->discount ?? 0, 2) }}</span>
                </div>
                <div class="summary-row total">
                    <span class="detail-label" style="font-size: 16px; color: #fff;">Total</span>
                    <span class="summary-value">${{ number_format($order->total_amount ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="status-update">
            <div class="detail-card-title">
                <i class="fas fa-edit"></i> Update Order Status
            </div>
            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="status-form">
                @csrf
                @method('PATCH')
                <select name="status" class="status-select">
                    <option value="pending" {{ ($order->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ ($order->status ?? '') == 'processing' ? 'selected' : '' }}>Processing
                    </option>
                    <option value="completed" {{ ($order->status ?? '') == 'completed' ? 'selected' : '' }}>Completed
                    </option>
                    <option value="cancelled" {{ ($order->status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled
                    </option>
                </select>
                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i> Update Status
                </button>
            </form>
        </div>
    </main>
@endsection
