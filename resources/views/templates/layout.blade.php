<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            background-color: #f8f9fa;
        }

        /* SIDEBAR STYLES */
        .sidebar {
            width: 220px;
            height: 100vh; /* Memenuhi tinggi layar */
            background: #eee;
            padding: 20px;
            
            /* Membuat sidebar tetap diam (Fixed) */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto; /* Scroll internal jika menu kepanjangan */
            border-right: 1px solid #ddd;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 40px;
            text-align: center;
        }

        .logo span {
            color: #7b0000;
        }

        .menu a, .menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 15px 0;
            padding: 8px 12px;
            text-decoration: none;
            color: #7b0000;
            font-size: 16px;
            transition: 0.3s;
            border-radius: 5px;
        }

        .menu a:hover, .menu button:hover {
            background-color: #ddd;
            font-weight: bold;
        }

        /* CONTENT STYLES */
        .content {
            flex: 1;
            padding: 30px;
            /* Margin kiri harus sama dengan lebar sidebar agar tidak tertumpuk */
            margin-left: 220px; 
            min-height: 100vh;
        }

        /* Styling tambahan untuk menu item di dalam link */
        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            Alfa<span>mede</span>
        </div>

        <div class="menu">
            <a href="/dashboard">
                <i class="fa-solid fa-chart-bar"></i> Dashboard
            </a>
            
            <a href="/product">
                <i class="fa-solid fa-box"></i> Produk
            </a>
            
            <a href="/transactions">
                <div class="menu-item">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Pembelian</span>
                </div>
            </a>

            @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="/user">
                <i class="fa-solid fa-user"></i> User
            </a>
            <a href="{{ route('member.index') }}">
                <i class="fa-solid fa-list"></i>Data Member
            </a>
            @endif

            <hr> <form action="/logout" method="POST">
                @csrf
                <button type="submit" style="all:unset; cursor:pointer; color:#7b0000; display: flex; align-items: center; gap: 10px; width: 100%;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>