<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = collect(json_decode(
            File::get(resource_path('data/blogs.json')),true,512,JSON_THROW_ON_ERROR));

        if ($category = request('category')) {
            $blogs = $blogs->where('category', $category)->values();
        }

        $featuredPost = $blogs->firstWhere('featured', true) ?? $blogs->first();
        $posts = $featuredPost
            ? $blogs->reject(fn($post) => ($post['featured'] ?? false) || $post['id'] === $featuredPost['id'])->values()
            : collect();

        return view('frontend.pages.blogs.index', compact('featuredPost', 'posts'));
    }

    public function show($slug)
    {
        $blogs = collect(json_decode(
            File::get(resource_path('data/blogs.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        ));

        $blog = $blogs->firstWhere('slug', $slug);
        abort_if(!$blog, 404);

        return view('frontend.pages.blogs.show', compact('blog'));
    }
}
