<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-zinc-100 leading-tight">
            Visualize seus filmes cadastrados
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 overflow-hidden rounded-3xl border border-white/10 bg-zinc-950">
                <div class="border-b border-white/10 p-6">
                    <h3 class="text-2xl text-zinc-100">Buscar filmes</h3>
                    <p class="mt-2 text-sm text-zinc-400">Pesquise por título e filtre por gênero para encontrar seu proximo destaque.</p>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="grid gap-4 p-6 md:grid-cols-[minmax(0,1.5fr)_minmax(220px,0.7fr)_auto] md:items-end">
                    <div>
                        <label for="search" class="block text-sm font-medium text-zinc-300">Busca por título</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ $search }}"
                            placeholder="Ex.: Spider-Man, Batman, Duna..."
                            class="netflix-input mt-2"
                        >
                    </div>

                    <div>
                        <label for="genre" class="block text-sm font-medium text-zinc-300">Gênero</label>
                        <select name="genre" id="genre" class="netflix-input mt-2">
                            <option value="">Todos os gêneros</option>
                            @foreach ($genres as $genreOption)
                                <option value="{{ $genreOption }}" @selected($genre === $genreOption)>
                                    {{ $genreOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-md bg-red-600 px-4 py-3 text-sm font-medium text-white transition hover:bg-red-500">
                            Filtrar
                        </button>
                        @if ($search !== '' || $genre !== '')
                            <a href="{{ route('dashboard') }}" class="rounded-md border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium text-zinc-200 transition hover:bg-white/10">
                                Limpar
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($featuredMovie)
                <section class="relative overflow-hidden rounded-3xl border border-white/10 bg-zinc-950 shadow-2xl shadow-black/40">
                    @if ($featuredMovie->cover_image)
                        <img
                            src="{{ asset('storage/' . $featuredMovie->cover_image) }}"
                            alt="Capa de {{ $featuredMovie->title }}"
                            class="h-[32rem] w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-transparent"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                    @else
                        <div class="h-[32rem] w-full bg-gradient-to-br from-red-900/40 via-zinc-950 to-black"></div>
                    @endif

                    <div class="absolute inset-x-0 bottom-0 p-8 sm:p-10 lg:max-w-3xl">
                        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-red-500">
                            Filme em destaque
                        </p>
                        <h3 class="mt-3 text-5xl text-white sm:text-6xl">
                            {{ $featuredMovie->title }}
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-3 text-sm text-zinc-200">
                            @if ($featuredMovie->release_year)
                                <span class="rounded-full border border-white/15 bg-black/40 px-4 py-2">
                                    {{ $featuredMovie->release_year }}
                                </span>
                            @endif
                            @if ($featuredMovie->genre)
                                <span class="rounded-full border border-white/15 bg-black/40 px-4 py-2">
                                    {{ $featuredMovie->genre }}
                                </span>
                            @endif
                            @if ($featuredMovie->rating)
                                <span class="rounded-full border border-white/15 bg-black/40 px-4 py-2">
                                    Nota {{ $featuredMovie->rating }}
                                </span>
                            @endif
                        </div>

                        @if ($featuredMovie->description)
                            <p class="mt-5 max-w-2xl text-base leading-7 text-zinc-200">
                                {{ $featuredMovie->description }}
                            </p>
                        @endif

                        @if ($featuredMovie->director)
                            <p class="mt-4 text-sm text-zinc-300">
                                Direção: {{ $featuredMovie->director }}
                            </p>
                        @endif
                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <button onclick="window.location='{{ route('movies.show', $featuredMovie) }}'" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white">
                                Ver detalhes
                            </button>
                            @include('movies.partials.favorite-button', [
                                'movie' => $featuredMovie,
                                'isFavorite' => in_array($featuredMovie->id, $favoriteMovieIds, true),
                                'label' => null,
                            ])
                        </div>
                    </div>
                </section>
            @endif

            <div class="mt-8 overflow-hidden rounded-3xl border border-white/10 bg-zinc-950">
                <div class="border-b border-white/10 p-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <h3 class="text-2xl text-zinc-100">Mais filmes</h3>
                        @if ($search !== '' || $genre !== '')
                            <p class="text-sm text-zinc-400">
                                {{ $movies->count() }} resultado(s)
                                @if ($search !== '')
                                    para "{{ $search }}"
                                @endif
                                @if ($genre !== '')
                                    em {{ $genre }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($otherMovies as $movie)
                        <div class="rounded-2xl border border-white/10 bg-black/30 p-4">
                            <div class="mb-4 flex justify-end">
                                @include('movies.partials.favorite-button', [
                                    'movie' => $movie,
                                    'isFavorite' => in_array($movie->id, $favoriteMovieIds, true),
                                    'class' => 'shrink-0',
                                ])
                            </div>

                            @if ($movie->cover_image)
                                <img
                                    src="{{ asset('storage/' . $movie->cover_image) }}"
                                    alt="Capa de {{ $movie->title }}"
                                    class="mb-4 h-56 w-full rounded-xl object-cover"
                                >
                            @endif

                            <h4 class="text-lg font-semibold text-zinc-100">{{ $movie->title }}</h4>
                            <p class="mt-2 text-sm text-zinc-300">Diretor: {{ $movie->director ?: 'Nao informado' }}</p>
                            <p class="text-sm text-zinc-300">Ano: {{ $movie->release_year ?: 'Nao informado' }}</p>
                            <p class="text-sm text-zinc-300">Gênero: {{ $movie->genre ?: 'Nao informado' }}</p>
                            <p class="text-sm text-zinc-300">Nota: {{ $movie->rating ?: 'Nao informada' }}</p>
                            <button onclick="window.location='{{ route('movies.show', $movie) }}'" class="mt-4 rounded-md bg-red-600 px-4 py-2 text-white">
                                Ver detalhes
                            </button>
                        </div>
                    @empty
                        @if (! $featuredMovie)
                            <p class="text-zinc-400">
                                {{ $search !== '' || $genre !== '' ? 'Nenhum filme encontrado com os filtros informados.' : 'Nenhum filme cadastrado ainda.' }}
                            </p>
                        @endif
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
