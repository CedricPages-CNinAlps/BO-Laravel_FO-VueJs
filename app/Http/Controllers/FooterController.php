<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Footer, FooterLogo, FooterNetwork};
use Illuminate\Support\Facades\DB;



class FooterController extends Controller
{

    public function index()
    {
        $footerItems = DB::table('footers')
            ->join('footer_networks', 'footers.id', '=', 'footer_networks.footers_id')
            ->join('footer_logos', 'footers.id', '=', 'footer_logos.footers_id')
            ->select('footers.*', 'footer_networks.*', 'footer_logos.*')
            ->get();
        return response()->json($footerItems);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
