<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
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
        return view('contents.footer.addFooterItem');
    }

    public function show(Request $request)
    {
        $newFooterItem = new Footer;
        $newFooterItem->item = $request->input('item');
        $newFooterItem->content = $request->input('content');
        $newFooterItem->street = $request->input('street');
        $newFooterItem->city = $request->input('city');
        $newFooterItem->country = $request->input('country');
        $newFooterItem->save();
        return view('contents.footer.addedFooterItem', ['newFooterItem' => $newFooterItem]);
    }

    public function edit($id)
    {
        $editFooterItem = Footer::find($id);
        return view('contents.footer.editFooterItem', ['editFooterItem' => $editFooterItem]);
    }

    public function update(Request $request, $id)
    {
        $updateFooterItem = Footer::find($id);
        $updateFooterItem->item = $request->input('item');
        $updateFooterItem->content = $request->input('content');
        $updateFooterItem->street = $request->input('street');
        $updateFooterItem->city = $request->input('city');
        $updateFooterItem->country = $request->input('country');
        $updateFooterItem->save();
        return view('contents.footer.editedFooterItem', ['updateFooterItem' => $updateFooterItem]);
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

        return redirect()->route('footer-manage');
    }

    public function destroyNetwork($id)
    {
        $deleteFooterNetwork = FooterNetwork::find($id);
        $deleteFooterNetwork->delete();

        return redirect()->route('footer-manage');
    }
}
