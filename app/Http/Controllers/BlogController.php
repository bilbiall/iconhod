<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->with(['media', 'category'])->get();

        return view('pages.blog.index', [
            'featured' => $posts->first(),
            'posts' => $posts,
            'categories' => PostCategory::whereIn('id', $posts->pluck('post_category_id'))->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $query = Post::where('slug', $slug)->with(['media', 'category', 'author']);
        // Admins can preview drafts
        $post = auth()->user()?->canAccessPanel(filament()->getPanel('admin')) ? $query->firstOrFail() : $query->published()->firstOrFail();

        return view('pages.blog.show', [
            'post' => $post,
            'related' => Post::published()->whereKeyNot($post->id)->with(['media', 'category'])
                ->orderByRaw('post_category_id = ? desc', [$post->post_category_id])->take(2)->get(),
        ]);
    }
}
