<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLimitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('limits', function (Blueprint $table) {
            $table->id();
            $table->char('visibility',5)->default(null)->nullable();
            $table->string('name',256)->nullable();
            $table->integer('limitvalue')->nullable();
            $table->string('category',256)->nullable();
            $table->string('alt',256)->nullable();
            $table->string('img',256)->nullable();
            $table->mediumText('linkshop')->nullable();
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
        Schema::dropIfExists('limits');
    }
}
