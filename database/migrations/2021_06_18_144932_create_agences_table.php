<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agences', function (Blueprint $table) {
            $table->id();
            $table->string('name',45);
            $table->string('localisation',255);
            $table->float('latitude',27,25);
            $table->float('longitude',27,25);
            $table->string('logo',255);
            $table->string('alt',90);
            $table->string('address',255);
            $table->integer('postal_code');
            $table->string('city',255);
            $table->string('country',90);
            $table->string('hours_week',45);
            $table->string('hours_end_week',45);
            $table->string('hours_weekend',45);
            $table->string('phone',45);
            $table->string('mail',45);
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
        Schema::dropIfExists('agences');
    }
}
