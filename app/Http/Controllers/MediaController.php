<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class MediaController extends Controller
{
    public function index()
    {
        $images = $this->getFiles('media/images');

        $videos = $this->getFiles('media/videos');

        $music = $this->getFiles('media/music');

        return view('media.index', compact(
            'images',
            'videos',
            'music'
        ));
    }


    private function getFiles($folder)
    {
        $path = public_path($folder);

        if (!File::exists($path)) {
            return [];
        }

        return collect(File::files($path))
            ->map(function ($file) use ($folder) {

                return asset(
                    $folder . '/' . $file->getFilename()
                );

            })
            ->values()
            ->toArray();
    }
}