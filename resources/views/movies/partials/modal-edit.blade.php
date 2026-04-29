<x-modal name="edit-movie" :show="$errors->updateMovie->isNotEmpty()" max-width="2xl" focusable>
    <form method="POST" action="{{ route('movies.update', $movie) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="border-b border-white/10 px-6 py-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold text-zinc-100">Editar filme</h2>
                    <p class="mt-1 text-sm text-zinc-400">Atualize as informações principais do catálogo.</p>
                </div>

                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'edit-movie')"
                    class="rounded-full border border-white/10 p-2 text-zinc-400 transition hover:border-white/30 hover:text-white"
                    aria-label="Fechar modal"
                >
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="px-6 py-6">
            @if ($movie->cover_image)
                <div class="mb-6">
                    <p class="mb-3 text-sm font-medium text-zinc-300">Capa atual</p>
                    <img
                        src="{{ asset('storage/' . $movie->cover_image) }}"
                        alt="Capa atual de {{ $movie->title }}"
                        class="h-56 w-40 rounded-xl border border-white/10 object-cover shadow-lg shadow-black/30"
                    >
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="edit_title" class="block text-sm font-medium text-zinc-300">Título</label>
                    <input
                        type="text"
                        name="title"
                        id="edit_title"
                        value="{{ old('title', $movie->title) }}"
                        class="netflix-input mt-1 w-full"
                    >
                    @error('title', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit_director" class="block text-sm font-medium text-zinc-300">Diretor</label>
                    <input
                        type="text"
                        name="director"
                        id="edit_director"
                        value="{{ old('director', $movie->director) }}"
                        class="netflix-input mt-1 w-full"
                    >
                    @error('director', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit_genre" class="block text-sm font-medium text-zinc-300">Gênero</label>
                    <input
                        type="text"
                        name="genre"
                        id="edit_genre"
                        value="{{ old('genre', $movie->genre) }}"
                        class="netflix-input mt-1 w-full"
                    >
                    @error('genre', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit_release_year" class="block text-sm font-medium text-zinc-300">Ano de lançamento</label>
                    <input
                        type="number"
                        name="release_year"
                        id="edit_release_year"
                        value="{{ old('release_year', $movie->release_year) }}"
                        class="netflix-input mt-1 w-full"
                    >
                    @error('release_year', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit_rating" class="block text-sm font-medium text-zinc-300">Avaliação</label>
                    <input
                        type="number"
                        step="0.1"
                        name="rating"
                        id="edit_rating"
                        value="{{ old('rating', $movie->rating) }}"
                        class="netflix-input mt-1 w-full"
                    >
                    @error('rating', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="edit_description" class="block text-sm font-medium text-zinc-300">Descrição</label>
                    <textarea
                        name="description"
                        id="edit_description"
                        rows="4"
                        class="netflix-input mt-1 w-full"
                    >{{ old('description', $movie->description) }}</textarea>
                    @error('description', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="edit_cover_image" class="block text-sm font-medium text-zinc-300">Capa do filme</label>
                    <input
                        type="file"
                        name="cover_image"
                        id="edit_cover_image"
                        accept="image/*"
                        class="mt-1 block w-full text-sm text-zinc-300 file:mr-4 file:rounded-md file:border-0 file:bg-red-600 file:px-4 file:py-2 file:font-medium file:text-white hover:file:bg-red-500"
                    >
                    <p class="mt-2 text-xs text-zinc-500">Escolha uma nova imagem apenas se quiser substituir a capa atual.</p>
                    @error('cover_image', 'updateMovie')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-white/10 bg-black/20 px-6 py-4">
            <button
                type="button"
                x-on:click="$dispatch('close-modal', 'edit-movie')"
                class="rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-zinc-200 transition hover:bg-white/10"
            >
                Cancelar
            </button>
            <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-500">
                Salvar alterações
            </button>
        </div>
    </form>
</x-modal>
