<x-layouts.public title="Home">

    {{-- Hero --}}
    <section class="relative min-h-[90vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-ink-950 via-ink-900 to-electric-900/20"></div>
        <div class="absolute top-1/4 right-0 w-96 h-96 bg-electric-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-1/4 w-72 h-72 bg-electric-600/5 rounded-full blur-3xl"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="max-w-4xl">
                <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 rounded-full px-4 py-1.5 mb-8">
                    <span class="w-2 h-2 bg-accent-400 rounded-full animate-pulse"></span>
                    <span class="text-xs text-ink-300 font-medium">Marketing & Media Agency</span>
                </div>
                <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold leading-[1.05] tracking-tight">
                    We build brands people
                    <span class="text-electric-400">actually</span>
                    pay attention to.
                </h1>
                <p class="mt-6 text-lg sm:text-xl text-ink-300 max-w-2xl leading-relaxed">Strategy, design, digital, content. From Johannesburg to everywhere your audience lives. We don't do average — and neither should your brand.</p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center px-7 py-3.5 bg-electric-500 text-white font-semibold rounded-lg hover:bg-electric-400 transition-colors">
                        See Our Work
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-7 py-3.5 border border-white/20 text-white font-semibold rounded-lg hover:bg-white/5 transition-colors">Start a Project</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="bg-ink-900/50 border-y border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-16">
                <div>
                    <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-2">What We Do</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold">Full-service, not full of it.</h2>
                </div>
                <a href="{{ route('services.index') }}" class="text-sm text-ink-400 hover:text-electric-400 transition-colors flex items-center gap-1">
                    All services <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $service)
                    <a href="{{ route('services.show', $service) }}" class="group bg-ink-800/50 border border-white/5 rounded-2xl p-8 hover:bg-ink-800 hover:border-electric-500/30 transition-all">
                        <div class="w-12 h-12 bg-electric-500/10 rounded-xl flex items-center justify-center mb-5 group-hover:bg-electric-500/20 transition-colors">
                            <svg class="w-6 h-6 text-electric-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $service->icon }}"/></svg>
                        </div>
                        <h3 class="font-display font-bold text-lg mb-2">{{ $service->name }}</h3>
                        <p class="text-sm text-ink-400 leading-relaxed">{{ $service->excerpt }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Work --}}
    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-16">
                <div>
                    <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-2">Selected Work</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold">Results, not just renders.</h2>
                </div>
                <a href="{{ route('projects.index') }}" class="text-sm text-ink-400 hover:text-electric-400 transition-colors flex items-center gap-1">
                    All projects <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="group relative bg-ink-800/30 border border-white/5 rounded-2xl overflow-hidden hover:border-electric-500/30 transition-all">
                        <div class="aspect-[4/3] bg-gradient-to-br from-electric-900/30 to-ink-800 flex items-center justify-center">
                            <span class="font-display text-6xl font-bold text-white/5 group-hover:text-white/10 transition-colors">{{ $loop->iteration }}</span>
                        </div>
                        <div class="p-7">
                            <div class="flex items-center gap-2 mb-3">
                                @if($project->service)<span class="text-xs bg-electric-500/10 text-electric-400 px-2.5 py-1 rounded-full font-medium">{{ $project->service->name }}</span>@endif
                                <span class="text-xs text-ink-500">{{ $project->industry }}</span>
                            </div>
                            <h3 class="font-display font-bold text-lg mb-2 group-hover:text-electric-300 transition-colors">{{ $project->title }}</h3>
                            <p class="text-sm text-ink-400 leading-relaxed">{{ $project->excerpt }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    @if($testimonials->isNotEmpty())
    <section class="bg-ink-900/50 border-y border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-2 text-center">Clients Say</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-center mb-16">Don't take our word for it.</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($testimonials as $testimonial)
                    <div class="bg-ink-800/50 border border-white/5 rounded-2xl p-8">
                        <svg class="w-8 h-8 text-electric-500/30 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        <blockquote class="text-ink-200 text-sm leading-relaxed mb-6">{{ $testimonial->content }}</blockquote>
                        <div>
                            <div class="font-semibold text-sm">{{ $testimonial->client_name }}</div>
                            <div class="text-xs text-ink-500">{{ $testimonial->client_title }}, {{ $testimonial->client_company }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="relative bg-gradient-to-br from-electric-600 to-electric-800 rounded-3xl p-12 sm:p-16 overflow-hidden">
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3 blur-2xl"></div>
                <div class="relative max-w-2xl">
                    <h2 class="font-display text-3xl sm:text-4xl font-bold">Ready to get noticed?</h2>
                    <p class="mt-4 text-electric-100/80 text-lg">Tell us what you're building. We'll tell you how to make it impossible to ignore.</p>
                    <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center px-7 py-3.5 bg-white text-electric-700 font-bold rounded-lg hover:bg-electric-50 transition-colors">
                        Start a Conversation
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-layouts.public>
