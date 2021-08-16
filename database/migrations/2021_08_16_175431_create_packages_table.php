<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('product_id')->nullable();
            $table->string('image')->nullable();
            $table->string('pack')->nullable();
            $table->string('scale')->nullable();
            $table->string('mrp')->nullable();
            $table->string('market_price')->default('0');
            $table->string('price')->nullable();
            $table->string('is_available')->nullable();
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
        Schema::dropIfExists('packages');
    }
}
