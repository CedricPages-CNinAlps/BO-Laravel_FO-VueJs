<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->all();

        $videos = Video::orderBy('name', 'asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%' . $queryName . '%');
            })
            ->when($request->queryDetail, function ($query, $queryDetail) {
                return $query->where('detail', 'like', '%' . $queryDetail . '%');
            })
            ->when($request->queryVisibility, function ($query, $queryVisibility) {
                return $query->where('visibility', 'like', '%' . $queryVisibility . '%');
            })
            ->paginate(5);

        $countVideos = Video::count();
        $optionVisibilityList = ['on', 'null'];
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

        return view('contents.videos.manageVideos', compact('videos', 'query', 'countVideos', 'optionVisibility'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('contents.videos.addVideo');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required',
            'video' => 'required|mimetypes:video/mp4,video/webm,video/ogv,video/ogg,video/ogc,video/quicktime,video/x-msvideo,video/x-flv,video/x-ms-wmv|max:200000000',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg,bmp,webp|max:2000000',
        ]);

        $input = $request->all();

        if ($request->has('video')) {
            $video = $request->file('video');
            $image = $request->file('image');

            $destinationPath = 'videos';
            // Traitement video
            $extensionVideo = "." . $video->getClientOriginalExtension();
            $profileVideo = $this->Name_Rewriting($video->getClientOriginalName(), $extensionVideo);
            $nameVideo = $profileVideo . $extensionVideo;
            // Traitement image
            $extensionImage = "." . $image->getClientOriginalExtension();
            $profileImage = $this->Name_Rewriting($image->getClientOriginalName(), $extensionImage);
            $nameImage = $profileImage.$extensionImage;

            $video->move($destinationPath, $nameVideo);
            $image->move($destinationPath, $nameImage);

            $video = new Video();
            $video->name = $input['name'];
            $video->detail = $input['detail'];
            $video->video = "$nameVideo";
            $video->path = "/" . "$destinationPath" . "/" . "$nameVideo";
            $video->pathimage = "/" . "$destinationPath" . "/" . "$nameImage";
            $video->save();
        }

        return redirect()->route('videos.index')
            ->with('success', 'Video créée avec succès');

    }

    public function manageUpdate(Request $request, $id)
    {
        $request->validate([
            'visibility' => 'required|in:on,null',
        ]);

        $updateVideo = Video::findOrFail($id);
        $updateVideo->visibility = $request->input('visibility');
        $updateVideo->save();

        return redirect()->route('videos.index')->with('success', 'Video mise à jour avec succès');
    }

    public function edit(Video $video)
    {
        return view('contents.videos.editVideo', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required'
        ]);

        $input = $request->all();

        if ($request->has('video')) {
            $video = $request->file('video');
            $input['video'] = "$video";
        } else {
            unset($input['video']);
        }

        $video->update($input);

        return redirect()->route('videos.index')
            ->with('success', 'Video mise à jour avec succès');
    }

    public function destroy(Video $video)
    {
        $video_path = public_path("videos/{$video->video}");
        $video_pathimage = public_path($video->pathimage);

        if (File::exists($video_path)) {
            File::delete($video_path);
            File::delete($video_pathimage);
        }

        $video->delete();

        return redirect()->route('videos.index')
            ->with('success', 'Video supprimée avec succès');
    }

    public function Name_Rewriting($name, $extension)
    {
        // On supprime l'extension du nom de l'image
        $name = str_replace($extension, "", $name);

        // On remplace les accents par des lettres sans
        $deletAccents = str_replace(
            array('Æ', 'æ', 'Œ', 'œ', 'À', 'Á', 'Â', 'Ä', 'Å', 'à', 'á', 'â', 'à', 'ä', 'å', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'È', 'É', 'Ê', 'Ë', 'è', 'é', 'ê', 'ë', 'Ç', 'ç', 'Ì', 'Í', 'Î', 'Ï', 'ì', 'í', 'î', 'ï', 'Ù', 'Ú', 'Û', 'Ü', 'ù', 'ú', 'û', 'ü', 'ÿ', 'Ñ', 'ñ'),
            array('ae', 'ae', 'oe', 'oe', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'c', 'c', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'i', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'y', 'n', 'n'),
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
