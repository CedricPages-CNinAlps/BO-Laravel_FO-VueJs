<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivitiesTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activities');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->char('visibility',5)->nullable();
            $table->string('name', 255);
            $table->longText('description');
            $table->string('img');
            $table->string('alt');
            $table->string('homeName', 255)->nullable();
            $table->string('homeImg')->nullable();
            $table->string('homeAlt')->nullable();
            $table->timestamps();
        });
    }
}
