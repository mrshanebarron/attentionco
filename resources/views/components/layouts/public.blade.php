<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Attention Co' }} — Attention Co</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|space-grotesk:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-ink-950 text-white font-sans" x-data="{ mobileMenu: false }">

    <nav class="fixed top-0 inset-x-0 z-50 bg-ink-950/80 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-electric-500 rounded-lg flex items-center justify-center group-hover:bg-electric-400 transition-colors">
                            <span class="font-display font-bold text-white text-lg">A</span>
                        </div>
                        <span class="font-display font-bold text-lg tracking-tight">attention co</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('services.index') }}" class="text-sm text-ink-300 hover:text-white transition-colors {{ request()->routeIs('services.*') ? 'text-white' : '' }}">Services</a>
                    <a href="{{ route('projects.index') }}" class="text-sm text-ink-300 hover:text-white transition-colors {{ request()->routeIs('projects.*') ? 'text-white' : '' }}">Work</a>
                    <a href="{{ route('about') }}" class="text-sm text-ink-300 hover:text-white transition-colors {{ request()->routeIs('about') ? 'text-white' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-5 py-2.5 bg-electric-500 text-white text-sm font-semibold rounded-lg hover:bg-electric-400 transition-colors">Get in Touch</a>
                </div>
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenu = !mobileMenu" class="text-ink-300 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div x-show="mobileMenu" x-transition class="md:hidden bg-ink-900 border-t border-white/5">
            <div class="px-4 py-4 space-y-2">
                <a href="{{ route('services.index') }}" class="block px-4 py-3 text-ink-200 hover:text-white hover:bg-white/5 rounded-lg">Services</a>
                <a href="{{ route('projects.index') }}" class="block px-4 py-3 text-ink-200 hover:text-white hover:bg-white/5 rounded-lg">Work</a>
                <a href="{{ route('about') }}" class="block px-4 py-3 text-ink-200 hover:text-white hover:bg-white/5 rounded-lg">About</a>
                <a href="{{ route('contact') }}" class="block px-4 py-3 bg-electric-500 text-white font-semibold rounded-lg text-center mt-2">Get in Touch</a>
            </div>
        </div>
    </nav>

    <main class="pt-20">
        {{ $slot }}
    </main>

    <footer class="bg-ink-950 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-electric-500 rounded-lg flex items-center justify-center">
                            <span class="font-display font-bold text-white text-lg">A</span>
                        </div>
                        <span class="font-display font-bold text-lg tracking-tight">attention co</span>
                    </div>
                    <p class="text-ink-400 text-sm leading-relaxed max-w-sm">A marketing and media agency that builds brands people actually pay attention to. Based in South Africa, working everywhere.</p>
                </div>
                <div>
                    <h4 class="font-display font-semibold text-sm text-ink-200 mb-4">Navigation</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('services.index') }}" class="text-ink-400 hover:text-white transition-colors">Services</a></li>
                        <li><a href="{{ route('projects.index') }}" class="text-ink-400 hover:text-white transition-colors">Work</a></li>
                        <li><a href="{{ route('about') }}" class="text-ink-400 hover:text-white transition-colors">About</a></li>
                        <li><a href="{{ route('contact') }}" class="text-ink-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-display font-semibold text-sm text-ink-200 mb-4">Connect</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#" class="text-ink-400 hover:text-white transition-colors">Instagram</a></li>
                        <li><a href="#" class="text-ink-400 hover:text-white transition-colors">LinkedIn</a></li>
                        <li><a href="#" class="text-ink-400 hover:text-white transition-colors">Behance</a></li>
                        <li><a href="mailto:hello@attentionco.za" class="text-ink-400 hover:text-white transition-colors">hello@attentionco.za</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-xs text-ink-500">&copy; {{ date('Y') }} Attention Co. All rights reserved.</p>
                <p class="text-xs text-ink-500">Johannesburg &middot; Cape Town &middot; Durban</p>
            </div>
        </div>
    </footer>

</body>
</html>
