@extends('layouts.admin')

@section('title', 'Quản lý xe máy - MotoZone')
@section('page-title', 'Quản lý xe máy & Thông số kỹ thuật')

@section('page-actions')
    <a href="{{ route('admin.motorcycles.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Thêm mẫu xe mới
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.motorcycles.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Tìm theo tên xe hoặc mã xe...">
            </div>
            <div class="col-md-3">
                <select name="brand_id" class="form-select form-select-sm">
                    <option value="">Tất cả hãng</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Tất cả loại xe</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Lọc</button>
                <a href="{{ route('admin.motorcycles.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
            <tr>
                <th>Xe máy</th>
                <th>Hãng / Loại (n–1)</th>
                <th>Thông số (1–1)</th>
                <th class="text-end">Giá bán</th>
                <th class="text-center">Tồn kho</th>
                <th>Khuyến mãi (n–n)</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody class="small">
            @forelse($motorcycles as $moto)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ asset(ltrim($moto->image_url ?: 'images/motorcycles/scooter.svg', '/')) }}"
                                 alt="{{ $moto->name }}" class="rounded" style="width: 56px; height: 40px; object-fit: cover;">
                            <div>
                                <a href="{{ route('admin.motorcycles.show', $moto) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $moto->name }}
                                </a>
                                <div class="text-muted">{{ $moto->model_code }} &bull; {{ $moto->color }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-dark">{{ $moto->brand->name }}</span>
                        <div class="text-muted mt-1">{{ $moto->category->name }}</div>
                    </td>
                    <td>
                        @if($moto->spec)
                            <div>{{ $moto->engine_cc }}cc &bull; {{ $moto->spec->horsepower }}</div>
                            <div class="text-muted">{{ $moto->spec->transmission }}</div>
                        @else
                            <span class="text-muted">Chưa có</span>
                        @endif
                    </td>
                    <td class="text-end fw-bold text-danger">
                        {{ number_format($moto->price, 0, ',', '.') }} đ
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $moto->stock > 3 ? 'bg-success' : ($moto->stock > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                            {{ $moto->stock }}
                        </span>
                    </td>
                    <td>
                        @forelse($moto->promotions as $promo)
                            <span class="badge bg-danger-subtle text-danger">{{ $promo->code }} (-{{ $promo->discount_percent }}%)</span>
                        @empty
                            <span class="text-muted">Không</span>
                        @endforelse
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.motorcycles.show', $moto) }}" class="btn btn-sm btn-outline-secondary" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.motorcycles.edit', $moto) }}" class="btn btn-sm btn-outline-primary" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.motorcycles.destroy', $moto) }}" class="d-inline js-confirm-delete" data-confirm="Xóa xe {{ $moto->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Không có mẫu xe nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $motorcycles->links() }}</div>
</div>
@endsection
