<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name', 'Kochbuch') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fonts
        @livewireStyles
    </head>
    <body class="min-h-screen bg-[#fbf8f3] font-sans text-stone-900 antialiased">
        <div class="flex min-h-screen flex-col">
            <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-[#fbf8f3]/90 backdrop-blur">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8" x-data="{ open: false }">
                    <a href="{{ route('recipes.index') }}" class="group flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-amber-600 text-white shadow-sm shadow-amber-900/20 transition group-hover:bg-amber-700">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 10h16" />
                                <path d="M5 10v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8" />
                                <path d="M8 7a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3H8V7Z" />
                                <path d="M2 10h20" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-lg leading-tight font-semibold tracking-tight text-stone-900">Kochbuch</span>
                            <span class="block text-xs text-stone-500">Rezepte, die schmecken</span>
                        </span>
                    </a>

                    <nav class="hidden items-center gap-1 md:flex">
                        <a href="{{ route('recipes.index') }}" class="nav-link {{ request()->routeIs('recipes.*') ? 'nav-link-active' : '' }}">Rezepte</a>
                        @auth
                            <a href="{{ route('ingredients.index') }}" class="nav-link {{ request()->routeIs('ingredients.*') ? 'nav-link-active' : '' }}">Zutaten</a>
                            <a href="{{ route('favorites.index') }}" class="nav-link {{ request()->routeIs('favorites.*') ? 'nav-link-active' : '' }}">Favoriten</a>
                            <a href="{{ route('recipes.create') }}" class="btn-primary ml-3">
                                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z" />
                            </svg>
                            Neues Rezept
                        </a>
                            <form method="POST" action="{{ route('logout') }}" class="ml-2">
                                @csrf
                                <button type="submit" class="nav-link">{{ auth()->user()->name }} · Abmelden</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" wire:navigate class="nav-link">Anmelden</a>
                            <a href="{{ route('register') }}" wire:navigate class="btn-primary ml-2">Registrieren</a>
                        @endauth
                    </nav>

                    <button type="button" class="btn-ghost md:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-label="Menü öffnen">
                        <svg x-show="!open" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="open" x-cloak class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6 6 18" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity class="absolute inset-x-4 top-full mt-2 rounded-2xl border border-stone-200 bg-white p-3 shadow-lg md:hidden">
                        <a href="{{ route('recipes.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-100">Rezepte</a>
                        @auth
                            <a href="{{ route('ingredients.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-100">Zutaten</a>
                            <a href="{{ route('favorites.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-100">Favoriten</a>
                            <a href="{{ route('recipes.create') }}" class="btn-primary mt-2 w-full">Neues Rezept</a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                                @csrf
                                <button type="submit" class="btn-secondary w-full">Abmelden</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" wire:navigate class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-100">Anmelden</a>
                            <a href="{{ route('register') }}" wire:navigate class="btn-primary mt-2 w-full">Registrieren</a>
                        @endauth
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 4500)"
                    class="mx-auto mt-6 w-full max-w-7xl px-4 sm:px-6 lg:px-8"
                >
                    <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                        <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                        <p class="flex-1">{{ session('status') }}</p>
                        <button type="button" class="text-emerald-600 hover:text-emerald-800" @click="show = false" aria-label="Hinweis schließen">&times;</button>
                    </div>
                </div>
            @endif

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
                {{ $slot }}
            </main>

            <footer class="border-t border-stone-200/80 py-8">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 text-sm text-stone-500 sm:flex-row sm:px-6 lg:px-8">
                    <p>&copy; {{ date('Y') }} Kochbuch. Mit Liebe gekocht.</p>
                    <p class="flex items-center gap-1.5">
                        Gebaut mit
                        <span class="font-medium text-stone-700">Laravel</span>,
                        <span class="font-medium text-stone-700">Livewire</span> &
                        <span class="font-medium text-stone-700">Tailwind</span>
                    </p>
                </div>
            </footer>
        </div>

        <div
            x-data="{ notices: [] }"
            x-on:notify.window="
                const id = Date.now() + Math.random();
                notices.push({ id, text: $event.detail.message });
                setTimeout(() => notices = notices.filter((notice) => notice.id !== id), 4500);
            "
            class="pointer-events-none fixed inset-x-0 top-20 z-50 flex flex-col items-center gap-2 px-4"
            role="status"
            aria-live="polite"
        >
            <template x-for="notice in notices" :key="notice.id">
                <div x-transition class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-lg">
                    <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                    <span x-text="notice.text"></span>
                </div>
            </template>
        </div>

        @livewireScripts
    </body>
</html>
