<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHeaderOngletsTable extends Migration
{
    public function down()
    {
        Schema::dropIfExists('header_onglets');
    }

    public function up()
    {
        Schema::create('header_onglets', function (Blueprint $table) {
            $table->id();
            $table->char('visibility',5)->nullable();
            $table->string('onglet');
            $table->string('route');
            $table->string('icon');
            $table->timestamps(); // D4 : était $table->date() sans nom de colonne (base neuve impossible)
        });
    }
}
