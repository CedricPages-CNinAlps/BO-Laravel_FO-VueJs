<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->char('visibility',5)->nullable();
            $table->string('name');
            $table->string('urlSEO');
            $table->mediumText('abstract');
            $table->longText('content')->nullable();
            $table->string('img');
            $table->string('alt');
            $table->integer('columncount')->nullable();
            $table->integer('columngap')->nullable();
            $table->timestamps(); // D4 : était $table->date() sans nom de colonne
        });
    }
}
