<x-modal name="delete-movie" max-width="md" focusable>
    <form method="POST" action="{{ route('movies.destroy', $movie) }}" class="p-6">
        @csrf
        @method('DELETE')

        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-500/15 text-red-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-.568-.422-1.05-.994-1.05h-2.508c-.572 0-.994.482-.994 1.05v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
            </div>

            <div class="flex-1">
                <h3 class="text-lg font-semibold text-zinc-100">Excluir filme</h3>
                <p class="mt-2 text-sm leading-6 text-zinc-300">
                    Tem certeza que deseja excluir <span class="font-semibold text-white">{{ $movie->title }}</span>?
                    Essa ação não pode ser desfeita.
                </p>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button
                type="button"
                x-on:click="$dispatch('close-modal', 'delete-movie')"
                class="rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-zinc-200 transition hover:bg-white/10"
            >
                Cancelar
            </button>
            <button
                type="submit"
                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-500"
            >
                Excluir filme
            </button>
        </div>
    </form>
</x-modal>
