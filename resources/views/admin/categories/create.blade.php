@extends('layouts.admin')

@section('title', 'Thêm loại xe - MotoZone')
@section('page-title', 'Thêm loại xe mới')

@section('content')
<div class="card border-0 shadow-sm rounded-4 col-lg-7">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Tên loại xe *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required placeholder="VD: Xe Adventure / Touring">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Bootstrap Icon class</label>
                <input type="text" name="icon" value="{{ old('icon', 'bi-bicycle') }}" class="form-control" placeholder="bi-bicycle">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger px-4">Lưu loại xe</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
