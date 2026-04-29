<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-zinc-100 leading-tight">Cadastre um novo filme</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">

            <div class="overflow-hidden rounded-lg border border-white/10 bg-zinc-950 shadow-sm ">
                <form method="post" action="{{ route('movies.store') }}" class="p-6 border-b border-white/10"
                    enctype="multipart/form-data">
                    @csrf

                    <div>
                        <p class="text-lg font-semibold text-zinc-100">Titulo</p>
                        <input type="text" name="title" placeholder="Enter movie title" class="netflix-input mt-2"
                            value="{{ old('title') }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <p class="text-lg font-semibold text-zinc-100">Diretor</p>
                        <input type="text" name="director" placeholder="Enter director name"
                            class="netflix-input mt-2" value="{{ old('director') }}">
                        @error('director')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <p class="text-lg font-semibold text-zinc-100">Genero</p>
                        <input type="text" name="genre" placeholder="Enter movie genre" class="netflix-input mt-2"
                            value="{{ old('genre') }}">
                        @error('genre')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <p class="text-lg font-semibold text-zinc-100">Ano de Lançamento</p>
                        <input type="number" name="release_year" placeholder="Filter by release year"
                            class="netflix-input mt-2" value="{{ old('release_year') }}">
                        @error('release_year')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <p class="text-lg font-semibold text-zinc-100">Avaliação</p>
                        <input type="number" name="rating" placeholder="Filter by rating" class="netflix-input mt-2"
                            value="{{ old('rating') }}">
                        @error('rating')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <p class="text-lg font-semibold text-zinc-100">Descrição</p>
                        <input type="text" name="description" placeholder="Filter by description"
                            class="netflix-input mt-2" value="{{ old('description') }}">
                        @error('description')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <p class="text-lg font-semibold text-zinc-100">Capa do Filme</p>
                        <input type="file" name="cover_image" accept="image/*"
                            class="mt-2 block w-full text-sm text-zinc-300 file:mr-4 file:rounded-md file:border-0 file:bg-red-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-red-500">
                        @error('cover_image')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror

                        <div class="flex justify-end">
                            <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-white">Salvar</button>
                        </div>


                </form>

            </div>
        </div>
    </div>
</x-app-layout>
