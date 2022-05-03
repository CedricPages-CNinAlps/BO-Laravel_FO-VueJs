<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJumbotronsTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jumbotrons');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jumbotrons', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('header_onglets_id')->unsigned();
            $table->foreign('header_onglets_id')->references('id')->on('header_onglets')->onDelete('cascade')->onUpdate('cascade');
            $table->string('title', 90);
            $table->text('content')->nullable();
            $table->string('img', 255);
            $table->string('alt', 255);
            $table->timestamps();
        });
    }
}
