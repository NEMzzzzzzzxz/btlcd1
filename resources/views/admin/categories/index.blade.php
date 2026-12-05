@extends('layouts.admin')

@section('title', 'Quản lý loại xe - MotoZone')
@section('page-title', 'Quản lý loại xe (Categories)')

@section('page-actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Thêm loại xe
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tên loại xe</th>
                <th>Mô tả</th>
                <th class="text-center">Số mẫu xe (1–n)</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td class="fw-bold"><i class="bi {{ $category->icon ?: 'bi-bicycle' }} me-2 text-danger"></i>{{ $category->name }}</td>
                    <td class="small text-muted">{{ $category->description }}</td>
                    <td class="text-center"><span class="badge bg-primary">{{ $category->motorcycles_count }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline js-confirm-delete" data-confirm="Xóa loại xe {{ $category->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Chưa có loại xe nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $categories->links() }}</div>
</div>
@endsection
