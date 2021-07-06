<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Footer, FooterLogo, FooterNetwork};
use Illuminate\Support\Facades\DB;


class FooterController extends Controller
{

    public function index()
    {
        $itemsFooter = DB::table('footers')
            ->join('footer_logos', 'footers.id', '=', 'footer_logos.footers_id')
            ->join('footer_networks', 'footers.id', '=', 'footer_networks.footers_id')
            ->select('footers.*', 'footer_logos.*', 'footer_networks.*')
            ->get();

        $itemsFooterLogo = DB::table('footers')
            ->join('footer_logos', 'footers.id', '=', 'footer_logos.footers_id')
            ->select('footers.*', 'footer_logos.*')
            ->get();

        $itemsFooterNetwork = DB::table('footers')
            ->join('footer_networks', 'footers.id', '=', 'footer_networks.footers_id')
            ->select('footers.*', 'footer_networks.*')
            ->get();

        return response()->json([$itemsFooter, $itemsFooterLogo, $itemsFooterNetwork]);
    }

    public function manageItems()
    {
        $footerItems = Footer::all();
        $footerLogosList = FooterLogo::all();
        $footerNetworks = FooterNetwork::all();
        return view('contents.footer.manageFooter', ['footerItems' => $footerItems, 'footerLogosList' => $footerLogosList, 'footerNetworks' => $footerNetworks]);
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

        $deleteItemFooter = Footer::find($id);
        $deleteItemFooter->delete();

        return view('contents.footer.itemFooterDelete', ['id' => $id]);
    }

    public function destroyLogo($id)
    {
        $deleteFooterLogo = FooterLogo::find($id);
        $deleteFooterLogo->delete();

        $footerItems = Footer::all();
        $footerLogosList = FooterLogo::all();
        $footerNetworks = FooterNetwork::all();

        return view('contents.footer.manageFooter', ['id' => $id, 'footerItems' => $footerItems, 'footerLogosList' => $footerLogosList, 'footerNetworks' => $footerNetworks]);
    }

    public function destroyNetwork($id)
    {
        $deleteFooterNetwork = FooterNetwork::find($id);
        $deleteFooterNetwork->delete();

        $footerItems = Footer::all();
        $footerLogosList = FooterLogo::all();
        $footerNetworks = FooterNetwork::all();

        return view('contents.footer.manageFooter', ['id' => $id, 'footerItems' => $footerItems, 'footerLogosList' => $footerLogosList, 'footerNetworks' => $footerNetworks]);
    }
}
