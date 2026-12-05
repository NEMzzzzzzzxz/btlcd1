@extends('layouts.admin')

@section('title', 'Thêm hãng xe - MotoZone')
@section('page-title', 'Thêm hãng xe mới')

@section('content')
<div class="card border-0 shadow-sm rounded-4 col-lg-7">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.brands.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Tên hãng xe *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required placeholder="VD: Ducati, BMW Motorrad...">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Quốc gia *</label>
                <input type="text" name="country" value="{{ old('country') }}" class="form-control" required placeholder="VD: Nhật Bản, Ý, Đức">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Website</label>
                <input type="url" name="website" value="{{ old('website') }}" class="form-control" placeholder="https://...">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger px-4">Lưu hãng xe</button>
                <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
