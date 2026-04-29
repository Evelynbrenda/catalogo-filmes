<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-xl border border-red-500 bg-red-600 px-5 py-3 text-xs font-semibold uppercase tracking-[0.25em] text-white transition duration-150 ease-in-out hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:ring-offset-0 active:bg-red-700']) }}>
    {{ $slot }}
</button>
