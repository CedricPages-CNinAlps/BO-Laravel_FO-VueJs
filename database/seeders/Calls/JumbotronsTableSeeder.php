<?php

namespace Database\Seeders\Calls;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JumbotronsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::unprepared(csvToSql('jumbotrons', 'database/seeders/data/jumbotrons.csv'));
    }
}
