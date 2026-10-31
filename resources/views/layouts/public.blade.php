<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'DevBlog') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-zinc-50 dark:bg-zinc-950 text-zinc-800 dark:text-zinc-200 min-h-screen flex flex-col antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Header Glassmorphism -->
    <header class="sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-zinc-900/80 border-b border-zinc-200/80 dark:border-zinc-800/80 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" wire:navigate class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-indigo-500/20 group-hover:scale-105 transition-transform">
                    D
                </div>
                <span class="font-bold text-lg tracking-tight text-zinc-900 dark:text-white">
                    DevBlog<span class="text-indigo-600">.</span>
                </span>
            </a>

            <nav class="flex items-center gap-3">
                <a href="/" wire:navigate class="text-xs sm:text-sm font-semibold text-zinc-600 dark:text-zinc-300 hover:text-indigo-600 dark:hover:text-white px-3 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800/60 transition">
                    Artikel
                </a>
                @auth
                    <a href="/dashboard" wire:navigate class="text-xs font-semibold px-4 py-2 bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 rounded-xl hover:opacity-90 transition shadow-sm">
                        Dashboard
                    </a>
                @else
                    <a href="/login" wire:navigate class="text-xs font-semibold px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl shadow-sm shadow-indigo-500/20 transition">
                        Masuk
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{ $slot }}
    </main>

    <!-- Footer Modern -->
    <footer class="border-t border-zinc-200/80 dark:border-zinc-800/80 bg-white/50 dark:bg-zinc-900/40 py-8 text-center text-xs text-zinc-500">
        <p>&copy; {{ date('Y') }} <span class="font-semibold text-zinc-700 dark:text-zinc-300">DevBlog</span>. Dirancang dengan presisi menggunakan Laravel, Livewire & Tailwind CSS.</p>
    </footer>
</body>
</html>
