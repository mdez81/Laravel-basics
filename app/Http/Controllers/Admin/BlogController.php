<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Post;
use App\Models\PostCategory;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
     public function index(): View
    {
        return view('admin.blog.index');
    }

    public function datatable(): JsonResponse
    {

        return DataTables::of(Post::query()->orderBy('created_at', 'desc'))
            ->addColumn('actions', function ($blog) {
                return view('admin.blog.partials.actions', compact('blog'));
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    public function create(): View
    {
        $categories = PostCategory::all();

        return view('admin.blog.create', [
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

        return redirect()->route('admin.blog.index')->with('success', 'Post created successfully.');
    }

    public function edit($id): View
    {
        $post = Post::findOrFail($id);
       
        $categories = PostCategory::all();

        return view('admin.blog.edit', [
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

        return redirect()->route('admin.blog.index')->with('success', 'Post updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {

        $post = Post::findOrFail($id);

        if ($post->user_id !== auth()->id()) {
            return redirect()->route('admin.blog.index')->with('error', 'You are not authorized');
        }
        $post->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Post deleted successfully.');
    }
}
