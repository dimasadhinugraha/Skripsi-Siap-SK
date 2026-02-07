<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::published()
            ->latest()
            ->paginate(10);

        return view('news.index', compact('news'));
    }

    public function show(News $news)
    {
        // Only show published news
        if (!$news->isPublished()) {
            abort(404);
        }

        // Get related news (same category first, then fallback to latest)
        $relatedNews = News::published()
            ->where('slug', '!=', $news->slug)
            ->where('category', $news->category)
            ->latest()
            ->take(3)
            ->get();

        // If not enough related news from same category, get latest news
        if ($relatedNews->count() < 3) {
            $additionalNews = News::published()
                ->where('slug', '!=', $news->slug)
                ->whereNotIn('slug', $relatedNews->pluck('slug'))
                ->latest()
                ->take(3 - $relatedNews->count())
                ->get();
            
            $relatedNews = $relatedNews->merge($additionalNews);
        }

        return view('news.show', compact('news', 'relatedNews'));
    }
}
