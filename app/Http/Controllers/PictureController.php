<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;

class PictureController extends Controller
{
    public function index()
    {
        $pictures = Picture::latest()->paginate(5);

        return view('contents.images.manageImages', compact('pictures'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('contents.images.addImage');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $input = $request->all();

        if ($request->has('image')) {
            $image = $request->file('image');
            $destinationPath = 'images/import/';
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $input['image'] = "$profileImage";
            Picture::create($input);
            return redirect()->route('contents.images.manageImages')
                ->with('success', 'picture created successfully.');
        }

        return redirect()->route('contents.images.manageImages')
            ->with('error', 'picture not created.');
    }

//    public function show(Picture $picture)
//    {
//        return view('contents.images.show', compact('picture'));
//    }

    public function edit(Picture $picture)
    {
        return view('contents.images.editImage', compact('picture'));
    }

    public function update(Request $request, Picture $picture)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required'
        ]);

        $input = $request->all();

        if ($image = $request->file('image')) {
            $destinationPath = 'images/import/';
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $input['image'] = "$profileImage";
        } else {
            unset($input['image']);
        }

        $picture->update($input);

        return redirect()->route('contents.images.manageImages')
            ->with('success', 'picture updated successfully');
    }

    public function destroy(Picture $picture)
    {
        $picture->delete();

        return redirect()->route('contents.images.manageImages')
            ->with('success', 'picture deleted successfully');
    }
}
