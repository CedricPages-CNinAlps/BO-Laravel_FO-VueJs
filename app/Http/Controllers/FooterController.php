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
            ->join('footer_networks', 'footers.id', '=', 'footer_networks.footers_id')
            ->join('footer_logos', 'footers.id', '=', 'footer_logos.footers_id')
            ->select('footers.*', 'footer_networks.*', 'footer_logos.*')
            ->get();
        return response()->json($itemsFooter);
    }

    public function manageItems()
    {
        $footerItems = Footer::all();
        $footerLogos = FooterLogo::all();
        $footerNetworks = FooterNetwork::all();
        return view('contents.footer.manageFooter', ['footerItems' => $footerItems, 'footerLogos' => $footerLogos, 'footerNetworks' => $footerNetworks]);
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

        $deleteFooterLogos = FooterLogo::all()
            ->where('footers_id', '=', $id);

        $deleteFooterNetworks = FooterNetwork::all()
            ->where('footers_id', '=', $id);

//        dd($deleteItemFooter, $deleteFooterLogos, $deleteFooterNetworks);

        $fusionItemFooterDelete = DB::table('footers')
            ->join('footer_networks', 'footers.id', '=', 'footer_networks.footers_id')
            ->join('footer_logos', 'footers.id', '=', 'footer_logos.footers_id')
            ->select('footers.*', 'footer_networks.*', 'footer_logos.*');

        dd($fusionItemFooterDelete);

//        $deleteFooterLogos->delete();
//        $deleteFooterNetworks->delete();

//        $deleteItemFooter = Footer::find($id);
//        $deleteItemFooter->delete();


        return view('contents.footer.itemFooterDelete', ['id' => $id]);
    }
}
