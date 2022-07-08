<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentsTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contents');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('header_onglets_id')->unsigned();
            $table->foreign('header_onglets_id')->references('id')->on('header_onglets')->onDelete('cascade')->onUpdate('cascade');
            $table->char('visibility',5)->default(null)->nullable();
            $table->string('position');
            $table->string('titre_h2')->nullable();
            $table->longText('content')->nullable();
            $table->timestamps();
        });
    }
}
