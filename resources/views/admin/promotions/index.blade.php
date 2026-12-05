@extends('layouts.admin')

@section('title', 'Quản lý khuyến mãi - MotoZone')
@section('page-title', 'Quản lý khuyến mãi (Quan hệ n–n)')

@section('page-actions')
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tạo khuyến mãi
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
            <tr>
                <th>Mã</th>
                <th>Tên chương trình</th>
                <th class="text-center">Giảm (%)</th>
                <th>Thời gian</th>
                <th class="text-center">Số xe áp dụng (n–n)</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody class="small">
            @forelse($promotions as $promo)
                <tr>
                    <td><code class="fw-bold">{{ $promo->code }}</code></td>
                    <td>
                        <div class="fw-bold">{{ $promo->name }}</div>
                        <div class="text-muted">{{ $promo->description }}</div>
                    </td>
                    <td class="text-center"><span class="badge bg-danger">-{{ $promo->discount_percent }}%</span></td>
                    <td>{{ $promo->start_date->format('d/m/Y') }} - {{ $promo->end_date->format('d/m/Y') }}</td>
                    <td class="text-center"><span class="badge bg-primary">{{ $promo->motorcycles_count }}</span></td>
                    <td>
                        <span class="badge {{ $promo->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $promo->is_active ? 'Đang bật' : 'Tạm tắt' }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}" class="d-inline js-confirm-delete" data-confirm="Xóa khuyến mãi {{ $promo->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có khuyến mãi nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $promotions->links() }}</div>
</div>
@endsection
