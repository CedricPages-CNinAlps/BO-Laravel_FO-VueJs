<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->char('visibility',5)->nullable();
            $table->string('refoffer');
            $table->mediumText('title');
            $table->string('agency');
            $table->string('localisation');
            $table->mediumText('salary')->nullable();
            $table->mediumText('contract')->nullable();
            $table->mediumText('jobtype')->nullable();
            $table->mediumText('workperiods')->nullable();
            $table->mediumText('abstract');
            $table->longText('description');
            $table->mediumText('qualifications')->nullable();
            $table->mediumText('advantage')->nullable();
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
        Schema::dropIfExists('jobs');
    }
}
