<?php

namespace App\Http\Controllers;

use App\Support\Visibility;
use App\Support\ImportFolders;
use App\Models\DeletedUrl;
use App\Support\Redirections;
use App\Models\Limit;
use App\Models\Picture;
use App\Models\Product;
use App\Support\Slug;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Méthode pour appeler la page d'ajout
    public function create()
    {
        $images = Picture::forPicker(['products'])->get();
        $directories = ImportFolders::names();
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
        Redirections::ajouter($newDeletedURL->urlDeleted, $newDeletedURL->urlRedirect); // Refonte-BO (B5) : l'ancienne adresse redirige vraiment

        $deleteProduct->delete();

        return view('contents.product.productDelete', compact('id'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editProduct = Product::findOrFail($id);
        $images = Picture::forPicker(['products'], $editProduct->only(['src', 'src1', 'src2', 'src3', 'src4']))->get();
        $directories = ImportFolders::names();

        return view('contents.product.editProduct', compact('editProduct', 'directories', 'images'));
    }

    public function show($id)
    {
        $showProduct = Product::findOrFail($id);


        return view('contents.product.showProduct', compact('showProduct'));
    }

    public function index()
    {
        $products = Product::visible()->get(); // C7 : seuls les éléments en ligne sont publics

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

        $optionVisibility = Visibility::LABELS;

        $countProducts = Product::count();
        $countProductsVisible = Product::visible()->count();
        $allProducts = Product::all();
        $limitProduct = Limit::all();

        return view('contents.product.manageProducts', compact('products', 'query', 'optionVisibility','countProducts','countProductsVisible', 'limitProduct', 'allProducts', 'limitProduct'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    // Méthode montrant l'ajout
    public function store(Request $request)
    {
        $request->validate([
            'priority'      => 'nullable|integer',
            'name'          => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'description'   => 'required|string',
            'category'      => 'nullable|string|max:256',
            'trade'         => 'nullable|string|max:256',
            'src'           => 'required|string|max:255',
            'alt'           => 'required|string|max:255',
            'pdf'           => 'nullable|string|max:255',
            'rating'        => 'nullable|numeric|between:0,9.9',
            'price'         => 'nullable|numeric|between:0,999999.99',
            'certification' => 'nullable|string',
            'detail'        => 'nullable|string',
            'src1'          => 'nullable|string|max:255',
            'alt1'          => 'nullable|string|max:255',
            'src2'          => 'nullable|string|max:255',
            'alt2'          => 'nullable|string|max:255',
            'src3'          => 'nullable|string|max:255',
            'alt3'          => 'nullable|string|max:255',
            'src4'          => 'nullable|string|max:255',
            'alt4'          => 'nullable|string|max:255',
        ]);

        $newProduct = new Product();
        ($request->input('priority') !== null) ? $newProduct->priority = $request->input('priority') : $newProduct->priority = 1000;
        $newProduct->visibility = Visibility::OFF;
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

        $urlProductGenerate = Slug::make($newProduct->brand, '-plus') . '-' . Slug::make($newProduct->name, '-plus');
        $newProduct->urlProduct = Slug::unique($urlProductGenerate, Product::class, 'urlProduct', '-declinaison-');

        $newProduct->save();

        return view('contents.product.addedProduct', compact('newProduct'));
    }

// Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'priority'      => 'nullable|integer',
            'name'          => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'description'   => 'required|string',
            'category'      => 'nullable|string|max:256',
            'trade'         => 'nullable|string|max:256',
            'src'           => 'required|string|max:255',
            'alt'           => 'required|string|max:255',
            'pdf'           => 'nullable|string|max:255',
            'rating'        => 'nullable|numeric|between:0,9.9',
            'price'         => 'nullable|numeric|between:0,999999.99',
            'certification' => 'nullable|string',
            'detail'        => 'nullable|string',
            'src1'          => 'nullable|string|max:255',
            'alt1'          => 'nullable|string|max:255',
            'src2'          => 'nullable|string|max:255',
            'alt2'          => 'nullable|string|max:255',
            'src3'          => 'nullable|string|max:255',
            'alt3'          => 'nullable|string|max:255',
            'src4'          => 'nullable|string|max:255',
            'alt4'          => 'nullable|string|max:255',
        ]);

        $updateProduct = Product::findOrFail($id);
        ($request->input('priority') !== null) ? $updateProduct->priority = $request->input('priority') : $updateProduct->priority = 1000;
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
        $this->toggleVisibility($request, Product::class, $id);

        return redirect()->route('products-manage');
    }

}
