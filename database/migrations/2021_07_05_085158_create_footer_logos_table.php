<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFooterLogosTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('footer_logos');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('footer_logos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('footers_id')->unsigned();
            $table->foreign('footers_id')->references('id')->on('footers')->onDelete('cascade')->onUpdate('cascade');
            $table->string('agence')->nullable();
            $table->string('nameLogo')->nullable();
            $table->string('srcLogo')->nullable();
            $table->string('altLogo')->nullable();
            $table->integer('widthLogo')->nullable();
            $table->integer('heightLogo')->nullable();
            $table->string('urlLogo')->nullable();
            $table->timestamps();
        });
    }
}
