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

        $videos = Video::orderBy('name','asc')
            ->when($request->queryName, function ($query, $queryName) {
                return $query->where('name', 'like', '%'.$queryName.'%');
            })
            ->when($request->queryDetail, function ($query, $queryDetail) {
                return $query->where('detail', 'like', '%'.$queryDetail.'%');
            })
            ->paginate(5);

        $countVideos = Video::count();

        return view('contents.videos.manageVideos', compact('videos', 'query', 'countVideos'))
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
            'video' => 'required|mimetypes:video/mp4,video/webm,video/ogv,video/ogg,video/ogc',
        ]);

        $input = $request->all();

        if ($request->has('video')) {
            $video = $request->file('video');

            $destinationPath = 'videos';
            $profileVideo = $video->getClientOriginalName();
            $video->move($destinationPath, $profileVideo);

            $video = new Video();
            $video->name = $input['name'];
            $video->detail = $input['detail'];
            $video->video = $profileVideo;
            $video->path = "/"."$destinationPath" . "/" . "$profileVideo";
            $video->save();
        }

        return redirect()->route('videos.index')
            ->with('success', 'Video créée avec succès');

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

            if (File::exists($video_path)) {
                File::delete($video_path);
            }

            $video->delete();

        return redirect()->route('videos.index')
            ->with('success', 'Video supprimée avec succès');
    }
}
