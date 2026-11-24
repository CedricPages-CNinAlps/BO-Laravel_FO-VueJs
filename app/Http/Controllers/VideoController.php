<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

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
            // N1 : nom aléatoire, extension tirée du contenu (avant : extension donnée par le client, x.php possible)
            $nameVideo = $video->hashName();
            $nameImage = $image->hashName();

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
        $this->toggleVisibility($request, Video::class, $id);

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

        // N7 : nom et description seulement (le formulaire n'envoie rien d'autre). Avant, un fichier `video` remplaçait
        // le modèle par le fichier (erreur 500), et la colonne `video` pouvait recevoir le chemin temporaire PHP.
        $video->update($request->only('name', 'detail'));

        return redirect()->route('videos.index')
            ->with('success', 'Video mise à jour avec succès');
    }

    public function destroy(Video $video)
    {
        $video_path = public_path("videos/{$video->video}");

        File::delete($video_path);
        // l'aperçu peut être une image de la médiathèque (/images/import/…) : on n'efface que ceux envoyés avec la vidéo
        if (str_starts_with((string) $video->pathimage, '/videos/')) {
            File::delete(public_path($video->pathimage));
        }

        $video->delete();

        return redirect()->route('videos.index')
            ->with('success', 'Video supprimée avec succès');
    }
}
