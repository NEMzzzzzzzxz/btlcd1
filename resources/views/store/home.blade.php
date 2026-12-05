@extends('layouts.store')

@section('title', 'MotoZone - Cửa Hàng Xe Máy Chính Hãng')

@section('content')
<!-- Hero Banner -->
<section class="mz-hero p-4 p-md-5 mb-4 shadow">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-danger mb-2">HỆ THỐNG PHÂN PHỐI CHÍNH HÃNG 2026</span>
            <h1 class="display-6 fw-bold mb-3">Chọn Chiếc Xe Máy Hoàn Hảo Cho Hành Trình Của Bạn</h1>
            <p class="lead text-light opacity-75 mb-4">
                Đầy đủ các dòng xe số, xe tay ga, côn tay, mô tô phân khối lớn và xe máy điện. Hỗ trợ trả góp 0%, bảo hành điện tử chính hãng lên đến 36 tháng.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#danh-sach-xe" class="btn btn-danger px-4 py-2 fw-semibold">
                    <i class="bi bi-grid me-1"></i> Khám phá mẫu xe
                </a>
                <a href="#khuyen-mai" class="btn btn-outline-light px-4 py-2">
                    <i class="bi bi-gift me-1"></i> Ưu đãi đang mở ({{ $activePromotions->count() }})
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block text-end">
            <img src="{{ asset('images/motorcycles/yamaha-r3.jpg') }}" alt="MotoZone Showcase" class="img-fluid rounded-3 shadow-lg border border-secondary">
        </div>
    </div>
</section>

<!-- Filter Form -->
<section class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('store.home') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Tìm kiếm xe</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tên xe, mã xe, màu sắc...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Hãng xe</label>
                <select name="brand_id" class="form-select">
                    <option value="">Tất cả hãng</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }} ({{ $brand->motorcycles_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Loại xe</label>
                <select name="category_id" class="form-select">
                    <option value="">Tất cả loại</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->motorcycles_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Mức giá</label>
                <select name="price_range" class="form-select">
                    <option value="">Mọi mức giá</option>
                    <option value="under_40" {{ request('price_range') == 'under_40' ? 'selected' : '' }}>Dưới 40 triệu</option>
                    <option value="40_to_80" {{ request('price_range') == '40_to_80' ? 'selected' : '' }}>40 - 80 triệu</option>
                    <option value="over_80" {{ request('price_range') == 'over_80' ? 'selected' : '' }}>Trên 80 triệu</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Sắp xếp</label>
                <select name="sort" class="form-select">
                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Nổi bật</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Đời mới nhất</option>
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-danger"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</section>

<!-- Motorcycles Grid -->
<section id="danh-sach-xe" class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Danh mục xe máy ({{ $motorcycles->total() }} mẫu)</h2>
        @if(request()->hasAny(['search', 'brand_id', 'category_id', 'price_range']))
            <a href="{{ route('store.home') }}" class="btn btn-sm btn-outline-secondary">Xóa bộ lọc</a>
        @endif
    </div>

    @if($motorcycles->isEmpty())
        <div class="alert alert-warning">Không tìm thấy mẫu xe phù hợp với tiêu chí lọc.</div>
    @else
        <div class="row g-4">
            @foreach($motorcycles as $moto)
                @php
                    $discount = $moto->best_discount_percent;
                    $finalPrice = $moto->discounted_price;
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card mz-card h-100 bg-white">
                        <div class="position-relative">
                            <img src="{{ asset(ltrim($moto->image_url ?: 'images/motorcycles/scooter.svg', '/')) }}"
                                 alt="{{ $moto->name }}" class="mz-moto-img">
                            @if($discount > 0)
                                <span class="mz-badge-discount">-{{ $discount }}%</span>
                            @endif
                            <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 start-0 m-2">
                                {{ $moto->brand->name }} &bull; {{ $moto->engine_cc }}cc
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted mb-1">{{ $moto->category->name }} &bull; Đời {{ $moto->year }}</div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="{{ route('store.motorcycles.show', $moto->slug) }}" class="text-decoration-none text-dark">
                                    {{ $moto->name }}
                                </a>
                            </h3>
                            <p class="small text-secondary mb-3">{{ \Illuminate\Support\Str::limit($moto->description, 88) }}</p>

                            <div class="mt-auto">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    <span class="fs-5 fw-bold text-danger">{{ number_format($finalPrice, 0, ',', '.') }} đ</span>
                                    @if($discount > 0)
                                        <span class="small text-muted text-decoration-line-through">{{ number_format($moto->price, 0, ',', '.') }} đ</span>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge {{ $moto->stock > 0 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $moto->stock > 0 ? "Còn {$moto->stock} xe" : 'Tạm hết hàng' }}
                                    </span>
                                    <a href="{{ route('store.motorcycles.show', $moto->slug) }}" class="btn btn-sm btn-outline-danger fw-semibold">
                                        Chi tiết & Đặt mua <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $motorcycles->links() }}
        </div>
    @endif
</section>

<!-- Active Promotions -->
<section id="khuyen-mai" class="mb-3">
    <h2 class="h4 fw-bold mb-3"><i class="bi bi-stars text-danger me-2"></i>Chương trình khuyến mãi đang áp dụng</h2>
    <div class="row g-3">
        @forelse($activePromotions as $promo)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger fs-6">Giảm {{ $promo->discount_percent }}%</span>
                            <code class="text-primary fw-bold">{{ $promo->code }}</code>
                        </div>
                        <h3 class="h6 fw-bold">{{ $promo->name }}</h3>
                        <p class="small text-muted mb-2">{{ $promo->description }}</p>
                        <div class="small text-secondary">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ $promo->start_date->format('d/m/Y') }} - {{ $promo->end_date->format('d/m/Y') }}
                            &bull; Áp dụng {{ $promo->motorcycles->count() }} mẫu xe
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light">Hiện chưa có khuyến mãi nào.</div></div>
        @endforelse
    </div>
</section>
@endsection
