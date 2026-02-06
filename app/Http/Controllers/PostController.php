<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\SettingSeo;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('articles.index', [
            'seo' => SettingSeo::first(),
            'articles' => Article::where('status', 'published')->get()
        ]);
    }

    public function show(Article $post)
    {
        return view('articles.show', [
            'seo' => SettingSeo::first(),
            'article' => $post
        ]);
    }
}
