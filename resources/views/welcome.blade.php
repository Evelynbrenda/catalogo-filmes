<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Catalogo de Filmes') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="overflow-x-hidden bg-black text-zinc-100 antialiased">
        <div class="relative min-h-screen bg-black">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(220,38,38,0.26),transparent_28%),radial-gradient(circle_at_bottom_right,rgba(37,99,235,0.18),transparent_24%),linear-gradient(180deg,#050505_0%,#000_42%,#020617_100%)]"></div>
            <div class="absolute inset-0 opacity-20 [background-image:linear-gradient(rgba(255,255,255,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:72px_72px]"></div>

            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-6 sm:px-8 lg:px-10">
                <header class="flex items-center justify-between rounded-full border border-white/10 bg-black/35 px-5 py-3 backdrop-blur-md">
                    <div>
                        <p class="display-font text-2xl tracking-[0.28em] text-white sm:text-3xl">CATÁLOGO</p>
                        <p class="text-[0.65rem] uppercase tracking-[0.35em] text-zinc-500 sm:text-xs">Seu universo de filmes</p>
                    </div>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-500">
                                Meus filmes
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-zinc-100 transition hover:border-red-500/40 hover:bg-white/10">
                                Entrar
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-500">
                                    Criar conta
                                </a>
                            @endif
                        @endauth
                    </div>
                </header>

                <main class="flex flex-1 items-center py-12 sm:py-16 lg:py-20">
                    <div class="grid w-full gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(320px,0.9fr)] lg:items-center">
                        <section class="max-w-3xl">
                            <p class="text-xs font-semibold uppercase tracking-[0.45em] text-red-500 sm:text-sm">
                                Bem-vindo ao Catálogo de Filmes
                            </p>
                            <h1 class="display-font mt-4 text-6xl leading-[0.9] text-white sm:text-7xl lg:text-8xl">
                                Seu cinema,
                                <span class="text-red-500">do seu jeito.</span>
                            </h1>
                            <p class="mt-6 max-w-2xl text-lg leading-8 text-zinc-300 sm:text-xl">
                                Organize seus filmes favoritos com energia de blockbuster, destaque os melhores da coleção e monte uma vitrine com clima urbano, ágil e heroico.
                            </p>

                            <div class="mt-8 flex flex-wrap gap-3">
                                @auth
                                    <a href="{{ route('movies.index') }}" class="rounded-full bg-red-600 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white transition hover:bg-red-500">
                                        Cadastrar filme
                                    </a>
                                    <a href="{{ route('dashboard') }}" class="rounded-full border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-zinc-100 transition hover:border-white/25 hover:bg-white/10">
                                        Ver catálogo
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="rounded-full bg-red-600 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white transition hover:bg-red-500">
                                        Começar agora
                                    </a>
                                    <a href="{{ route('login') }}" class="rounded-full border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-zinc-100 transition hover:border-white/25 hover:bg-white/10">
                                        Ja tenho conta
                                    </a>
                                @endauth
                            </div>

                            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm">
                                    <p class="display-font text-4xl text-red-500">01</p>
                                    <p class="mt-2 text-sm uppercase tracking-[0.25em] text-zinc-400">Catálogo visual</p>
                                    <p class="mt-3 text-sm leading-6 text-zinc-300">Capas, descrição, gênero e nota em uma exibição elegante e cinematográfica.</p>
                                </div>
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm">
                                    <p class="display-font text-4xl text-blue-400">02</p>
                                    <p class="mt-2 text-sm uppercase tracking-[0.25em] text-zinc-400">Favoritos</p>
                                    <p class="mt-3 text-sm leading-6 text-zinc-300">Marque os filmes mais importantes com destaque rápido em um clique.</p>
                                </div>
                                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-sm">
                                    <p class="display-font text-4xl text-cyan-300">03</p>
                                    <p class="mt-2 text-sm uppercase tracking-[0.25em] text-zinc-400">Controle total</p>
                                    <p class="mt-3 text-sm leading-6 text-zinc-300">Edite, remova e organize sua coleção com fluidez de ponta a ponta.</p>
                                </div>
                            </div>
                        </section>

                        <section class="relative">
                            <div class="absolute -left-6 top-12 hidden h-24 w-24 rounded-full bg-red-600/20 blur-3xl sm:block"></div>
                            <div class="absolute -right-4 bottom-8 hidden h-32 w-32 rounded-full bg-blue-500/10 blur-3xl sm:block"></div>

                            <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-zinc-950/85 p-5 shadow-2xl shadow-black/60 backdrop-blur-md sm:p-6">
                                <div class="absolute inset-0 opacity-20 [background-image:radial-gradient(circle_at_center,transparent_62%,rgba(255,255,255,0.12)_63%,transparent_64%),linear-gradient(60deg,transparent_48%,rgba(255,255,255,0.06)_49%,rgba(255,255,255,0.06)_51%,transparent_52%),linear-gradient(-60deg,transparent_48%,rgba(255,255,255,0.06)_49%,rgba(255,255,255,0.06)_51%,transparent_52%)]"></div>
                                <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-red-600/20 to-transparent"></div>

                                <div class="relative">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Em destaque</p>
                                            <h2 class="display-font mt-2 text-4xl text-white">Noite de filme</h2>
                                        </div>
                                        <div class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-red-400">
                                            Favoritos
                                        </div>
                                    </div>

                                    <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-white/10 bg-black/40">
                                        <div class="relative h-56 bg-[linear-gradient(135deg,rgba(220,38,38,0.9),rgba(30,64,175,0.6)),radial-gradient(circle_at_top,rgba(255,255,255,0.22),transparent_42%)]">
                                            <div class="absolute inset-0 opacity-20 [background-image:linear-gradient(transparent_48%,rgba(255,255,255,0.18)_49%,rgba(255,255,255,0.18)_51%,transparent_52%),linear-gradient(90deg,transparent_48%,rgba(255,255,255,0.18)_49%,rgba(255,255,255,0.18)_51%,transparent_52%)] [background-size:120px_120px]"></div>
                                            <div class="absolute inset-0 flex items-end justify-between p-5">
                                                <div>
                                                    <p class="text-sm uppercase tracking-[0.35em] text-zinc-200/70">Referência urbana</p>
                                                    <h3 class="display-font mt-3 text-5xl text-white">SPIDER-MAN</h3>
                                                </div>
                                                <div class="rounded-full border border-white/20 bg-black/25 px-4 py-2 text-sm font-semibold text-white backdrop-blur-sm">
                                                    Nota 9.1
                                                </div>
                                            </div>
                                        </div>

                                        <div class="space-y-4 p-5">
                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <h3 class="text-2xl font-semibold text-white">Across the Spider-Verse</h3>
                                                    <p class="mt-1 text-sm text-zinc-400">Estilo, velocidade e energia visual como referencia para a experiencia.</p>
                                                </div>
                                                <div class="rounded-full border border-red-500/30 bg-red-500/15 px-3 py-2 text-red-400">
                                                    <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap gap-2 text-xs font-medium text-zinc-200">
                                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">Acao</span>
                                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">Visual forte</span>
                                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">Favorito</span>
                                            </div>

                                            <div class="grid gap-3 sm:grid-cols-2">
                                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                                    <p class="text-xs uppercase tracking-[0.3em] text-zinc-500">Colecao ativa</p>
                                                    <p class="mt-2 text-3xl font-semibold text-white">128</p>
                                                    <p class="mt-1 text-sm text-zinc-400">filmes organizados</p>
                                                </div>
                                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                                    <p class="text-xs uppercase tracking-[0.3em] text-zinc-500">Curadoria</p>
                                                    <p class="mt-2 text-3xl font-semibold text-white">24</p>
                                                    <p class="mt-1 text-sm text-zinc-400">favoritos em destaque</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
