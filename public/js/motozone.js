$(function () {
    // Top navigation progress bar & hover link prefetching for instant page transitions
    const $progress = $('<div id="mz-nav-progress"></div>').appendTo('body');
    const prefetched = new Set();

    $(document).on('mouseenter', 'a[href]', function () {
        const href = this.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || this.target === '_blank') {
            return;
        }
        try {
            const url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin || prefetched.has(url.href)) {
                return;
            }
            // Only prefetch safe GET navigation links (skip logout/action endpoints)
            if (url.pathname.includes('logout')) {
                return;
            }
            prefetched.add(url.href);
            const link = document.createElement('link');
            link.rel = 'prefetch';
            link.href = url.href;
            document.head.appendChild(link);
        } catch (e) {
            // Ignore invalid URLs
        }
    });

    $(document).on('click', 'a[href]', function (e) {
        const href = this.getAttribute('href');
        if (href && !href.startsWith('#') && !href.startsWith('javascript:') && this.target !== '_blank' && !e.ctrlKey && !e.metaKey) {
            $progress.css({ opacity: 1, width: '75%' });
        }
    });

    $(document).on('submit', 'form', function (e) {
        if (!e.isDefaultPrevented()) {
            $progress.css({ opacity: 1, width: '80%' });
        }
    });

    // Format VND currency helper
    window.formatVND = function (amount) {
        return new Intl.NumberFormat('vi-VN').format(Math.round(amount || 0)) + ' đ';
    };

    // Confirm delete prompts
    $('.js-confirm-delete').on('submit', function (e) {
        const message = $(this).data('confirm') || 'Bạn có chắc chắn muốn xóa mục này?';
        if (!window.confirm(message)) {
            e.preventDefault();
        }
    });

    // Storefront quick order live total calculation
    const $qtyInput = $('#js-order-qty');
    if ($qtyInput.length) {
        const unitPrice = parseFloat($qtyInput.data('unit-price')) || 0;
        const discountPct = parseFloat($qtyInput.data('discount')) || 0;

        function updateStoreOrderPreview() {
            const qty = Math.max(1, parseInt($qtyInput.val(), 10) || 1);
            const gross = unitPrice * qty;
            const discount = Math.round(gross * discountPct / 100);
            const finalAmount = gross - discount;

            $('#js-preview-gross').text(window.formatVND(gross));
            $('#js-preview-discount').text('-' + window.formatVND(discount));
            $('#js-preview-final').text(window.formatVND(finalAmount));
        }

        $qtyInput.on('input change', updateStoreOrderPreview);
        updateStoreOrderPreview();
    }

    // Motorcycle form: preset image selector preview
    $('#js-preset-image').on('change', function () {
        const val = $(this).val();
        if (val) {
            $('#image_url').val(val);
            $('#js-image-preview').attr('src', val);
        }
    });

    $('#image_url').on('input', function () {
        const val = $(this).val().trim();
        if (val) {
            $('#js-image-preview').attr('src', val);
        }
    });

    // Instant client-side table filter for admin tables
    $('#js-table-filter').on('keyup', function () {
        const keyword = $(this).val().toLowerCase();
        $('.js-filterable-table tbody tr').each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(keyword) > -1);
        });
    });
});
