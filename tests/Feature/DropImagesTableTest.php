<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

// N12 : la table `images` (ancien module) n'est supprimée que si elle est vide.
class DropImagesTableTest extends TestCase
{
    use RefreshDatabase;

    private function migration()
    {
        return require database_path('migrations/2026_11_24_000001_drop_unused_images_table.php');
    }

    public function test_table_vide_supprimee_table_remplie_conservee()
    {
        $this->assertFalse(Schema::hasTable('images'), 'supprimée par les migrations (vide)');

        $this->migration()->down();
        DB::table('images')->insert(['name' => 'x', 'path' => '/x.png']);
        $this->migration()->up();
        $this->assertTrue(Schema::hasTable('images'), 'des lignes : conservée');

        DB::table('images')->delete();
        $this->migration()->up();
        $this->assertFalse(Schema::hasTable('images'));
    }
}
