<?php

namespace Database\Seeders\Calls;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // users.csv n'est plus versionné (comptes réels) : on le saute s'il est absent.
        if (! file_exists(base_path('database/seeders/data/users.csv'))) {
            $this->command->warn('users.csv absent : aucun utilisateur importé.');

            return;
        }

        DB::unprepared(csvToSql('users', 'database/seeders/data/users.csv'));
    }
}
