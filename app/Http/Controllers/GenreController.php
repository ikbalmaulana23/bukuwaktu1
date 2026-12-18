<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;

class GenreController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'genre',
            'posts' => Post::filter(request(['search', 'category']))->latest()->get(),
            'category' => Category::get(),
        ];

        return view('genre', $data);
    }
}
