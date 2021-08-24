<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePilotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pilots', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->string('pin_code')->nullable();
            $table->string('driver_license')->nullable();
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('vehicle_id')->nullable();
            $table->string('status')->default('1')->comment('1 for Active and 0 for Inactive...');
            $table->string('is_approved')->default('0')->comment('0 is for Unapproved and 1 is for Approved!');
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
        Schema::dropIfExists('pilots');
    }
}
