@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng - MotoZone')
@section('page-title', 'Quản lý đơn hàng bán xe')

@section('page-actions')
    <a href="{{ route('admin.orders.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Lập đơn hàng mới
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Mã đơn hàng, tên/SĐT khách...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tất cả trạng thái</option>
                    @foreach(\App\Models\Order::statusLabels() as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-dark">Lọc đơn</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng (n–1)</th>
                <th>Chi tiết xe (1–n)</th>
                <th>Bảo hành (1–1)</th>
                <th class="text-end">Tổng tiền</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="fw-bold text-decoration-none">{{ $order->order_code }}</a>
                        <div class="text-muted">{{ $order->order_date->format('d/m/Y H:i') }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $order->customer->full_name }}</div>
                        <div class="text-muted">{{ $order->customer->phone }}</div>
                    </td>
                    <td>
                        @foreach($order->items as $item)
                            <div>{{ $item->motorcycle->name }} <strong>(x{{ $item->quantity }})</strong></div>
                        @endforeach
                    </td>
                    <td>
                        @if($order->warranty)
                            <code>{{ $order->warranty->warranty_code }}</code>
                            <div class="text-muted">{{ $order->warranty->duration_months }} tháng</div>
                        @endif
                    </td>
                    <td class="text-end fw-bold text-danger">{{ number_format($order->final_amount, 0, ',', '.') }} đ</td>
                    <td>
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                @foreach(\App\Models\Order::statusLabels() as $key => $label)
                                    <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary" title="Hóa đơn & Bảo hành"><i class="bi bi-printer"></i></a>
                        @if($order->status === 'cancelled')
                            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="d-inline js-confirm-delete" data-confirm="Xóa vĩnh viễn đơn hàng đã hủy?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $orders->links() }}</div>
</div>
@endsection
