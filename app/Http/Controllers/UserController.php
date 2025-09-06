<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function index()
    {
        // Ambil artikel terbaru, bisa sesuaikan limit
        $articles = Article::orderBy('published_at', 'desc')->take(5)->get();
        // Ambil kategori tips
        $tipsCategory = Category::where('slug', 'tips')->first();

        // Berita Pilihan → ambil 3 artikel terbaru
        $featuredArticles = Article::latest()->take(3)->get();

        // Tips Bermain → cek apakah kategori tips ada
        $tipsArticles = collect();
        if ($tipsCategory) {
            $tipsArticles = Article::where('category_id', $tipsCategory->id)
                ->latest()
                ->take(2)
                ->get();
        }
        return view('welcome', compact('articles', 'featuredArticles', 'tipsArticles'));

    }
    public function details($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $mostRead = Article::orderBy('view', 'desc')->take(2)->get();

        return view('details', compact('article', 'mostRead'));
    }
}
