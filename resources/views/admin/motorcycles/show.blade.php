@extends('layouts.admin')

@section('title', $motorcycle->name . ' - Chi tiết xe')
@section('page-title', 'Chi tiết mẫu xe: ' . $motorcycle->name)

@section('page-actions')
    <a href="{{ route('admin.motorcycles.edit', $motorcycle) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-pencil me-1"></i> Sửa mẫu xe
    </a>
    <a href="{{ route('store.motorcycles.show', $motorcycle->slug) }}" target="_blank" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i> Xem trên cửa hàng
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <img src="{{ asset(ltrim($motorcycle->image_url ?: 'images/motorcycles/scooter.svg', '/')) }}"
                 alt="{{ $motorcycle->name }}" class="w-100" style="height: 260px; object-fit: cover;">
            <div class="card-body">
                <h2 class="h5 fw-bold">{{ $motorcycle->name }}</h2>
                <p class="small text-muted">{{ $motorcycle->description }}</p>
                <div class="d-flex justify-content-between py-1 border-top small"><span>Hãng (n–1):</span><strong>{{ $motorcycle->brand->name }}</strong></div>
                <div class="d-flex justify-content-between py-1 border-top small"><span>Loại (n–1):</span><strong>{{ $motorcycle->category->name }}</strong></div>
                <div class="d-flex justify-content-between py-1 border-top small"><span>Giá niêm yết:</span><strong class="text-danger">{{ number_format($motorcycle->price, 0, ',', '.') }} đ</strong></div>
                <div class="d-flex justify-content-between py-1 border-top small"><span>Tồn kho:</span><strong>{{ $motorcycle->stock }} chiếc</strong></div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white fw-bold">Thông số kỹ thuật (1–1)</div>
            <div class="card-body p-0">
                @if($motorcycle->spec)
                    <table class="table mb-0 small">
                        <tr><th class="ps-3 w-40">Động cơ</th><td>{{ $motorcycle->spec->engine_type }} ({{ $motorcycle->engine_cc }}cc)</td></tr>
                        <tr><th class="ps-3">Công suất</th><td>{{ $motorcycle->spec->horsepower }}</td></tr>
                        <tr><th class="ps-3">Mô-men xoắn</th><td>{{ $motorcycle->spec->torque }}</td></tr>
                        <tr><th class="ps-3">Hộp số</th><td>{{ $motorcycle->spec->transmission }}</td></tr>
                        <tr><th class="ps-3">Nhiên liệu / Pin</th><td>{{ $motorcycle->spec->fuel_capacity }}</td></tr>
                        <tr><th class="ps-3">Phanh</th><td>{{ $motorcycle->spec->brake_system }}</td></tr>
                    </table>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold">Khuyến mãi áp dụng (n–n)</div>
            <div class="card-body">
                @forelse($motorcycle->promotions as $promo)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                        <div>
                            <strong>{{ $promo->name }}</strong> (<code>{{ $promo->code }}</code>)
                            @if($promo->pivot->note)
                                <div class="text-muted">Ghi chú: {{ $promo->pivot->note }}</div>
                            @endif
                        </div>
                        <span class="badge bg-danger">-{{ $promo->discount_percent }}%</span>
                    </div>
                @empty
                    <div class="text-muted small">Chưa gắn khuyến mãi nào.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
