<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // Tampilkan form buat artikel baru
    public function create()
    {
        return view('articles.create');
    }

    // Simpan artikel baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'excerpt' => 'required',
            'content' => 'required',
            'image' => 'required|image|mimes:jpg,png,jpeg,webp|max:2048'
        ]);

        // ⬇️ INI TEMPATNYA (UPLOAD GAMBAR)
    $imagePath = $request->file('image')->store('articles', 'public');

        // Simpan data artikel
        Article::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'status' => 'published',
            'image' => $imagePath, // simpan path lengkap relatif storage
            'published_at' => now(),
        ]);

        return redirect('/')->with('success', 'Artikel berhasil ditambahkan!');
    }

    // Method baru: tampilkan semua artikel
    public function index()
    {
        $articles = Article::all(); // ambil semua artikel
        return view('articles.index', compact('articles'));
    }
}
