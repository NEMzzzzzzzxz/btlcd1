<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantiesTable extends Migration
{
    public function up()
    {
        Schema::create('warranties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->string('warranty_code', 40)->unique();
            $table->unsignedSmallInteger('duration_months')->default(24);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('policy_notes')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('warranties');
    }
}
