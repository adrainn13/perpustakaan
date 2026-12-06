<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Post::with('buku')
            ->where('picture', '!=', '')
            ->whereNotNull('picture')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('gallery.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bukus = Buku::orderBy('judul')->get();

        return view('gallery.create', compact('bukus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id'     => 'required|exists:books,id',
            'title'       => 'required|max:200',
            'description' => 'required',
            'picture'     => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('picture');
        $filenameSimpan = uniqid() . time() . '.' . $file->extension();
        $file->storeAs('posts_image', $filenameSimpan, 'public');

        $post = new Post;
        $post->buku_id = $request->input('buku_id');
        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->picture = $filenameSimpan;
        $post->save();

        return redirect()->route('gallery.index')->with('success', 'Berhasil menambahkan data baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('gallery.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        $bukus = Buku::orderBy('judul')->get();

        return view('gallery.edit', compact('post', 'bukus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'buku_id'     => 'required|exists:books,id',
            'title'       => 'required|max:200',
            'description' => 'required',
            'picture'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            if ($post->picture) {
                Storage::disk('public')->delete('posts_image/' . $post->picture);
            }
            $file = $request->file('picture');
            $filenameSimpan = uniqid() . time() . '.' . $file->extension();
            $file->storeAs('posts_image', $filenameSimpan, 'public');
            $post->picture = $filenameSimpan;
        }
        $post->buku_id = $request->input('buku_id');
        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->save();

        return redirect()->route('gallery.index')->with('success', 'Berhasil mengubah data');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->picture) {
            Storage::disk('public')->delete('posts_image/' . $post->picture);
        }

        $post->delete();

        return redirect()->route('gallery.index')->with('success', 'Berhasil menghapus data');
    }
}
