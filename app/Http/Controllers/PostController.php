<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\FileService;
use App\Models\Post;

class PostController extends Controller
{
    use FileService;

     public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::where('user_id', auth()->id())->get();
         return view('post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

         $data = $request->all();
        $data['user_id'] = auth()->id();
        $post = Post::create($data);
        if ($post) {
            $tableName = $post->getTable();
            $filePath = 'uploads/' . $tableName;
            $fileData = $this->uploadFile($filePath,true);
            if ($fileData && isset($fileData['original'])) {
                $fileData = [$fileData];
            }
            if ($fileData) {
                $post->update(['files_field' => $fileData]);
            }
            return redirect()->route('manage-post.index');
        }

        return redirect()->back()->withInput();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $item = Post::findOrFail($id);
        if ($item->files_field) {
            $this->deleteFile($item->files_field);
        }
        $this->deleteImagesFromHtml($item->description);
        $item->delete();
        return redirect()->back();
    }
}
