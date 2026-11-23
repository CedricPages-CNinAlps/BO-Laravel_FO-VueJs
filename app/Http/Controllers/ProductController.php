<?php

namespace App\Http\Controllers;

use App\Models\DeletedUrl;
use App\Models\Limit;
use App\Models\Picture;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        return view('contents.product.addProduct', compact('directories', 'images'));
    }

    // Méthode de confirmation de suppression
    public function destroy($id)
    {
        $deleteProduct = Product::findOrFail($id);

        $newDeletedURL = new DeletedUrl();
        $newDeletedURL->pageOrigine = 'Catalogue produits';
        $newDeletedURL->urlDeleted = '/nos-produits/' . $deleteProduct['urlProduct'];
        $newDeletedURL->urlRedirect = '/nos-produits';
        $newDeletedURL->save();

        $deleteProduct->delete();

        return view('contents.product.productDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $images = Picture::all();
        $directoriesList = Storage::directories('public/assets');
        $directories = str_replace("public/assets/", "", $directoriesList);
        $editProduct = Product::findOrFail($id);

        return view('contents.product.editProduct', compact('editProduct', 'directories', 'images'));
    }

    public function view($id)
    {
        $showProduct = Product::findOrFail($id);


        return view('contents.product.showProduct', compact('showProduct'));
    }

    public function index()
    {
        $products = Product::where('visibility', 'on')->get(); // C7 : seuls les éléments en ligne sont publics

        return response()->json($products);
    }

    // Méthode pour le back-office
    public function manageProducts(Request $request)
    {
        $query = $request->all();

        $products = Product::orderBy('priority', 'asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryMarque, function ($query, $queryMarque) {
                return $query->where('brand', 'like', '%' . $queryMarque . '%');
            })
            ->when($request->queryDesciption, function ($query, $queryDesciption) {
                return $query->where('description', 'like', '%' . $queryDesciption . '%')
                    ->orWhere('detail', 'like', '%' . $queryDesciption . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(5);

        $optionVisibilityList = ['on','null'];
        $optionVisibility = [];

        foreach ($optionVisibilityList as $v) {
            switch ($v) {
                case 'on':
                    $optionVisibility[$v] = 'En ligne';
                    break;
                case 'null':
                    $optionVisibility[$v] = 'Hors ligne';
                    break;
            }
        }

        $countProducts = Product::count();
        $countProductsVisible = Product::where('visibility', 'like', '%on%')->count();
        $allProducts = Product::all();
        $limitProduct = Limit::all();

        return view('contents.product.manageProducts', compact('products', 'query', 'optionVisibility','countProducts','countProductsVisible', 'limitProduct', 'allProducts', 'limitProduct'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    // Méthode montrant l'ajout
    public function show(Request $request)
    {
        $newProduct = new Product();
        ($request->input('priority') !== null) ? $newProduct->priority = $request->input('priority') : $newProduct->priority = 1000;
        $newProduct->visibility = 'null';
        $newProduct->name = $request->input('name');
        $newProduct->brand = $request->input('brand');
        $newProduct->description = $request->input('description');
        $newProduct->category = $request->input('category');
        $newProduct->trade = $request->input('trade');
        $newProduct->src = $request->input('src');
        $newProduct->alt = $request->input('alt');
        $newProduct->pdf = $request->input('pdf');
        $newProduct->rating = $request->input('rating');
        $newProduct->price = $request->input('price');
        $newProduct->certification = $request->input('certification');
        $newProduct->detail = $request->input('detail');
        $newProduct->src1 = $request->input('src1');
        $newProduct->alt1 = $request->input('alt1');
        $newProduct->src2 = $request->input('src2');
        $newProduct->alt2 = $request->input('alt2');
        $newProduct->src3 = $request->input('src3');
        $newProduct->alt3 = $request->input('alt3');
        $newProduct->src4 = $request->input('src4');
        $newProduct->alt4 = $request->input('alt4');

        $urlProductGenerate = $this->Url_Rewriting($newProduct->brand) . '-' . $this->Url_Rewriting($newProduct->name);

        $url = Product::select('urlProduct')->where('urlProduct', '=', $urlProductGenerate)->value('urlProduct');
        $urlCount = Product::select('urlProduct')->where('urlProduct', '=', $urlProductGenerate)->count();
        if ($url !== null && $urlCount === 1) {
            for ($i = 1; $i <= 100; $i++) {
                $j = 100 - ($i-1);
                $urlIncrement = Product::select('urlProduct')->where('urlProduct', '=', $urlProductGenerate . '-declinaison-' . $j)->value('urlProduct');
                $urlCountIncrement = Product::select('urlProduct')->where('urlProduct', '=', $urlProductGenerate . '-declinaison-' . $j)->count();
                if ($urlIncrement === null && $urlCountIncrement !== $i) {
                    $newProduct->urlProduct = $urlProductGenerate . '-declinaison-' . $j;
                }
            }
        } else {
            $newProduct->urlProduct = $urlProductGenerate;
        }

        $newProduct->save();

        return view('contents.product.addedProduct', compact('newProduct'));
    }

// Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateProduct = Product::findOrFail($id);
        ($request->input('priority') !== null) ? $updateProduct->priority = $request->input('priority') : $updateProduct->priority = 1000;
        $updateProduct->visibility = $updateProduct->visibility;
        $updateProduct->name = $request->input('name');
        $updateProduct->brand = $request->input('brand');
        $updateProduct->description = $request->input('description');
        $updateProduct->category = $request->input('category');
        $updateProduct->trade = $request->input('trade');
        $updateProduct->src = $request->input('src');
        $updateProduct->alt = $request->input('alt');
        $updateProduct->pdf = $request->input('pdf');
        $updateProduct->rating = $request->input('rating');
        $updateProduct->price = $request->input('price');
        $updateProduct->certification = $request->input('certification');
        $updateProduct->detail = $request->input('detail');
        $updateProduct->src1 = $request->input('src1');
        $updateProduct->alt1 = $request->input('alt1');
        $updateProduct->src2 = $request->input('src2');
        $updateProduct->alt2 = $request->input('alt2');
        $updateProduct->src3 = $request->input('src3');
        $updateProduct->alt3 = $request->input('alt3');
        $updateProduct->src4 = $request->input('src4');
        $updateProduct->alt4 = $request->input('alt4');
        $updateProduct->save();

        return view('contents.product.editedProduct', compact('updateProduct'));
    }

    public function manageUpdate(Request $request, $id)
    {
        $updateProduct = Product::findOrFail($id);
        $updateProduct->visibility = $request->input('visibility');
        $updateProduct->save();

        return redirect()->route('products-manage');
    }

    public function Url_Rewriting($name)
    {
        // On remplace les accents par des lettres sans
        $deletAccents = str_replace(
            array('Æ', 'æ', 'Œ', 'œ', 'À', 'Á', 'Â', 'Ä', 'Å', 'à', 'á', 'â', 'à', 'ä', 'å', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'È', 'É', 'Ê', 'Ë', 'è', 'é', 'ê', 'ë', 'Ç', 'ç', 'Ì', 'Í', 'Î', 'Ï', 'ì', 'í', 'î', 'ï', 'Ù', 'Ú', 'Û', 'Ü', 'ù', 'ú', 'û', 'ü', 'ÿ', 'Ñ', 'ñ', '+'),
            array('ae', 'ae', 'oe', 'oe', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'c', 'c', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'y', 'n', 'n', '-plus'),
            trim($name)
        );

        $name = preg_replace('#[^0-9a-z]+#i', '-', trim($deletAccents));

        // On remplace les tirets multiples qui se suivent par un seul tiret
        $name = preg_replace('#-{2,3}#', '-', trim($name));

        // On remplace les espaces et les apostrophes par des tirets et on met tout en minuscule
        $name = strtolower(preg_replace('#[[:space:]]+#', '-', trim($name)));

        return $name;
    }
}
