<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-zinc-100 transition ease-in-out duration-150 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-red-500/40 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
