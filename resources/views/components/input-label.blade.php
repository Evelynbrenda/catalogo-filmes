@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-2 block text-sm font-medium uppercase tracking-[0.2em] text-zinc-300']) }}>
    {{ $value ?? $slot }}
</label>
