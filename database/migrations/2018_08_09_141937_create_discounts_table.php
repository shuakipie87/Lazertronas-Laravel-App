<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->increments('id');

            $table->string('code')->nullable();
            $table->integer('size')->nullable();
            $table->text('weekdays')->nullable();
            $table->integer('count_max')->default(0);
            $table->integer('count_now')->default(0);
            $table->smallInteger('status')->default(0);
            $table->date('active_from')->nullable();
            $table->date('active_to')->nullable();
            $table->smallInteger('type')->default(0);

            $table->timestamps();
        });
        Schema::create('gifts', function (Blueprint $table) {
            $table->increments('id');

            $table->smallInteger('status')->default(0);
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('comment')->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->smallInteger('invoice')->default(0);
            $table->integer('gifts_info_id')->nullable();
            $table->integer('discount_id')->nullable();
            $table->smallInteger('template')->default(0);

            $table->timestamps();
        });
        Schema::create('gifts_infos', function (Blueprint $table) {
            $table->increments('id');

            $table->string('name')->nullable();
            $table->integer('price')->nullable();
            $table->text('body')->nullable();
            $table->smallInteger('is_super')->default(0);
            $table->integer('priority')->nullable();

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
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('gifts');
        Schema::dropIfExists('gifts_infos');
    }
}
