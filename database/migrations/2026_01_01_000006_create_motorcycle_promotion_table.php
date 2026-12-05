<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMotorcyclePromotionTable extends Migration
{
    public function up()
    {
        Schema::create('motorcycle_promotion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motorcycle_id')->constrained('motorcycles')->cascadeOnDelete();
            $table->foreignId('promotion_id')->constrained('promotions')->cascadeOnDelete();
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['motorcycle_id', 'promotion_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('motorcycle_promotion');
    }
}
