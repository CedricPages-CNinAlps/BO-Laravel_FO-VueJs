<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\FooterLogo;
use Illuminate\Http\Request;

class FooterLogoController extends Controller
{

    public function index()
    {
        $footerLogosList = FooterLogo::all();
        return response()->json($footerLogosList);
    }

    // Méthode pour le back-office
    public function managefooterLogosList()
    {
        $footerLogosList = FooterLogo::all();
        return view('contents.footer.manageFooterLogosList', ['footerLogosList' => $footerLogosList]);
    }

    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $footers = Footer::all();
        return view('contents.footer.addFooterLogo', ['footers' => $footers]);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newFooterLogo = new FooterLogo;
        $newFooterLogo->footers_id = $request->input('footers_id');
        $newFooterLogo->nameLogo = $request->input('nameLogo');
        $newFooterLogo->altLogo = $request->input('altLogo');
        $newFooterLogo->srcLogo = $request->input('srcLogo');
        $newFooterLogo->widthLogo = $request->input('widthLogo');
        $newFooterLogo->heightLogo = $request->input('heightLogo');
        $newFooterLogo->save();
        return redirect()->route('footer-manage');
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editFooterLogo = FooterLogo::find($id);
        $footers = Footer::all();

        return view('contents.footer.editFooterLogo', ['editFooterLogo' => $editFooterLogo, 'footers' => $footers]);
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateFooterLogo = FooterLogo::find($id);
        $updateFooterLogo->footers_id = $request->input('footers_id');
        $updateFooterLogo->nameLogo = $request->input('nameLogo');
        $updateFooterLogo->altLogo = $request->input('altLogo');
        $updateFooterLogo->srcLogo = $request->input('srcLogo');
        $updateFooterLogo->widthLogo = $request->input('widthLogo');
        $updateFooterLogo->heightLogo = $request->input('heightLogo');
        $updateFooterLogo->save();

        return redirect()->route('footer-manage');
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteFooterLogo = FooterLogo::find($id);
        $deleteFooterLogo->delete();
        return view('contents.footer.manageFooter', ['id' => $id]);
    }
}
