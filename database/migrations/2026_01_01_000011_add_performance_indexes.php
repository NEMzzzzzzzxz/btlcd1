<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexes extends Migration
{
    public function up()
    {
        Schema::table('motorcycles', function (Blueprint $table) {
            $table->index(['status', 'is_featured'], 'idx_moto_status_featured');
            $table->index('price', 'idx_moto_price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['status', 'order_date'], 'idx_orders_status_date');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->index(['is_active', 'start_date', 'end_date'], 'idx_promo_active_dates');
        });
    }

    public function down()
    {
        Schema::table('motorcycles', function (Blueprint $table) {
            $table->dropIndex('idx_moto_status_featured');
            $table->dropIndex('idx_moto_price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_status_date');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropIndex('idx_promo_active_dates');
        });
    }
}
