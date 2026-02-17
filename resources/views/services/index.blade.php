<x-layouts.public title="Services">

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-electric-900/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-3">Our Services</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold max-w-3xl">Everything your brand needs. Nothing it doesn't.</h1>
            <p class="mt-4 text-lg text-ink-300 max-w-2xl">We're a full-service agency, but we don't believe in bloated retainers. Every engagement is scoped to what actually moves the needle.</p>
        </div>
    </section>

    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <div class="space-y-6">
                @foreach($services as $service)
                    <a href="{{ route('services.show', $service) }}" class="group flex flex-col md:flex-row md:items-center gap-6 bg-ink-800/30 border border-white/5 rounded-2xl p-8 hover:bg-ink-800/60 hover:border-electric-500/20 transition-all">
                        <div class="w-16 h-16 bg-electric-500/10 rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:bg-electric-500/20 transition-colors">
                            <svg class="w-7 h-7 text-electric-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $service->icon }}"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-1">
                                <h2 class="font-display font-bold text-xl group-hover:text-electric-300 transition-colors">{{ $service->name }}</h2>
                                <span class="text-xs text-ink-600 font-mono">0{{ $loop->iteration }}</span>
                            </div>
                            <p class="text-ink-400 leading-relaxed">{{ $service->excerpt }}</p>
                        </div>
                        <svg class="w-5 h-5 text-ink-600 group-hover:text-electric-400 flex-shrink-0 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
            <h2 class="font-display text-2xl sm:text-3xl font-bold mb-4">Not sure what you need?</h2>
            <p class="text-ink-400 max-w-lg mx-auto mb-8">Start a conversation. We'll help you figure out the right approach — no pitch deck, no pressure.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center px-7 py-3.5 bg-electric-500 text-white font-semibold rounded-lg hover:bg-electric-400 transition-colors">Let's Talk</a>
        </div>
    </section>

</x-layouts.public>
