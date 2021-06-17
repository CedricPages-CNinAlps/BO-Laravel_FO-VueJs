<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHeaderOngletsTable extends Migration
{

    public function up()
    {
        Schema::create('header_onglets', function (Blueprint $table) {
            $table->id();
            $table->string('onglet');
            $table->string('route');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('header_onglets');
    }
}
