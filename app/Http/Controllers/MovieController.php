<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();

        return view('movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'director' => ['nullable', 'string', 'max:255'],
            'release_year' => ['nullable', 'integer'],
            'genre' => ['nullable', 'string', 'max:255'],
            'rating' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('movies', 'public');
        }

        Movie::create($validated);

        return redirect()->route('movies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        $movies = Movie::all();
        $isFavorite = auth()->user()->userWhoFavorites()->where('movie_id', $movie->id)->exists();

        return view('movies.show', compact('movie', 'movies', 'isFavorite'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        return redirect()->route('movies.show', $movie);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validateWithBag('updateMovie', [
            'title' => ['required', 'string', 'max:255'],
            'director' => ['nullable', 'string', 'max:255'],
            'release_year' => ['nullable', 'integer'],
            'genre' => ['nullable', 'string', 'max:255'],
            'rating' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($movie->cover_image) {
                Storage::disk('public')->delete($movie->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')->store('movies', 'public');
        }

        $movie->update($validated);

        return redirect()
            ->route('movies.show', $movie)
            ->with('status', 'movie-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        if ($movie->cover_image) {
            Storage::disk('public')->delete($movie->cover_image);
        }

        $movie->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'movie-deleted');
    }

    public function toggleFavorite(Movie $movie)
    {
        $user = auth()->user();

        if ($user->userWhoFavorites()->where('movie_id', $movie->id)->exists()) {
            $user->userWhoFavorites()->detach($movie->id);
            $message = 'Filme removido dos favoritos.';
        } else {
            $user->userWhoFavorites()->attach($movie->id);
            $message = 'Filme adicionado aos favoritos.';
        }

        return redirect()->back()->with('status', $message);
    }
}
