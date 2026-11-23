<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->integer('priority')->nullable();
            $table->char('visibility',5)->nullable();
            $table->string('name');
            $table->string('urlBrand');
            $table->mediumText('description');
            $table->string('trade',510)->nullable();
            $table->string('category',510)->nullable();
            $table->string('src');
            $table->string('alt');
            $table->mediumText('linkshop')->nullable();
            $table->timestamps(); // D4 : était $table->date() sans nom de colonne
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brands');
    }
}
