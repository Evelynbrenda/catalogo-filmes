<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-xl border border-red-500 bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-white transition ease-in-out duration-150 hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/50']) }}>
    {{ $slot }}
</button>
