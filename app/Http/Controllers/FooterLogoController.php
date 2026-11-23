<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use App\Models\FooterLogo;
//use App\Models\Image;
use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FooterLogoController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images      = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $footers     = Footer::all();

        return view('contents.footer.addFooterLogo', ['footers' => $footers, 'directories' => $directories, 'images' => $images]);
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteFooterLogo = FooterLogo::findOrFail($id);
        $deleteFooterLogo->delete();

        return view('contents.footer.manageFooter', ['id' => $id]);
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images         = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editFooterLogo = FooterLogo::findOrFail($id);
        $footers        = Footer::all();

        return view('contents.footer.editFooterLogo', ['editFooterLogo' => $editFooterLogo, 'footers' => $footers, 'directories' => $directories, 'images' => $images]);
    }

    public function index()
    {
        $footerLogosList = FooterLogo::all();

        return response()->json($footerLogosList);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $request->validate([
            'footers_id' => 'required|integer|exists:footers,id',
            'agence'     => 'nullable|string|max:256',
            'nameLogo'   => 'nullable|string|max:191',
            'altLogo'    => 'nullable|string|max:191',
            'srcLogo'    => 'nullable|string|max:191',
            'widthLogo'  => 'nullable|integer',
            'heightLogo' => 'nullable|integer',
            'urlLogo'    => 'nullable|string|max:191',
        ]);

        $newFooterLogo             = new FooterLogo();
        $newFooterLogo->footers_id = $request->input('footers_id');
        $newFooterLogo->agence   = $request->input('agence');
        $newFooterLogo->nameLogo   = $request->input('nameLogo');
        $newFooterLogo->altLogo    = $request->input('altLogo');
        $newFooterLogo->srcLogo    = $request->input('srcLogo');
        $newFooterLogo->widthLogo  = $request->input('widthLogo');
        $newFooterLogo->heightLogo = $request->input('heightLogo');
        $newFooterLogo->urlLogo    = $request->input('urlLogo');
        $newFooterLogo->save();

        return redirect()->route('footer-manage');
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'footers_id' => 'required|integer|exists:footers,id',
            'agence'     => 'nullable|string|max:256',
            'nameLogo'   => 'nullable|string|max:191',
            'altLogo'    => 'nullable|string|max:191',
            'srcLogo'    => 'nullable|string|max:191',
            'widthLogo'  => 'nullable|integer',
            'heightLogo' => 'nullable|integer',
            'urlLogo'    => 'nullable|string|max:191',
        ]);

        $updateFooterLogo             = FooterLogo::findOrFail($id);
        $updateFooterLogo->footers_id = $request->input('footers_id');
        $updateFooterLogo->agence   = $request->input('agence');
        $updateFooterLogo->nameLogo   = $request->input('nameLogo');
        $updateFooterLogo->altLogo    = $request->input('altLogo');
        $updateFooterLogo->srcLogo    = $request->input('srcLogo');
        $updateFooterLogo->widthLogo  = $request->input('widthLogo');
        $updateFooterLogo->heightLogo = $request->input('heightLogo');
        $updateFooterLogo->urlLogo    = $request->input('urlLogo');
        $updateFooterLogo->save();

        return redirect()->route('footer-manage');
    }
}
