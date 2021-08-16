<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('0')->comment('0 is for active/available and 1 is for inactive/not-available!');
            $table->string('is_block')->default('0')->comment('0 for unblock and 1 for block!');
            $table->string('opening_time')->nullable();
            $table->string('closing_time')->nullable();
            $table->string('closed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('0')->comment('0 is for active/available and 1 is for inactive/not-available!');
            $table->string('is_block')->default('0')->comment('0 for unblock and 1 for block!');
            $table->string('opening_time')->nullable();
            $table->string('closing_time')->nullable();
            $table->string('closed_at')->nullable();
        });
    }
}
