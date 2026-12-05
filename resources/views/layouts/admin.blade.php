<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản Trị - MotoZone')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/motorcycles/sportbike.svg') }}">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/motozone.css') }}" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-lg-2 col-md-3 px-3 py-4 mz-sidebar no-print">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2">
                <i class="bi bi-speedometer text-danger fs-3"></i>
                <div>
                    <div class="fw-bold fs-5 lh-1">MOTO<span class="text-danger">ZONE</span></div>
                    <small class="text-secondary">Quản trị bán xe máy</small>
                </div>
            </a>

            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2 me-2"></i> Tổng quan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.motorcycles.*') ? 'active' : '' }}" href="{{ route('admin.motorcycles.index') }}">
                    <i class="bi bi-bicycle me-2"></i> Xe máy & Thông số
                </a>
                <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">
                    <i class="bi bi-award me-2"></i> Hãng xe
                </a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags me-2"></i> Loại xe
                </a>
                <a class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}" href="{{ route('admin.promotions.index') }}">
                    <i class="bi bi-percent me-2"></i> Khuyến mãi (n–n)
                </a>
                <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                    <i class="bi bi-people me-2"></i> Khách hàng
                </a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                    <i class="bi bi-receipt me-2"></i> Đơn hàng bán xe
                </a>
                <a class="nav-link {{ request()->routeIs('admin.warranties.*') ? 'active' : '' }}" href="{{ route('admin.warranties.index') }}">
                    <i class="bi bi-shield-check me-2"></i> Bảo hành (1–1)
                </a>
                <hr class="border-secondary my-3">
                <a class="nav-link {{ request()->routeIs('admin.erd') ? 'active' : '' }}" href="{{ route('admin.erd') }}">
                    <i class="bi bi-diagram-3 me-2"></i> Sơ đồ CSDL (ERD)
                </a>
                <a class="nav-link" href="{{ route('store.home') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-2"></i> Xem cửa hàng
                </a>
            </nav>

            <div class="mt-4 pt-3 border-top border-secondary px-2">
                <div class="small text-white fw-semibold">{{ auth()->user()->name }}</div>
                <div class="small text-secondary mb-2">{{ strtoupper(auth()->user()->role ?? 'staff') }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-left me-1"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <main class="col-lg-10 col-md-9 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-4 border-bottom no-print">
                <h1 class="h4 fw-bold mb-0">@yield('page-title', 'Bảng điều khiển')</h1>
                <div class="d-flex align-items-center gap-2">
                    @yield('page-actions')
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm no-print" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger shadow-sm no-print">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle me-1"></i> Vui lòng kiểm tra lại dữ liệu:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/motozone.js') }}"></script>
@stack('scripts')
</body>
</html>
