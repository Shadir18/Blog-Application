<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $title = "Post Page";
        $posts = [
            ['title' => 'Post 1', 'content' => 'Content of Post 1'],
            ['title' => 'Post 2', 'content' => 'Content of Post 2'],
            ['title' => 'Post 3', 'content' => 'Content of Post 3'],
        ];
        return view('index', compact('title', 'posts'));
    }

    public function detail()
    {
        return "<h1>Detail Page</h1>";
    }

    public function OldUrl()
    {
        return redirect()->route('new.url');
    }

    public function NewUrl()
    {
        return "<h1>New URL Page</h1>";
    }
}