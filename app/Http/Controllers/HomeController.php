<?php

namespace App\Http\Controllers;

use App\Models\HeaderOnglet;
use function shell_exec;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @return \Illuminate\View\View
     */
    public function __invoke()
    {
//        phpinfo();
//        var_dump(shell_exec('where php'));
        $onglets = HeaderOnglet::all();
        return view('home', ['onglets' => $onglets]);
    }
}
