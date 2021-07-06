<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFooterLogosTable extends Migration
{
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
            $table->foreign('footers_id')->references('id')->on('footers')->onDelete('cascade');;
            $table->string('name-logo')->nullable();
            $table->string('src-logo')->nullable();
            $table->string('alt-logo')->nullable();
            $table->integer('width-logo')->nullable();
            $table->integer('height-logo')->nullable();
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
        Schema::dropIfExists('footer_logos');
    }
}
