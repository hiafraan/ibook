<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $blogs = Post::where('status', 'published')->get();
        return view('frontend.index', compact('blogs'));
    }

    public function show($id)
    {
        $blog = Post::where('id', $id)->where('status', 'published')->firstOrFail();
        return view('frontend.show', compact('blog'));
    }
}
