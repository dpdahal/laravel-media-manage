<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CkEditorController extends Controller
{
    public function index(Request $request)
    {
        if ($request->hasFile('upload')) {

            // Folder
            $uploadPath = public_path('ckeditor-image');

            // Create folder if missing
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0777, true, true);
            }

            // Filename
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = md5(time()) . '.' . $extension;

            // Upload
            $request->file('upload')->move($uploadPath, $fileName);

            // Public URL
            $url = asset('ckeditor-image/' . $fileName);

            // CKEditor 5 REQUIRED RESPONSE
            return response()->json([
                "uploaded" => true,
                "url" => $url
            ]);
        }

        return response()->json([
            "uploaded" => false,
            "error" => ["message" => "Image not uploaded"]
        ]);
    }
}
