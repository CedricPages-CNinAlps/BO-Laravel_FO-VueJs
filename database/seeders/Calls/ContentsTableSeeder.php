<?php

namespace Database\Seeders\Calls;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::unprepared(csvToSql('contents', 'database/seeders/data/contents.csv'));
    }
}
