<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaUploadController extends Controller
{
    /**
     * Upload Image or Video file for Learning Materials (Rich Text Editor).
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov,avi|max:25600', // max 25MB
        ]);

        $file = $request->file('file');
        $mime = $file->getMimeType();
        $isImage = str_starts_with($mime, 'image/');
        $isVideo = str_starts_with($mime, 'video/');

        $extension = $file->getClientOriginalExtension();
        $filename = 'media_' . time() . '_' . Str::random(8) . '.' . $extension;

        $targetFolder = $isVideo ? 'uploads/videos' : 'uploads/images';
        $destinationPath = public_path($targetFolder);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $filename);
        $url = '/' . $targetFolder . '/' . $filename;

        return response()->json([
            'success' => true,
            'url' => $url,
            'filename' => $filename,
            'type' => $isVideo ? 'video' : 'image',
            'size' => $file->getSize(),
        ]);
    }
}
