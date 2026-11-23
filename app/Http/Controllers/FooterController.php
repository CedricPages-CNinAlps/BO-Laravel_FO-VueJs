<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\FooterLogo;
use App\Models\FooterNetwork;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function create()
    {
        return view('contents.footer.addFooterItem');
    }

    public function destroy($id)
    {
        $deleteItemFooter = Footer::findOrFail($id);
        $deleteItemFooter->delete();

        return view('contents.footer.itemFooterDelete', ['id' => $id]);
    }

    public function destroyLogo($id)
    {
        $deleteFooterLogo = FooterLogo::findOrFail($id);
        $deleteFooterLogo->delete();

        return redirect()->route('footer-manage');
    }

    public function destroyNetwork($id)
    {
        $deleteFooterNetwork = FooterNetwork::findOrFail($id);
        $deleteFooterNetwork->delete();

        return redirect()->route('footer-manage');
    }

    public function edit($id)
    {
        $editFooterItem = Footer::findOrFail($id);

        return view('contents.footer.editFooterItem', ['editFooterItem' => $editFooterItem]);
    }

    public function index()
    {
        $footerItems = Footer::all();

        return response()->json($footerItems);
    }

    public function manageItems()
    {
        $footerItems     = Footer::all();
        $footerLogosList = FooterLogo::all();
        $footerNetworks  = FooterNetwork::all();

        return view('contents.footer.manageFooter', ['footerItems' => $footerItems, 'footerLogosList' => $footerLogosList, 'footerNetworks' => $footerNetworks]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'item'      => 'required|string|max:191',
            'content'   => 'nullable|string',
            'champs_1'  => 'nullable|string|max:191',
            'champs_2'  => 'nullable|string|max:191',
            'champs_3'  => 'nullable|string|max:191',
            'champs_4'  => 'nullable|string|max:191',
            'champs_5'  => 'nullable|string|max:191',
            'champs_6'  => 'nullable|string|max:191',
            'champs_7'  => 'nullable|string|max:191',
            'champs_8'  => 'nullable|string|max:191',
            'champs_9'  => 'nullable|string|max:191',
            'champs_10' => 'nullable|string|max:191',
            'champs_11' => 'nullable|string|max:191',
            'champs_12' => 'nullable|string|max:191',
        ]);

        $newFooterItem            = new Footer();
        $newFooterItem->item      = $request->input('item');
        $newFooterItem->content   = $request->input('content');
        $newFooterItem->champs_1  = $request->input('champs_1');
        $newFooterItem->champs_2  = $request->input('champs_2');
        $newFooterItem->champs_3  = $request->input('champs_3');
        $newFooterItem->champs_4  = $request->input('champs_4');
        $newFooterItem->champs_5  = $request->input('champs_5');
        $newFooterItem->champs_6  = $request->input('champs_6');
        $newFooterItem->champs_7  = $request->input('champs_7');
        $newFooterItem->champs_8  = $request->input('champs_8');
        $newFooterItem->champs_9  = $request->input('champs_9');
        $newFooterItem->champs_10 = $request->input('champs_10');
        $newFooterItem->champs_11 = $request->input('champs_11');
        $newFooterItem->champs_12 = $request->input('champs_12');
        $newFooterItem->save();

        return view('contents.footer.addedFooterItem', ['newFooterItem' => $newFooterItem]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'item'      => 'required|string|max:191',
            'content'   => 'nullable|string',
            'champs_1'  => 'nullable|string|max:191',
            'champs_2'  => 'nullable|string|max:191',
            'champs_3'  => 'nullable|string|max:191',
            'champs_4'  => 'nullable|string|max:191',
            'champs_5'  => 'nullable|string|max:191',
            'champs_6'  => 'nullable|string|max:191',
            'champs_7'  => 'nullable|string|max:191',
            'champs_8'  => 'nullable|string|max:191',
            'champs_9'  => 'nullable|string|max:191',
            'champs_10' => 'nullable|string|max:191',
            'champs_11' => 'nullable|string|max:191',
            'champs_12' => 'nullable|string|max:191',
        ]);

        $updateFooterItem            = Footer::findOrFail($id);
        $updateFooterItem->item      = $request->input('item');
        $updateFooterItem->content   = $request->input('content');
        $updateFooterItem->champs_1  = $request->input('champs_1');
        $updateFooterItem->champs_2  = $request->input('champs_2');
        $updateFooterItem->champs_3  = $request->input('champs_3');
        $updateFooterItem->champs_4  = $request->input('champs_4');
        $updateFooterItem->champs_5  = $request->input('champs_5');
        $updateFooterItem->champs_6  = $request->input('champs_6');
        $updateFooterItem->champs_7  = $request->input('champs_7');
        $updateFooterItem->champs_8  = $request->input('champs_8');
        $updateFooterItem->champs_9  = $request->input('champs_9');
        $updateFooterItem->champs_10 = $request->input('champs_10');
        $updateFooterItem->champs_11 = $request->input('champs_11');
        $updateFooterItem->champs_12 = $request->input('champs_12');
        $updateFooterItem->save();

        return view('contents.footer.editedFooterItem', ['updateFooterItem' => $updateFooterItem]);
    }
}
