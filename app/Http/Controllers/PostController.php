<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('index');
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