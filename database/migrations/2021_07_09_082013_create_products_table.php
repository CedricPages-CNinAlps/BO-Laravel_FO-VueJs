<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('priority')->nullable();
            $table->char('visibility',5)->nullable();
            $table->string('name');
            $table->string('brand');
            $table->string('urlProduct');
            $table->mediumText('description');
            $table->string('category',510)->nullable();
            $table->string('trade',510)->nullable();
            $table->string('src');
            $table->string('alt');
            $table->string('pdf')->nullable();
            $table->float('rating', 2, 1)->nullable();
            $table->float('price', 8, 2)->nullable();
            $table->mediumText('certification')->nullable();
            $table->longText('detail')->nullable();
            $table->string('src1')->nullable();
            $table->string('alt1')->nullable();
            $table->string('src2')->nullable();
            $table->string('alt2')->nullable();
            $table->string('src3')->nullable();
            $table->string('alt3')->nullable();
            $table->string('src4')->nullable();
            $table->string('alt4')->nullable();
            $table->timestamps(); // D4 : était $table->date() sans nom de colonne
        });
    }
}
