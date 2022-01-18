<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFootersTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('footers');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('footers', function (Blueprint $table) {
            $table->id();
            $table->string('item');
            $table->longtext('content')->nullable();
            $table->string('champs_1')->nullable();
            $table->string('champs_2')->nullable();
            $table->string('champs_3')->nullable();
            $table->string('champs_4')->nullable();
            $table->string('champs_5')->nullable();
            $table->string('champs_6')->nullable();
            $table->string('champs_7')->nullable();
            $table->string('champs_8')->nullable();
            $table->string('champs_9')->nullable();
            $table->string('champs_10')->nullable();
            $table->string('champs_11')->nullable();
            $table->string('champs_12')->nullable();
            $table->timestamps();
        });
    }
}
