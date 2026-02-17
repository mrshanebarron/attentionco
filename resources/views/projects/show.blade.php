<x-layouts.public :title="$project->title">

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-electric-900/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1 text-sm text-ink-400 hover:text-electric-400 transition-colors mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                All Work
            </a>
            <div class="flex flex-wrap items-center gap-3 mb-4">
                @if($project->service)<span class="text-xs bg-electric-500/10 text-electric-400 px-2.5 py-1 rounded-full font-medium">{{ $project->service->name }}</span>@endif
                <span class="text-xs text-ink-500">{{ $project->industry }}</span>
                <span class="text-xs text-ink-600">&middot;</span>
                <span class="text-xs text-ink-500">{{ $project->client_name }}</span>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl font-bold max-w-3xl">{{ $project->title }}</h1>
            <p class="mt-4 text-lg text-ink-300 max-w-2xl">{{ $project->excerpt }}</p>
        </div>
    </section>

    @if($project->metrics)
        <section class="border-y border-white/5 bg-ink-900/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-wrap justify-center gap-8 sm:gap-16">
                    @foreach($project->metrics as $metric)
                        <div class="text-center">
                            <div class="font-display font-bold text-xl text-electric-400">{{ $metric }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 space-y-16">
            @if($project->challenge)
                <div>
                    <h2 class="font-display font-bold text-2xl mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-electric-500/10 rounded-lg flex items-center justify-center text-electric-400 text-sm font-mono">01</span>
                        The Challenge
                    </h2>
                    <p class="text-ink-300 leading-relaxed text-lg">{{ $project->challenge }}</p>
                </div>
            @endif

            @if($project->approach)
                <div>
                    <h2 class="font-display font-bold text-2xl mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-electric-500/10 rounded-lg flex items-center justify-center text-electric-400 text-sm font-mono">02</span>
                        Our Approach
                    </h2>
                    <p class="text-ink-300 leading-relaxed text-lg">{{ $project->approach }}</p>
                </div>
            @endif

            @if($project->results)
                <div>
                    <h2 class="font-display font-bold text-2xl mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-accent-400/10 rounded-lg flex items-center justify-center text-accent-400 text-sm font-mono">03</span>
                        The Results
                    </h2>
                    <p class="text-ink-300 leading-relaxed text-lg">{{ $project->results }}</p>
                </div>
            @endif

            @if($project->testimonials->isNotEmpty())
                <div class="bg-ink-800/50 border border-white/5 rounded-2xl p-10">
                    @php $testimonial = $project->testimonials->first(); @endphp
                    <svg class="w-8 h-8 text-electric-500/30 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <blockquote class="text-ink-200 text-lg leading-relaxed mb-6">{{ $testimonial->content }}</blockquote>
                    <div>
                        <div class="font-semibold">{{ $testimonial->client_name }}</div>
                        <div class="text-sm text-ink-500">{{ $testimonial->client_title }}, {{ $testimonial->client_company }}</div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="border-t border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <h2 class="font-display font-bold text-2xl mb-8">More work</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($related as $p)
                        <a href="{{ route('projects.show', $p) }}" class="group bg-ink-800/30 border border-white/5 rounded-2xl p-8 hover:border-electric-500/20 transition-all">
                            <div class="flex items-center gap-2 mb-3">
                                @if($p->service)<span class="text-xs bg-electric-500/10 text-electric-400 px-2.5 py-1 rounded-full font-medium">{{ $p->service->name }}</span>@endif
                                <span class="text-xs text-ink-500">{{ $p->client_name }}</span>
                            </div>
                            <h3 class="font-display font-bold text-lg group-hover:text-electric-300 transition-colors">{{ $p->title }}</h3>
                            <p class="mt-2 text-sm text-ink-400">{{ $p->excerpt }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

</x-layouts.public>
