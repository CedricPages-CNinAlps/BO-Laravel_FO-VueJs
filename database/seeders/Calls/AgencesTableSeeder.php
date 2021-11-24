<?php

namespace Database\Seeders\Calls;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgencesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::unprepared(csvToSql('agences', 'database/seeders/data/agences.csv'));
    }
}
