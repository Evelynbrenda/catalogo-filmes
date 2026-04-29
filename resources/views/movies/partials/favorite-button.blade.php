@props([
    'movie',
    'isFavorite' => false,
    'label' => null,
    'class' => '',
])

<form method="POST" action="{{ route('movies.toggleFavorite', $movie) }}" class="{{ $class }}">
    @csrf

    <button
        type="submit"
        class="inline-flex items-center justify-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition {{ $isFavorite ? 'border-red-500/40 bg-red-500/15 text-red-400 hover:bg-red-500/20' : 'border-white/10 bg-black/40 text-zinc-200 hover:border-white/30 hover:text-white' }}"
        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
        aria-label="{{ $isFavorite ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}"
    >
        <svg
            class="h-5 w-5 {{ $isFavorite ? 'fill-current' : 'fill-none' }}"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8"
            aria-hidden="true"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M21.435 6.582a5.94 5.94 0 00-8.4 0L12 7.615l-1.035-1.033a5.94 5.94 0 00-8.4 8.4l1.033 1.035L12 24l8.402-7.983 1.033-1.035a5.94 5.94 0 000-8.4z"
            />
        </svg>

        @if ($label)
            <span>{{ $label }}</span>
        @endif
    </button>
</form>
