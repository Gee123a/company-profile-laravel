<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Elnusa Puspita Pratama') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-slate-950 text-white antialiased relative overflow-x-hidden">
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute inset-0 bg-slate-950/85 z-10"></div>
            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1920"
                 class="w-full h-full object-cover opacity-40"
                 alt="Construction Site">
        </div>

        <div class="relative z-20 min-h-screen flex flex-col justify-center items-center px-4 py-10">
            <a href="/" class="flex items-center gap-3 mb-6 group">
                <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-xl group-hover:bg-emerald-500/25 transition">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <div class="text-xl font-bold tracking-tight text-white">Elnusa Puspita Pratama</div>
                    <div class="text-xs text-emerald-400 uppercase tracking-widest">Engineering & Contractor Portal</div>
                </div>
            </a>

            <div class="w-full sm:max-w-md p-1 rounded-3xl bg-gradient-to-br from-emerald-500/30 to-slate-800/40 backdrop-blur-xl ring-1 ring-white/15 shadow-2xl">
                <div class="bg-slate-900/95 rounded-[1.4rem] px-6 py-7 sm:px-8 border border-white/5">
                    {{ $slot }}
                </div>
            </div>

            <div class="mt-6 text-xs text-slate-400 flex items-center gap-4">
                <a href="/" class="hover:text-emerald-400 transition">← Back to Website</a>
                <span>·</span>
                <span>Protected by Supabase Auth</span>
            </div>
        </div>
    </body>
</html>
