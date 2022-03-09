<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFooterNetworksTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('footer_networks');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('footer_networks', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('footers_id')->unsigned();
            $table->foreign('footers_id')->references('id')->on('footers')->onDelete('cascade')->onUpdate('cascade');
            $table->string('nameNetwork')->nullable();
            $table->string('srcNetwork')->nullable();
            $table->string('altNetwork')->nullable();
            $table->string('urlNetwork')->nullable();
            $table->timestamps();
        });
    }
}
