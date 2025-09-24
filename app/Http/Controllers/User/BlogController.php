<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\View\View;
use App\Models\PostCategory;

class BlogController extends Controller
{
    public function index()
    {
        return view('user.blog.index');
    }

    public function datatable(): JsonResponse
    {

        return DataTables::of(Post::query()->with('user')
            ->orderBy('created_at', 'desc')
            ->where('user_id', auth()->id()))

            ->addColumn('actions', function ($blog) {
                return view('user.blog.partials.actions', compact('blog'));
            })

            ->rawColumns(['action'])
            ->make(true);
    }

     public function create(): View
    {
        $categories = PostCategory::all();

        return view('user.blog.create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
       
        $validated = $request->validate([
            'author' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'content' => 'required|string',
            'category' => 'required|exists:post_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $post = new Post();
        $post->author = $validated['author'];
        $post->title = $validated['title'];
        $post->slug = $validated['slug'];
        $post->content = $validated['content'];
        $post->user_id = auth()->id();
        $post->category_id = $validated['category'];
        $post->image = null; 
        

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public'); 
            $post->image = $path; 
        }

        $post->save();

        return redirect()->route('user.blog.index')->with('success', 'Post created successfully.');
    }

    public function edit($id): View
    {
        $post = Post::findOrFail($id);
       
        $categories = PostCategory::all();

        return view('user.blog.edit', [
            'post' => $post,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'author' => 'required|string|max:255',
            'title' => 'required',
            'slug' => 'required|unique:posts,slug,' . $post->id,
            'content' => 'required',
        ]);

        $post->update($validated);

        return redirect()->route('user.blog.index')->with('success', 'Post updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {

        $post = Post::findOrFail($id);

        if ($post->user_id !== auth()->id()) {
            return redirect()->route('user.blog.index')->with('error', 'You are not authorized');
        }
        $post->delete();

        return redirect()->route('user.blog.index')->with('success', 'Post deleted successfully.');
    }
}
