<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()
            ->with(['categories', 'tags'])
            ->orderByDesc('published_at')
            ->paginate(9);

        $categories = Category::withCount(['posts' => fn ($q) => $q->published()])->get();

        return view('blog.index', compact('posts', 'categories'));
    }

    public function show(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->with(['categories', 'tags'])->firstOrFail();

        $related = Post::published()
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $post->categories->pluck('id')))
            ->where('id', '!=', $post->id)
            ->with('categories')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }

    public function category(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = Post::published()
            ->whereHas('categories', fn ($q) => $q->where('categories.id', $category->id))
            ->with(['categories', 'tags'])
            ->orderByDesc('published_at')
            ->paginate(9);

        $categories = Category::withCount(['posts' => fn ($q) => $q->published()])->get();

        return view('blog.category', compact('posts', 'category', 'categories'));
    }

    public function tag(string $slug): View
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $posts = Post::published()
            ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
            ->with(['categories', 'tags'])
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('blog.tag', compact('posts', 'tag'));
    }
}
