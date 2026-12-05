@extends('layouts.store')

@section('title', $motorcycle->name . ' - MotoZone')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('store.home') }}">Cửa hàng</a></li>
        <li class="breadcrumb-item"><a href="{{ route('store.home', ['category_id' => $motorcycle->category_id]) }}">{{ $motorcycle->category->name }}</a></li>
        <li class="breadcrumb-item active">{{ $motorcycle->name }}</li>
    </ol>
</nav>

<div class="row g-4">
    <!-- Left Column: Image + 1-1 Technical Specs -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <img src="{{ asset(ltrim($motorcycle->image_url ?: 'images/motorcycles/scooter.svg', '/')) }}"
                 alt="{{ $motorcycle->name }}" class="w-100" style="max-height: 390px; object-fit: cover;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-dark">{{ $motorcycle->brand->name }} ({{ $motorcycle->brand->country }})</span>
                    <span class="badge bg-primary">{{ $motorcycle->category->name }}</span>
                    <span class="badge bg-secondary">Mã: {{ $motorcycle->model_code }}</span>
                    <span class="badge bg-info text-dark">Màu: {{ $motorcycle->color }}</span>
                </div>
                <h1 class="h3 fw-bold mb-2">{{ $motorcycle->name }}</h1>
                <p class="text-secondary mb-0">{{ $motorcycle->description }}</p>
            </div>
        </div>

        <!-- 1-1 Relationship: MotorcycleSpec -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-gear-wide-connected text-danger me-2"></i>Thông số kỹ thuật chi tiết</h2>
            </div>
            <div class="card-body p-0">
                @if($motorcycle->spec)
                    <table class="table mb-0">
                        <tbody>
                        <tr class="mz-spec-row"><th class="ps-4 w-40">Động cơ</th><td>{{ $motorcycle->spec->engine_type }} ({{ $motorcycle->engine_cc }} cc)</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Công suất tối đa</th><td>{{ $motorcycle->spec->horsepower }}</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Mô-men xoắn cực đại</th><td>{{ $motorcycle->spec->torque }}</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Hộp số</th><td>{{ $motorcycle->spec->transmission }}</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Dung tích bình xăng / Pin</th><td>{{ $motorcycle->spec->fuel_capacity }}</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Hệ thống phanh</th><td>{{ $motorcycle->spec->brake_system }}</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Trọng lượng bản thân</th><td>{{ $motorcycle->spec->weight_kg ? $motorcycle->spec->weight_kg . ' kg' : 'Đang cập nhật' }}</td></tr>
                        <tr class="mz-spec-row"><th class="ps-4">Chiều cao yên</th><td>{{ $motorcycle->spec->seat_height_mm ? $motorcycle->spec->seat_height_mm . ' mm' : 'Đang cập nhật' }}</td></tr>
                        </tbody>
                    </table>
                @else
                    <div class="p-4 text-muted">Thông số kỹ thuật đang được cập nhật.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Price + n-n Promotions + Quick Order Form -->
    <div class="col-lg-5">
        @php
            $discount = $motorcycle->best_discount_percent;
            $finalPrice = $motorcycle->discounted_price;
            $activePromos = $motorcycle->activePromotions();
        @endphp
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="small text-muted">Giá bán đề xuất</div>
                <div class="d-flex align-items-baseline gap-2 mb-2">
                    <span class="display-6 fw-bold text-danger">{{ number_format($finalPrice, 0, ',', '.') }} đ</span>
                    @if($discount > 0)
                        <span class="text-muted text-decoration-line-through">{{ number_format($motorcycle->price, 0, ',', '.') }} đ</span>
                    @endif
                </div>
                <div class="mb-3">
                    <span class="badge {{ $motorcycle->stock > 0 ? 'bg-success' : 'bg-secondary' }}">
                        {{ $motorcycle->stock > 0 ? "Sẵn kho {$motorcycle->stock} chiếc" : 'Tạm hết hàng' }}
                    </span>
                </div>

                @if($activePromos->isNotEmpty())
                    <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3 mb-3">
                        <div class="fw-bold text-danger small mb-1"><i class="bi bi-gift-fill me-1"></i> Khuyến mãi áp dụng (n–n):</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach($activePromos as $promo)
                                <li>
                                    <strong>{{ $promo->name }}</strong> (-{{ $promo->discount_percent }}%)
                                    @if($promo->pivot->note)
                                        <span class="text-muted"> — {{ $promo->pivot->note }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <hr>
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-cart-check text-danger me-2"></i>Đặt mua xe trực tuyến</h2>

                @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('store.motorcycles.order', $motorcycle->slug) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Họ và tên *</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" required placeholder="Nguyễn Văn A">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Số điện thoại *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="0909xxxxxx">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="email@example.com">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Địa chỉ nhận xe *</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control" required placeholder="Số nhà, đường, quận/huyện, tỉnh/TP">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Số lượng *</label>
                            <input type="number" id="js-order-qty" name="quantity" value="{{ old('quantity', 1) }}"
                                   min="1" max="{{ max(1, $motorcycle->stock) }}"
                                   data-unit-price="{{ $motorcycle->price }}"
                                   data-discount="{{ $discount }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Hình thức thanh toán</label>
                            <select name="payment_method" class="form-select">
                                <option value="cash">Tiền mặt tại showroom</option>
                                <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                <option value="installment">Trả góp 0%</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ghi chú</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Yêu cầu giao xe hoặc tư vấn thêm...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 small">
                        <div class="d-flex justify-content-between"><span>Tạm tính:</span><span id="js-preview-gross">0 đ</span></div>
                        <div class="d-flex justify-content-between text-success"><span>Giảm giá khuyến mãi:</span><span id="js-preview-discount">0 đ</span></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold fs-6"><span>Thành tiền dự kiến:</span><span id="js-preview-final" class="text-danger">0 đ</span></div>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-semibold py-2" {{ $motorcycle->stock <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-bag-check me-1"></i>
                        {{ $motorcycle->stock > 0 ? 'Xác nhận đặt mua xe' : 'Hiện đang hết hàng' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@if($relatedMotorcycles->isNotEmpty())
<section class="mt-4">
    <h2 class="h5 fw-bold mb-3">Mẫu xe tương tự</h2>
    <div class="row g-3">
        @foreach($relatedMotorcycles as $related)
            <div class="col-md-4">
                <div class="card mz-card h-100">
                    <img src="{{ asset(ltrim($related->image_url ?: 'images/motorcycles/scooter.svg', '/')) }}" class="mz-moto-img" style="height:160px;" alt="{{ $related->name }}">
                    <div class="card-body">
                        <div class="small text-muted">{{ $related->brand->name }}</div>
                        <h3 class="h6 fw-bold">{{ $related->name }}</h3>
                        <div class="text-danger fw-bold mb-2">{{ number_format($related->discounted_price, 0, ',', '.') }} đ</div>
                        <a href="{{ route('store.motorcycles.show', $related->slug) }}" class="btn btn-sm btn-outline-danger">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
