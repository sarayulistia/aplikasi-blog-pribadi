<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Display a listing of the published articles.
     */
    public function index(Request $request)
    {
        $query = Article::with(['user', 'category'])
            ->where('status', 'published');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        // Category filter
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $articles = $query->latest()->paginate(9)->withQueryString();
        
        // Fetch all categories that have at least one published article, or just all categories.
        // The PDF says: "Filter artikel berdasarkan kategori." So displaying all categories is appropriate.
        $categories = Category::orderBy('name')->get();

        return view('public.index', compact('articles', 'categories'));
    }

    /**
     * Display the specified published article.
     */
    public function show($slug)
    {
        $article = Article::with(['user', 'category', 'comments' => function($q) {
                $q->latest();
            }])
            ->where('slug', $slug)
            ->firstOrFail();

        // If the article is draft, only allow the owner to preview it. Otherwise abort 404.
        if ($article->status === 'draft') {
            if (!auth()->check() || auth()->id() !== $article->user_id) {
                abort(404, 'Artikel tidak ditemukan.');
            }
        }

        return view('public.show', compact('article'));
    }

    /**
     * Store a comment for the article.
     */
    public function storeComment(Request $request, Article $article)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'required|string|max:5000',
        ]);

        $article->comments()->create([
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
        ]);

        return redirect()->route('public.show', $article->slug)
            ->with('success', 'Komentar Anda berhasil dikirim.');
    }
}
