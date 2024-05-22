<?php

namespace App\Http\Controllers;

class ImageController extends Controller
{
    public function renderImage($filename)
    {
        // im not 100% sure about the $path thingy, you need to fiddle with this one around.
        $path = storage_path() . '/app/files/' . $filename;

        if (!\File::exists($path)) {
            abort(404);
        }

        $file = \File::get($path);
        $type = \File::mimeType($path);

        $response = \Response::make($file, 200);
        $response->header('Content-Type', $type);

        return $response;
    }
}
