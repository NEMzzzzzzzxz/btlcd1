@extends('layouts.admin')

@section('title', 'Quản lý khách hàng - MotoZone')
@section('page-title', 'Quản lý khách hàng (1–n Đơn hàng)')

@section('page-actions')
    <a href="{{ route('admin.customers.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-person-plus me-1"></i> Thêm khách hàng
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Tìm theo họ tên, SĐT, email...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-dark">Tìm kiếm</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
            <tr>
                <th>Họ tên</th>
                <th>Số điện thoại</th>
                <th>CCCD / Email</th>
                <th>Địa chỉ</th>
                <th class="text-center">Số đơn (1–n)</th>
                <th class="text-end">Tổng chi tiêu</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody class="small">
            @forelse($customers as $customer)
                <tr>
                    <td class="fw-bold">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-decoration-none text-dark">
                            {{ $customer->full_name }}
                        </a>
                    </td>
                    <td>{{ $customer->phone }}</td>
                    <td>
                        <div>{{ $customer->id_card ?: '-' }}</div>
                        <div class="text-muted">{{ $customer->email ?: '-' }}</div>
                    </td>
                    <td>{{ $customer->address }}</td>
                    <td class="text-center"><span class="badge bg-primary">{{ $customer->orders_count }}</span></td>
                    <td class="text-end fw-bold text-danger">{{ number_format($customer->orders_sum_final_amount ?? 0, 0, ',', '.') }} đ</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" class="d-inline js-confirm-delete" data-confirm="Xóa khách hàng {{ $customer->full_name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có khách hàng nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $customers->links() }}</div>
</div>
@endsection
