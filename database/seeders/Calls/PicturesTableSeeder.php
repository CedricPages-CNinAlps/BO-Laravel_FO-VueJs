<?php

namespace Database\Seeders\Calls;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PicturesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::unprepared(csvToSql('pictures', 'database/seeders/data/pictures.csv'));
    }
}
