<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-zinc-100 leading-tight">
            {{ $movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($movie)
                <section class="overflow-hidden rounded-lg border border-white/10 bg-zinc-950 shadow-sm">
                    <div class="p-6">
                        @if ($movie->cover_image)
                            <img
                                src="{{ asset('storage/' . $movie->cover_image) }}"
                                alt="Capa de {{ $movie->title }}"
                                class="mb-4 h-96 w-full rounded-xl object-cover"
                            >
                        @endif

                        <div class="flex flex-wrap gap-4 text-sm">
                            @if ($movie->release_year)
                                <span class="rounded-full border border-white/15 bg-black/40 px-4 py-2">
                                    {{ $movie->release_year }}
                                </span>
                            @endif
                            @if ($movie->genre)
                                <span class="rounded-full border border-white/15 bg-black/40 px-4 py-2">
                                    {{ $movie->genre }}
                                </span>
                            @endif
                            @if ($movie->rating)
                                <span class="rounded-full border border-white/15 bg-black/40 px-4
                                    py-2">
                                    Nota {{ $movie->rating }}
                                </span>
                            @endif
                        </div>
                        @if ($movie->description)
                            <p class="mt-5 max-w-2xl text-base leading-7 text-zinc-200">
                                {{ $movie->description }}
                            </p>
                        @endif
                        @if ($movie->director)
                            <p class="mt-4 text-sm text-zinc-300">
                                Direcao: {{ $movie->director }}
                            </p>
                        @endif

                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            @include('movies.partials.favorite-button', [
                                'movie' => $movie,
                                'isFavorite' => $isFavorite,
                                'label' => $isFavorite ? 'Favorito' : 'Favoritar',
                            ])

                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'edit-movie')"
                                class="rounded-md bg-red-600 px-4 py-2 text-white"
                            >
                                Editar filme
                            </button>

                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'delete-movie')"
                                class="rounded-md bg-red-700 px-4 py-2 text-white"
                            >
                                Excluir filme
                            </button>
                            <button onclick="window.location='{{ route('dashboard') }}'" class="rounded-md bg-gray-600 px-4 py-2 text-white">
                                Voltar para lista
                            </button>
                        </div>
                    </div>
                </section>
            @else
                <p class="text-center text-zinc-400">Filme não encontrado.</p>
            @endif
        </div>
    </div>
    @include('movies.partials.modal-edit')
    @include('movies.partials.modal-delete')
</x-app-layout>
