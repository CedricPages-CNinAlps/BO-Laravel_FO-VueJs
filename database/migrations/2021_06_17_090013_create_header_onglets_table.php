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
            $table->string('onglet');
            $table->string('route');
            $table->string('icon');
//            $table->mediumText('metaTitle')->nullable();
//            $table->longText('metaDescription')->nullable();
//            $table->longText('metaKeywords')->nullable();
            $table->timestamps();
        });
    }
}
