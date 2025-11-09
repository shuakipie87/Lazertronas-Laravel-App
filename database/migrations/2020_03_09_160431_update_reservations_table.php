<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');

            $table->timestamps();
        });
        Schema::table('calendars_reservations', function (Blueprint $table) {
            $table->tinyInteger('players')->nullable();
            $table->tinyInteger('payment_id')->nullable();

        });

        Schema::table('gifts', function (Blueprint $table) {

            $table->tinyInteger('payment_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
        Schema::table('calendars_reservations', function (Blueprint $table) {

            $table->drop('players');
            $table->drop('payment_id');

        });
        Schema::table('gifts', function (Blueprint $table) {

            $table->drop('payment_id');

        });
    }
}
