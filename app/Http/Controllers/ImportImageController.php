<?php

namespace App\Http\Controllers;

use App\Models\ImportImage;
use Illuminate\Http\Request;

class ImportImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function index()
    {
        $importImages = ImportImage::latest()->paginate(5);

        return view('contents.images.manageImages', compact('importImages'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function create()
    {
        return view('contents.images.addImage');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required',
//            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'required|image|max:2048',
        ]);

        $input = $request->all();

        if ($image = $request->file('image')) {
            $destinationPath = 'images/assets/';
//            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
//            $image->move($destinationPath, $profileImage);
//            $input['image'] = "$profileImage";
            $input['image'] = "$destinationPath";
        }

        ImportImage::create($input);

        return redirect()->route('contents.images.manageImages')
            ->with('success','Image created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ImportImage  $importImage
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function show(ImportImage $importImage)
    {
                return view('contents.images.show',compact('importImage'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ImportImage  $importImage
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function edit(ImportImage $importImage)
    {
        return view('contents.images.edit',compact('importImage'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ImportImage  $importImage
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function update(Request $request, ImportImage $importImage)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required'
        ]);

        $input = $request->all();

        if ($image = $request->file('image')) {
            $destinationPath = 'images/assets/';
//            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
//            $image->move($destinationPath, $profileImage);
//            $input['image'] = "$profileImage";
            $input['image'] = "$destinationPath";
        }else{
            unset($input['image']);
        }

        $importImage->update($input);

        return redirect()->route('contents.images.manageImages')
            ->with('success','Image updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ImportImage  $importImage
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function destroy(ImportImage $importImage)
    {
        $importImage->delete();

        return redirect()->route('contents.images.manageImages')
            ->with('success','Image deleted successfully');
    }
}
