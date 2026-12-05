@extends('layouts.admin')

@section('title', 'Quản lý hãng xe - MotoZone')
@section('page-title', 'Quản lý hãng xe (Brands)')

@section('page-actions')
    <a href="{{ route('admin.brands.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Thêm hãng xe
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Danh sách hãng sản xuất</span>
        <input type="text" id="js-table-filter" class="form-control form-control-sm w-auto" placeholder="Lọc nhanh...">
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-filterable-table">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tên hãng</th>
                <th>Quốc gia</th>
                <th>Website</th>
                <th class="text-center">Số mẫu xe (1–n)</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            @forelse($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td class="fw-bold">{{ $brand->name }}</td>
                    <td>{{ $brand->country }}</td>
                    <td>
                        @if($brand->website)
                            <a href="{{ $brand->website }}" target="_blank" class="small">{{ $brand->website }}</a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-center"><span class="badge bg-primary">{{ $brand->motorcycles_count }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="d-inline js-confirm-delete" data-confirm="Xóa hãng xe {{ $brand->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có hãng xe nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $brands->links() }}</div>
</div>
@endsection
