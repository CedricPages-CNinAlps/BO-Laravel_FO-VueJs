<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactsSaveTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contact_saves', function (Blueprint $table) {
            $table->id();
            $table->string('company',256);
            $table->string('gender',12);
            $table->string('firstname',256);
            $table->string('lastname',256);
            $table->string('email',500);
            $table->string('mobilePhone',50);
            $table->string('agences',256);
            $table->string('service',256)->nullable();
            $table->mediumText('affirmation')->nullable();
            $table->mediumText('subject')->nullable();
            $table->longText('filename')->nullable();
            $table->longText('message');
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
        Schema::dropIfExists('contacts_save');
    }
}
