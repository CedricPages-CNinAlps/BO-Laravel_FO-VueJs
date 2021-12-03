<?php

namespace Database\Seeders\Calls;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterNetworksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::unprepared(csvToSql('footer_networks', 'database/seeders/data/footer_networks.csv'));
    }
}
