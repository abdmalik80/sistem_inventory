<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        /* Navbar Enhancement */
        .navbar {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-bottom: 3px solid #3b82f6;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand::before {
            content: '📦';
            font-size: 1.8rem;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 8px;
            border-radius: 6px;
            padding: 8px 12px !important;
        }

        .navbar-nav .nav-link:hover {
            color: #3b82f6 !important;
            background-color: rgba(59, 130, 246, 0.1);
        }

        .navbar-nav .nav-link.active {
            color: #3b82f6 !important;
            background-color: rgba(59, 130, 246, 0.2);
        }

        /* Container Enhancement */
        .container {
            max-width: 1200px;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .alert-info {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card Enhancement */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .card-quick {
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(20,20,50,0.04);
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            border: 1px solid rgba(255,255,255,0.5);
            transition: all 0.3s ease;
        }

        .card-quick:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(20,20,50,0.12);
        }

        .card-quick .h3 {
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .muted {
            color: #64748b;
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        /* Table Enhancement */
        .table {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            border: 1px solid rgba(0,0,0,0.12);
        }

        /* Thin black-ish borders for header and cells (vertical + horizontal) */
        .table thead th {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            color: #1e293b;
            font-weight: 600;
            border: 1px solid rgba(0,0,0,0.12);
            padding: 12px 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 12px 15px;
            border: 1px solid rgba(0,0,0,0.12);
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        /* Button Enhancement */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
            border: none;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #4b5563, #374151);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
        }

        /* Badge Enhancement */
        .badge {
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #10b981, #059669) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706) !important;
            color: white;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
        }

        /* Input Enhancement */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        /* User Info */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.1);
            padding: 8px 16px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
        }

        .role-badge {
            background: rgba(59, 130, 246, 0.3);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .card-quick {
                margin-bottom: 15px;
            }

            .navbar-nav .nav-link {
                margin: 5px 0;
            }
        }

        /* Footer Enhancement */
        footer {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: rgba(255, 255, 255, 0.85);
            border-top: 3px solid #3b82f6;
            margin-top: 60px;
        }

        .footer-content {
            padding: 40px 0 20px;
        }

        .footer-section h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-section ul li a:hover {
            color: #3b82f6;
            transform: translateX(5px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.95rem;
        }

        .footer-bottom p {
            margin: 5px 0;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            justify-content: center;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(59, 130, 246, 0.2);
            border-radius: 50%;
            color: #3b82f6;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .social-links a:hover {
            background: #3b82f6;
            color: white;
            transform: translateY(-3px);
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container:last-of-type {
            flex: 1;
        }

        /* Card icon helper - makes emoji/icons more visible on gradient backgrounds */
        .card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 12px;
            font-size: 2.2rem;
            opacity: 0.95;
            background: linear-gradient(135deg, rgba(255,255,255,0.85), rgba(255,255,255,0.7));
            box-shadow: 0 8px 20px rgba(0,0,0,0.10);
            color: #111;
            -webkit-backdrop-filter: blur(4px);
            backdrop-filter: blur(4px);
            text-shadow: 0 4px 10px rgba(0,0,0,0.12);
        }

        .card-icon.sm { width: 48px; height: 48px; font-size: 1.6rem; }
        .card-icon.lg { width: 72px; height: 72px; font-size: 3rem; }

        .card-icon.warning {
            background: linear-gradient(135deg, rgba(254,242,242,0.95), rgba(255,250,240,0.85));
            color: #b91c1c;
            box-shadow: 0 8px 24px rgba(185,28,28,0.08);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Inventory</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('stock.index') }}"><i class="bi bi-arrow-left-right"></i> Pergerakan Stock</a></li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i> Produk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('reports.stock_summary') }}"><i class="bi bi-file-earmark-text"></i> Laporan</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}"><i class="bi bi-people"></i> Users</a></li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <div class="user-info">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ auth()->user()->name }}</span>
                                <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                            </div>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit()"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
                    @endauth
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('status'))
            <div class="alert alert-info"><i class="bi bi-info-circle"></i> {{ session('status') }}</div>
        @endif

        @yield('content')
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="row">
                    <div class="col-md-3 footer-section">
                        <h5><i class="bi bi-box-seam"></i> Aplikasi</h5>
                        <ul>
                            <li><a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                            <li><a href="{{ route('stock.index') }}"><i class="bi bi-arrow-left-right"></i> Pergerakan Stock</a></li>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <li><a href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i> Produk</a></li>
                                    <li><a href="{{ route('reports.stock_summary') }}"><i class="bi bi-file-earmark-text"></i> Laporan</a></li>
                                @endif
                            @endauth
                        </ul>
                    </div>
                    <div class="col-md-3 footer-section">
                        <h5><i class="bi bi-info-circle"></i> Informasi</h5>
                        <ul>
                            <li><a href="#"><i class="bi bi-question-circle"></i> Bantuan</a></li>
                            <li><a href="#"><i class="bi bi-file-text"></i> Dokumentasi</a></li>
                            <li><a href="#"><i class="bi bi-phone"></i> Kontak</a></li>
                            <li><a href="#"><i class="bi bi-shield-check"></i> Kebijakan</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 footer-section">
                        <h5><i class="bi bi-gear"></i> Pengaturan</h5>
                        <ul>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <li><a href="{{ route('users.index') }}"><i class="bi bi-people"></i> Kelola Users</a></li>
                                @endif
                            @endauth
                            <li><a href="#"><i class="bi bi-sliders"></i> Preferensi</a></li>
                            <li><a href="#"><i class="bi bi-moon-stars"></i> Mode Gelap</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 footer-section">
                        <h5><i class="bi bi-diagram-3"></i> Ikuti Kami</h5>
                        <div class="social-links">
                            <a href="#" title="Facebook" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" title="Twitter" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" title="LinkedIn" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" title="Instagram" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 <strong>Inventory System</strong> - Sistem Manajemen Stok Terpadu</p>
                <p>Dibuat dengan <i class="bi bi-heart-fill" style="color: #ef4444;"></i> untuk efisiensi bisnis Anda</p>
                <p><small>Version 1.0 | All Rights Reserved</small></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('click', function(e){
            if(e.target.matches('.btn-delete')){
                if(!confirm('Anda yakin ingin menghapus data ini?')) e.preventDefault();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
