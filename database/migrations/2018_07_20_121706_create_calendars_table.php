<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalendarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calendars', function (Blueprint $table) {
            $table->increments('id');

            $table->smallInteger('city')->nullable();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('address')->nullable();

            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            $table->text('body')->nullable();
            $table->integer('priority')->default(0);

            $table->integer('players_fee')->nullable();
            $table->text('extra_text')->nullable();
            $table->smallInteger('time_for_cleanup')->default(0);
            $table->text('sms_text')->nullable();


            $table->timestamps();
        });

        Schema::create('calendars_prices', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('calendar_id');
            $table->date('data')->nullable();
            $table->time('time')->nullable();
            $table->integer('price')->default(0);
            $table->string('comment')->nullable();
            $table->integer('item_time')->nullable();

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
        Schema::dropIfExists('calendars');
        Schema::dropIfExists('calendars_prices');
    }
}
