@extends('layouts.admin')

@section('title', $customer->full_name . ' - MotoZone')
@section('page-title', 'Hồ sơ khách hàng: ' . $customer->full_name)

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h2 class="h6 fw-bold mb-3">Thông tin liên hệ</h2>
                <div class="small mb-2"><strong>Họ tên:</strong> {{ $customer->full_name }}</div>
                <div class="small mb-2"><strong>SĐT:</strong> {{ $customer->phone }}</div>
                <div class="small mb-2"><strong>CCCD:</strong> {{ $customer->id_card ?: '-' }}</div>
                <div class="small mb-2"><strong>Email:</strong> {{ $customer->email ?: '-' }}</div>
                <div class="small mb-2"><strong>Địa chỉ:</strong> {{ $customer->address }}</div>
                <div class="small"><strong>Ghi chú:</strong> {{ $customer->notes ?: '-' }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold">Lịch sử đơn hàng (Quan hệ 1–n)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Xe đã mua</th>
                        <th>Bảo hành (1–1)</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($customer->orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="fw-bold">{{ $order->order_code }}</a></td>
                            <td>{{ $order->order_date->format('d/m/Y') }}</td>
                            <td>
                                @foreach($order->items as $item)
                                    <div>{{ $item->motorcycle->name }} (x{{ $item->quantity }})</div>
                                @endforeach
                            </td>
                            <td><code>{{ $order->warranty->warranty_code ?? '-' }}</code></td>
                            <td class="text-end fw-bold text-danger">{{ number_format($order->final_amount, 0, ',', '.') }} đ</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Khách hàng chưa có đơn hàng nào.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
