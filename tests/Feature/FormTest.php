<?php

namespace Tests\Feature;

use App\Support\Form;
use Illuminate\Http\Request;
use Tests\TestCase;

class FormTest extends TestCase
{
    // tests/fixtures/collective-form.json : HTML produit par laravelcollective/html avant son retrait (Refonte-Laravel13).
    public function test_le_html_est_identique_a_laravelcollective()
    {
        $this->app->instance('request', Request::create('http://localhost/bo-groupe-mo/brand?queryName=x'));
        url()->setRequest(app('request'));

        $attrs = ['form' => 'formSearch', 'class' => 'up rounded-md shadow-md', 'style' => 'margin-bottom: 20px', 'placeholder' => 'Nom "é" <b>'];
        $list = ['on' => 'En ligne', 'null' => 'Hors ligne', 3 => 'Trois & <x>'];
        $expected = json_decode(file_get_contents(base_path('tests/fixtures/collective-form.json')), true);

        $actual = [
            'open' => (string) Form::open(['method' => 'get', 'id' => 'formSearch']),
            'close' => (string) Form::close(),
            'text_null' => (string) Form::text('queryName', null, $attrs),
            'text_val' => (string) Form::text('queryName', 'a "b" & <c> é', $attrs),
            'select_null' => (string) Form::select('queryVisibility', $list, null, $attrs),
            'select_on' => (string) Form::select('queryVisibility', $list, 'on', $attrs),
            'select_int' => (string) Form::select('queryVisibility', $list, '3', $attrs),
            'select_null_str' => (string) Form::select('queryVisibility', $list, 'null', $attrs),
            'button' => (string) Form::button('<span data-feather="search"><svg></svg></span>', ['form' => 'formSearch', 'type' => 'submit', 'class' => 'btn btn-outline-primary btn-sm me-1']),
        ];

        $this->assertSame($expected, $actual);
    }
}
