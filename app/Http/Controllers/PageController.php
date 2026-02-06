<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showBySlug($slug)
    {
        // Misal untuk sementara, tampilkan view 404
        return abort(404, "Halaman $slug tidak ditemukan");
    }
}
