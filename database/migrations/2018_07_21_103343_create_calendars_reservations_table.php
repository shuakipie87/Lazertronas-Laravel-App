<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalendarsReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calendars_reservations', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('calendar_id');
            $table->date('data')->nullable();
            $table->time('time_from')->nullable();
            $table->time('time_to')->nullable();
            $table->smallInteger('status')->default(0);

            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('comment')->nullable();
            $table->string('discount')->nullable();
            $table->integer('discount_size')->nullable();

            $table->decimal('total', 10, 2)->nullable();
            $table->timestamp('cancel_data')->nullable();
            $table->string('cancel_comment')->nullable();

            $table->smallInteger('invoice')->default(0);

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
        Schema::dropIfExists('calendars_rezervations');
    }
}
