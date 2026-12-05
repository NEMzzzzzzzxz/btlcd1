@extends('layouts.admin')

@section('title', 'Sửa loại xe - MotoZone')
@section('page-title', 'Cập nhật loại xe: ' . $category->name)

@section('content')
<div class="card border-0 shadow-sm rounded-4 col-lg-7">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Tên loại xe *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Bootstrap Icon class</label>
                <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger px-4">Cập nhật</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
