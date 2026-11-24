<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// N13 : la référence d'une offre contient l'heure ; avant (dmYis), deux offres du même jour à une heure d'écart avaient la même.
class JobReferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_deux_offres_a_une_heure_d_ecart_ont_des_references_differentes()
    {
        $this->actingAs((new User())->forceFill(['id' => 1, 'role' => 'superAdmin']));
        $offer = ['title' => 'Magasinier', 'agency' => 'AMN', 'localisation' => 'Villenord', 'abstract' => 'a', 'description' => 'd'];

        $this->travelTo('2026-11-24 10:15:30');
        $this->post('/bo-groupe-mo/job-offer/add', $offer)->assertSessionHasNoErrors();
        $this->travelTo('2026-11-24 11:15:30');
        $this->post('/bo-groupe-mo/job-offer/add', $offer)->assertSessionHasNoErrors();

        $this->assertSame(['DEMO-24112026101530', 'DEMO-24112026111530'], Job::orderBy('id')->pluck('refoffer')->all());
    }
}
