@extends('layouts.admin')

@section('title', 'Quản lý bảo hành - MotoZone')
@section('page-title', 'Quản lý phiếu bảo hành (Quan hệ 1–1 với Đơn hàng)')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.warranties.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Mã bảo hành hoặc mã đơn hàng...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-dark">Tìm kiếm</button>
                <a href="{{ route('admin.warranties.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
            <tr>
                <th>Mã bảo hành</th>
                <th>Đơn hàng (1–1) & Khách hàng</th>
                <th>Thời hạn</th>
                <th>Chính sách</th>
                <th>Cập nhật trạng thái</th>
            </tr>
            </thead>
            <tbody>
            @forelse($warranties as $warranty)
                <tr>
                    <td><code class="fw-bold">{{ $warranty->warranty_code }}</code></td>
                    <td>
                        <a href="{{ route('admin.orders.show', $warranty->order) }}" class="fw-bold text-decoration-none">
                            {{ $warranty->order->order_code }}
                        </a>
                        <div class="text-muted">{{ $warranty->order->customer->full_name }} ({{ $warranty->order->customer->phone }})</div>
                    </td>
                    <td>
                        <div><strong>{{ $warranty->duration_months }} tháng</strong></div>
                        <div class="text-muted">{{ $warranty->start_date->format('d/m/Y') }} - {{ $warranty->end_date->format('d/m/Y') }}</div>
                    </td>
                    <td>{{ $warranty->policy_notes }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.warranties.update', $warranty) }}" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm w-auto">
                                <option value="active" {{ $warranty->status === 'active' ? 'selected' : '' }}>Hiệu lực</option>
                                <option value="expired" {{ $warranty->status === 'expired' ? 'selected' : '' }}>Hết hạn</option>
                                <option value="void" {{ $warranty->status === 'void' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Lưu</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Chưa có phiếu bảo hành nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $warranties->links() }}</div>
</div>
@endsection
