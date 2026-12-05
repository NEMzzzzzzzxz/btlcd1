@extends('layouts.admin')

@section('title', 'Sửa khách hàng - MotoZone')
@section('page-title', 'Cập nhật khách hàng: ' . $customer->full_name)

@section('content')
<div class="card border-0 shadow-sm rounded-4 col-lg-7">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Họ và tên *</label>
                <input type="text" name="full_name" value="{{ old('full_name', $customer->full_name) }}" class="form-control" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Số điện thoại *</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">CCCD / CMND</label>
                    <input type="text" name="id_card" value="{{ old('id_card', $customer->id_card) }}" class="form-control">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Địa chỉ *</label>
                <input type="text" name="address" value="{{ old('address', $customer->address) }}" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Ghi chú</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes', $customer->notes) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger px-4">Cập nhật</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection
