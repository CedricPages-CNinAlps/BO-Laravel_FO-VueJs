<?php

namespace App\Http\Controllers;

use App\Models\UrlDeleted;
use Illuminate\Http\Request;

class UrlDeletedController extends Controller
{
    public function store(Request $request)
    {
        $newDeletedURL = new UrlDeleted();
        $newDeletedURL->pageOrigine = $request->input('pageOrigine');
        $newDeletedURL->urlDeleted = $request->input('urlDeleted');
        $newDeletedURL->urlRedirect = $request->input('urlRedirect');
        $newDeletedURL->save();
    }
}
