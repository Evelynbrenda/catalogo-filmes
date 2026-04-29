<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->string('search'));
        $genre = trim((string) $request->string('genre'));

        $genres = Movie::query()
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->orderBy('genre')
            ->pluck('genre')
            ->unique()
            ->values();

        $movies = Movie::query()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%' . $search . '%'))
            ->when($genre !== '', fn ($query) => $query->where('genre', $genre))
            ->latest()
            ->get();

        $featuredMovie = $movies->firstWhere('cover_image', '!=', null) ?? $movies->first();
        $otherMovies = $featuredMovie
            ? $movies->reject(fn (Movie $movie) => $movie->id === $featuredMovie->id)
            : collect();
        $favoriteMovieIds = auth()->user()->userWhoFavorites()->pluck('movies.id')->all();

        return view('dashboard', compact(
            'movies',
            'featuredMovie',
            'otherMovies',
            'favoriteMovieIds',
            'search',
            'genre',
            'genres',
        ));
    }
}
