<?php $__env->startSection('title', 'Sơ đồ cơ sở dữ liệu (ERD) - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Sơ đồ quan hệ cơ sở dữ liệu (1–1, 1–n, n–1, n–n)'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="alert alert-info mb-4">
            <strong>Kiến trúc Database MotoZone (Laravel 8):</strong> Gồm 10 thực thể/bảng chính thức đáp ứng đầy đủ 4 loại quan hệ <code>1–1</code>, <code>1–n</code>, <code>n–1</code>, <code>n–n</code>.
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-3 p-3 h-100 bg-light">
                    <span class="badge bg-primary mb-2">Quan hệ 1 – 1</span>
                    <ul class="small mb-0 ps-3">
                        <li><code>motorcycles</code> &harr; <code>motorcycle_specs</code> (<code>hasOne</code> / <code>belongsTo</code>, khóa ngoại <code>motorcycle_id</code> UNIQUE)</li>
                        <li><code>orders</code> &harr; <code>warranties</code> (<code>hasOne</code> / <code>belongsTo</code>, khóa ngoại <code>order_id</code> UNIQUE)</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-3 p-3 h-100 bg-light">
                    <span class="badge bg-success mb-2">Quan hệ 1 – n</span>
                    <ul class="small mb-0 ps-3">
                        <li><code>brands</code> (1) &rarr; <code>motorcycles</code> (n)</li>
                        <li><code>categories</code> (1) &rarr; <code>motorcycles</code> (n)</li>
                        <li><code>customers</code> (1) &rarr; <code>orders</code> (n)</li>
                        <li><code>orders</code> (1) &rarr; <code>order_items</code> (n)</li>
                        <li><code>users</code> (1) &rarr; <code>orders</code> (n)</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-3 p-3 h-100 bg-light">
                    <span class="badge bg-warning text-dark mb-2">Quan hệ n – 1</span>
                    <ul class="small mb-0 ps-3">
                        <li><code>motorcycles</code> (n) &rarr; <code>brands</code> (1)</li>
                        <li><code>motorcycles</code> (n) &rarr; <code>categories</code> (1)</li>
                        <li><code>orders</code> (n) &rarr; <code>customers</code> (1)</li>
                        <li><code>order_items</code> (n) &rarr; <code>orders</code> (1) &amp; <code>motorcycles</code> (1)</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-3 p-3 h-100 bg-light">
                    <span class="badge bg-danger mb-2">Quan hệ n – n</span>
                    <ul class="small mb-0 ps-3">
                        <li><code>motorcycles</code> (n) &harr; <code>promotions</code> (n) thông qua bảng trung gian <code>motorcycle_promotion</code> (<code>belongsToMany</code>)</li>
                    </ul>
                </div>
            </div>
        </div>

        <h2 class="h6 fw-bold mb-3">Sơ đồ ERD trực quan</h2>
        <div class="mermaid bg-white border rounded-3 p-3 text-center">
erDiagram
    BRANDS ||--o{ MOTORCYCLES : "1-n"
    CATEGORIES ||--o{ MOTORCYCLES : "1-n"
    MOTORCYCLES ||--|| MOTORCYCLE_SPECS : "1-1"
    MOTORCYCLES }o--o{ PROMOTIONS : "n-n (motorcycle_promotion)"
    CUSTOMERS ||--o{ ORDERS : "1-n"
    USERS ||--o{ ORDERS : "1-n"
    ORDERS ||--|{ ORDER_ITEMS : "1-n"
    MOTORCYCLES ||--o{ ORDER_ITEMS : "1-n"
    ORDERS ||--|| WARRANTIES : "1-1"

    BRANDS {
        bigint id PK
        string name
        string slug
        string country
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
        string icon
    }
    MOTORCYCLES {
        bigint id PK
        bigint brand_id FK
        bigint category_id FK
        string name
        string model_code
        decimal price
        int stock
    }
    MOTORCYCLE_SPECS {
        bigint id PK
        bigint motorcycle_id UK
        string engine_type
        string horsepower
        string torque
        string transmission
    }
    PROMOTIONS {
        bigint id PK
        string name
        string code
        int discount_percent
        date start_date
        date end_date
    }
    CUSTOMERS {
        bigint id PK
        string full_name
        string phone
        string email
        string address
    }
    ORDERS {
        bigint id PK
        string order_code
        bigint customer_id FK
        bigint user_id FK
        decimal final_amount
        string status
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint motorcycle_id FK
        int quantity
        decimal subtotal
    }
    WARRANTIES {
        bigint id PK
        bigint order_id UK
        string warranty_code
        int duration_months
        string status
    }
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('vendor/mermaid/mermaid.min.js')); ?>"></script>
<script>
    mermaid.initialize({ startOnLoad: true, theme: 'default' });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\erd.blade.php ENDPATH**/ ?>