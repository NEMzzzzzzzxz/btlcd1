<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMotorcycleSpecsTable extends Migration
{
    public function up()
    {
        Schema::create('motorcycle_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motorcycle_id')->unique()->constrained('motorcycles')->cascadeOnDelete();
            $table->string('engine_type', 120);
            $table->string('horsepower', 60);
            $table->string('torque', 60);
            $table->string('transmission', 80);
            $table->string('fuel_capacity', 40);
            $table->unsignedSmallInteger('weight_kg')->nullable();
            $table->string('brake_system', 100);
            $table->unsignedSmallInteger('seat_height_mm')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('motorcycle_specs');
    }
}
