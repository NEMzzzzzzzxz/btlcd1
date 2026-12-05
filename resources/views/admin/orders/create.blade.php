@extends('layouts.admin')

@section('title', 'Lập đơn hàng mới - MotoZone')
@section('page-title', 'Lập đơn hàng bán xe tại quầy')

@section('content')
<form method="POST" action="{{ route('admin.orders.store') }}" id="js-order-form">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-cart-plus text-danger me-2"></i>Danh sách xe trong đơn (1–n OrderItems)</span>
                    <button type="button" id="js-add-item-row" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-plus-lg me-1"></i> Thêm dòng xe
                    </button>
                </div>
                <div class="card-body" id="js-items-container">
                    <div class="row g-2 align-items-end border rounded-3 p-3 mb-3 js-order-item-row">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Chọn mẫu xe *</label>
                            <select name="items[0][motorcycle_id]" class="form-select form-select-sm js-moto-select" required>
                                <option value="">-- Chọn xe máy --</option>
                                @foreach($motorcycles as $moto)
                                    <option value="{{ $moto->id }}"
                                            data-price="{{ $moto->price }}"
                                            data-discount="{{ $moto->best_discount_percent }}"
                                            data-stock="{{ $moto->stock }}">
                                        {{ $moto->name }} (Tồn: {{ $moto->stock }}, Giá: {{ number_format($moto->price, 0, ',', '.') }} đ{{ $moto->best_discount_percent ? ', -' . $moto->best_discount_percent . '%' : '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Số lượng *</label>
                            <input type="number" name="items[0][quantity]" value="1" min="1" class="form-control form-control-sm js-qty-input" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Số khung</label>
                            <input type="text" name="items[0][frame_number]" class="form-control form-control-sm" placeholder="RLH...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Số máy</label>
                            <input type="text" name="items[0][engine_number]" class="form-control form-control-sm" placeholder="KF42...">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary js-remove-row" disabled>
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 fw-bold">Thông tin thanh toán & Bảo hành (1–1)</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Khách hàng (n–1) *</label>
                        <select name="customer_id" class="form-select" required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->full_name }} ({{ $customer->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Thanh toán *</label>
                            <select name="payment_method" class="form-select">
                                <option value="cash">Tiền mặt</option>
                                <option value="bank_transfer">Chuyển khoản</option>
                                <option value="installment">Trả góp 0%</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Trạng thái *</label>
                            <select name="status" class="form-select">
                                <option value="completed">Hoàn thành</option>
                                <option value="confirmed">Đã xác nhận</option>
                                <option value="pending">Chờ xác nhận</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Thời hạn bảo hành (tháng) *</label>
                        <input type="number" name="warranty_months" value="24" min="6" max="60" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ghi chú đơn hàng</label>
                        <textarea name="notes" rows="2" class="form-control"></textarea>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 small">
                        <div class="d-flex justify-content-between"><span>Tổng tiền hàng:</span><span id="js-pos-gross">0 đ</span></div>
                        <div class="d-flex justify-content-between text-success"><span>Khuyến mãi (n–n):</span><span id="js-pos-discount">0 đ</span></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold fs-6"><span>Khách phải trả:</span><span id="js-pos-final" class="text-danger">0 đ</span></div>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2">
                        <i class="bi bi-check2-circle me-1"></i> Xuất hóa đơn & Cấp bảo hành
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(function () {
    let rowIndex = 1;

    function recalcPosTotals() {
        let gross = 0;
        let discount = 0;

        $('.js-order-item-row').each(function () {
            const $opt = $(this).find('.js-moto-select option:selected');
            const price = parseFloat($opt.data('price')) || 0;
            const discPct = parseFloat($opt.data('discount')) || 0;
            const qty = Math.max(1, parseInt($(this).find('.js-qty-input').val(), 10) || 1);

            const lineGross = price * qty;
            const lineDisc = Math.round(lineGross * discPct / 100);
            gross += lineGross;
            discount += lineDisc;
        });

        $('#js-pos-gross').text(window.formatVND(gross));
        $('#js-pos-discount').text('-' + window.formatVND(discount));
        $('#js-pos-final').text(window.formatVND(gross - discount));
    }

    $('#js-add-item-row').on('click', function () {
        const $first = $('.js-order-item-row').first().clone();
        $first.find('select, input').each(function () {
            const name = $(this).attr('name');
            if (name) {
                $(this).attr('name', name.replace(/\[\d+\]/, '[' + rowIndex + ']'));
            }
            if ($(this).is('select')) {
                $(this).val('');
            } else if ($(this).hasClass('js-qty-input')) {
                $(this).val(1);
            } else {
                $(this).val('');
            }
        });
        $first.find('.js-remove-row').prop('disabled', false);
        $('#js-items-container').append($first);
        rowIndex++;
        recalcPosTotals();
    });

    $(document).on('click', '.js-remove-row', function () {
        if ($('.js-order-item-row').length > 1) {
            $(this).closest('.js-order-item-row').remove();
            recalcPosTotals();
        }
    });

    $(document).on('change input', '.js-moto-select, .js-qty-input', recalcPosTotals);
});
</script>
@endpush
