<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MiniPOS') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --danger: #ef4444;
            --success: #22c55e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background: var(--bg-card);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            padding: 2rem;
            border: 1px solid var(--border);
        }

        .btn {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            font-size: 0.875rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-main);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .table th, .table td {
            text-align: left;
            padding: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .table th {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.625rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            box-sizing: border-box;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fee2e2;
        }

        /* Custom Pagination Styles */
        .custom-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }

        .pagination-item {
            display: flex;
            align-items: center;
        }

        .pagination-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.75rem;
            margin: 0 0.125rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg-card);
            color: var(--text-main);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .pagination-item:hover .pagination-link {
            background: var(--bg-body);
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px -1px rgb(0 0 0 / 0.1);
        }

        .pagination-item.active .pagination-link {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 2px 4px -1px rgb(79 70 229 / 0.3);
            transform: scale(1.05);
        }

        .pagination-item.disabled .pagination-link {
            background: var(--bg-body);
            color: var(--text-muted);
            border-color: var(--border);
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination-item.disabled:hover .pagination-link {
            background: var(--bg-body);
            border-color: var(--border);
            color: var(--text-muted);
            transform: none;
            box-shadow: none;
        }

        .pagination-item.dots .pagination-link {
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: default;
            min-width: auto;
            padding: 0 0.5rem;
        }

        .pagination-item.dots:hover .pagination-link {
            background: transparent;
            border: none;
            color: var(--text-muted);
            transform: none;
            box-shadow: none;
        }

        /* Pagination Info */
        .pagination-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .pagination-text {
            color: var(--text-muted);
        }

        .pagination-divider {
            color: var(--border);
        }

        /* Responsive Custom Pagination */
        @media (max-width: 640px) {
            .custom-pagination {
                gap: 0.125rem;
            }
            
            .pagination-link {
                min-width: 2rem;
                height: 2rem;
                padding: 0 0.5rem;
                font-size: 0.75rem;
            }

            .pagination-link svg {
                width: 12px;
                height: 12px;
            }

            .pagination-info {
                flex-direction: column;
                gap: 0.25rem;
                font-size: 0.75rem;
            }

            .pagination-divider {
                display: none;
            }
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="navbar-brand">MiniPOS</a>
        <div class="nav-links">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('products.index') }}">Produk</a>
                    <a href="{{ route('admin.transactions.index') }}">List Transaksi</a>
                @else
                    <a href="{{ route('customer.transactions.create') }}">Buat Transaksi</a>
                    <a href="{{ route('customer.transactions.index') }}">Transaksi Saya</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="padding: 0.4rem 0.8rem;">Logout ({{ auth()->user()->username }})</button>
                </form>
            @else
                <!-- <a href="{{ route('login') }}">Login</a> -->
            @endauth
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
