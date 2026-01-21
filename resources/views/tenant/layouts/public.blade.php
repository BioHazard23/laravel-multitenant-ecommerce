<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tenant->name ?? 'Tienda' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: {{ $tenant->banner_color ?? '#3B82F6' }};
            --primary-dark: color-mix(in srgb, var(--primary) 80%, black);
            --primary-light: color-mix(in srgb, var(--primary) 30%, white);
            --bg-light: #f5ebe0;
            --bg-white: #ffffff;
            --text-dark: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ========== HEADER ========== */
        .header {
            background: transparent;
            padding: 1.25rem 2rem;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            transition: all 0.3s;
        }

        .logo:hover .logo-icon {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        .logo-text {
            font-size: 1.35rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        /* ========== BUTTONS ========== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 14px color-mix(in srgb, var(--primary) 40%, transparent);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px color-mix(in srgb, var(--primary) 50%, transparent);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        /* ========== HERO ========== */
        .hero-wrapper {
            background: linear-gradient(135deg, var(--primary) 0%, color-mix(in srgb, var(--primary) 70%, purple) 50%, color-mix(in srgb, var(--primary) 50%, #ec4899) 100%);
            position: relative;
            padding-top: 6rem;
            padding-bottom: 5rem;
        }

        .hero-wrapper::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: var(--bg-light);
            clip-path: ellipse(75% 100% at 50% 100%);
        }

        .hero {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            color: white;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 2.75rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.15);
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.15rem;
            opacity: 0.9;
            max-width: 550px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 2rem 4rem;
            width: 100%;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--text-dark);
        }

        /* ========== PRODUCTS GRID ========== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.75rem;
        }

        .product-card {
            background: var(--bg-white);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        .product-image-container {
            width: 100%;
            padding-top: 100%;
            position: relative;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            overflow: hidden;
        }

        .product-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.08);
        }

        .product-info {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .product-description {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.5;
            flex: 1;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .product-price {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* ========== FOOTER ========== */
        .footer {
            background: color-mix(in srgb, var(--bg-light) 85%, #8b7355);
            color: var(--text-secondary);
            padding: 3rem 2rem;
            text-align: center;
            margin-top: auto;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .footer-copy {
            font-size: 0.875rem;
            opacity: 0.7;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .header {
                padding: 1rem;
            }
            .logo-text {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <header class="header">
        <div class="header-content">
            <a href="{{ route('tenant.home') }}" class="logo">
                <div class="logo-icon">{{ substr($tenant->name ?? 'T', 0, 1) }}</div>
                <span class="logo-text">{{ $tenant->name ?? 'Tienda' }}</span>
            </a>
            <div class="header-actions">
                @auth
                    <a href="{{ route('tenant.dashboard') }}" class="btn btn-glass">Panel Admin</a>
                @else
                    <a href="{{ route('tenant.login') }}" class="btn btn-glass">Administración</a>
                @endauth
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="footer">
        <div class="footer-content">
            <p class="footer-brand">{{ $tenant->name ?? 'Tienda' }}</p>
            <p class="footer-copy">© {{ date('Y') }} Todos los derechos reservados.</p>
        </div>
    </footer>
</body>

</html>