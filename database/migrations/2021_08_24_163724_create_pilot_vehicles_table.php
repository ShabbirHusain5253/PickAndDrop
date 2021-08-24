<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePilotVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pilot_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_no')->nullable();
            $table->string('vehicle_name')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('colour')->nullable();
            $table->string('image')->nullable();
            $table->string('rc')->nullable();
            $table->string('insurance_policy')->nullable();
            $table->string('pilot_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pilot_vehicles');
    }
}
