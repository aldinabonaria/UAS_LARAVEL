<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\SettingSeo;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'seo' => SettingSeo::first(),
            'banners' => Banner::where('is_active',1)->get(),
            'articles' => Article::where('status','published')->latest()->limit(6)->get()
        ]);
    }
}
