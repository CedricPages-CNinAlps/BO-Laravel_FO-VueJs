<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('teams_id')->unsigned();
            $table->foreign('teams_id')->references('id')->on('teams')->onDelete('cascade')->onUpdate('cascade');
            $table->char('visibility',5)->nullable();
            $table->string('first_name', 45);
            $table->string('last_name', 45);
            $table->string('function', 45)->nullable();
            $table->string('img', 255);
            $table->string('alt', 45);
            $table->timestamps();
        });
    }
}
