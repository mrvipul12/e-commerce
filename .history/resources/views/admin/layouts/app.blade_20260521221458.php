{{-- resources/views/layouts/admin.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: #f5f7fb;
            overflow-x: hidden;
        }

        .sidebar{
            width: 260px;
            min-height: 100vh;
            background: #111827;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            transition: 0.3s;
        }

        .sidebar-logo{
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .nav-link{
            color: #d1d5db;
            padding: 14px 20px;
            border-radius: 10px;
            margin: 6px 12px;
            transition: 0.3s;
            font-size: 15px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active{
            background: #2563eb;
            color: #fff;
        }

        .sidebar .nav-link i{
            margin-right: 10px;
        }

        .main-content{
            margin-left: 260px;
            padding: 20px;
        }

        .topbar{
            background: #fff;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .dashboard-card{
            border: none;
            border-radius: 18px;
            padding: 25px;
            color: #fff;
            transition: 0.3s;
        }

        .dashboard-card:hover{
            transform: translateY(-5px);
        }

        .bg-primary-custom{
            background: linear-gradient(135deg, #2563eb, #1e40af);
        }

        .bg-success-custom{
            background: linear-gradient(135deg, #10b981, #047857);
        }

        .bg-warning-custom{
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .bg-danger-custom{
            background: linear-gradient(135deg, #ef4444, #b91c1c);
        }

        .card-title{
            font-size: 16px;
            font-weight: 500;
        }

        .card-value{
            font-size: 30px;
            font-weight: 700;
        }

        .table-card{
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table thead{
            background: #f3f4f6;
        }

        .btn-primary{
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover{
            background: #1d4ed8;
        }

        @media(max-width: 991px){

            .sidebar{
                width: 80px;
            }

            .sidebar-logo{
                font-size: 16px;
            }

            .sidebar .nav-link span{
                display: none;
            }

            .main-content{
                margin-left: 80px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">

    <div class="sidebar-logo">
        Admin
    </div>

    <ul class="nav flex-column">

        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.payment-gateways.index') }}"
               class="nav-link {{ request()->routeIs('admin.payment-gateways.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-2-front-fill"></i>
                <span>Payment Gateways</span>
            </a>
        </li>

        <li class="nav-item">

            <a class="nav-link d-flex justify-content-between align-items-center"
            data-bs-toggle="collapse"
            href="#productMenu"
            role="button"
            aria-expanded="false">

                <div>
                    <i class="bi bi-box-seam"></i>
                    <span>Products</span>
                </div>

                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ request()->routeIs('admin.categories.*') || request()->routeIs('admin.items.*') ? 'show' : '' }}"
                id="productMenu">

                <ul class="nav flex-column ms-3 mt-2">

                    {{-- Category --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}"
                        class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                            <i class="bi bi-folder2-open"></i>
                            <span>Category</span>

                        </a>
                    </li>

                    {{-- Item --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.items.index') }}"
                        class="nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}">

                            <i class="bi bi-bag"></i>
                            <span>Items</span>

                        </a>
                    </li>

                </ul>

            </div>

        </li>

        <li class="nav-item">
            <a href="#"
               class="nav-link">
                <i class="bi bi-cart-check-fill"></i>
                <span>Orders</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="#"
               class="nav-link">
                <i class="bi bi-people-fill"></i>
                <span>Customers</span>
            </a>
        </li>

        <li class="nav-item mt-4">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>

        </li>

    </ul>

</div>

{{-- Main Content --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h4 class="mb-0">@yield('page-title', 'Dashboard')</h4>
        </div>

        <div class="d-flex align-items-center">

            <div class="me-3 text-end">
                <h6 class="mb-0">{{ auth()->user()->name ?? 'Admin' }}</h6>
                <small class="text-muted">Administrator</small>
            </div>

            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'Admin' }}"
                 width="45"
                 height="45"
                 class="rounded-circle">

        </div>

    </div>
    {{-- Main Content --}}
    @yield('content')

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });

    @if(session('success'))

        Toast.fire({
            icon: 'success',
            title: '{{ session('success') }}'
        });

    @endif

    @if(session('error'))

        Toast.fire({
            icon: 'error',
            title: '{{ session('error') }}'
        });

    @endif

    @if(session('warning'))

        Toast.fire({
            icon: 'warning',
            title: '{{ session('warning') }}'
        });

    @endif

    @if(session('info'))

        Toast.fire({
            icon: 'info',
            title: '{{ session('info') }}'
        });

    @endif

</script>

@stack('scripts')

</body>
</html>