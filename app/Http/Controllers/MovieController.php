<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogRequest;
use App\Http\Resources\MovieResource;
use App\Models\Genre;
use App\Models\Movie;

class MovieController extends Controller
{
    public function index(CatalogRequest $request)
    {
        $filters = $request->validated();
        $query = Movie::query()->with('genres')->search($filters['search'] ?? null);
        if (! empty($filters['genre'])) {
            $query->whereHas('genres', fn ($q) => $q->where('slug', $filters['genre']));
        }
        if (! empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }
        match ($filters['sort'] ?? 'rating') {
            'year' => $query->orderByDesc('year')->orderBy('id'),
            'title' => $query->orderBy('title')->orderBy('id'),
            default => $query->orderByDesc('rating_avg')->orderBy('id'),
        };
        if ($request->is('api/*')) {
            return MovieResource::collection($query->paginate(12)->withQueryString());
        }

        return view('movies.index', [
            'movies' => $query->paginate(12)->withQueryString(),
            'genres' => Genre::orderBy('name')->get(),
            'years' => Movie::select('year')->distinct()->orderByDesc('year')->pluck('year'),
        ]);
    }

    public function show(string $slug)
    {
        return view('movies.show', ['movie' => Movie::with('genres')->where('slug', $slug)->firstOrFail()]);
    }
}
