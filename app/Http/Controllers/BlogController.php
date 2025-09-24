<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Post;

class BlogController extends Controller
{
 
    public function index(): View
    {
        $posts = Post::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        // ->get();

        return view('guest.posts.index', ['posts' => $posts]);
       
    }

}
