<x-layouts.public :title="$service->name">

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-electric-900/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1 text-sm text-ink-400 hover:text-electric-400 transition-colors mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                All Services
            </a>
            <div class="flex items-start gap-6">
                <div class="w-16 h-16 bg-electric-500/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-electric-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $service->icon }}"/></svg>
                </div>
                <div>
                    <h1 class="font-display text-4xl sm:text-5xl font-bold">{{ $service->name }}</h1>
                    <p class="mt-3 text-lg text-ink-300 max-w-2xl">{{ $service->excerpt }}</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2">
                    <div class="prose prose-invert prose-lg max-w-none">
                        <p class="text-ink-200 leading-relaxed text-lg">{{ $service->description }}</p>
                    </div>

                    @if($service->features)
                        <div class="mt-12">
                            <h3 class="font-display font-bold text-xl mb-6">What's included</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($service->features as $feature)
                                    <div class="flex items-center gap-3 bg-ink-800/30 border border-white/5 rounded-xl px-5 py-4">
                                        <svg class="w-5 h-5 text-accent-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-ink-200">{{ $feature }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($service->projects->isNotEmpty())
                        <div class="mt-16">
                            <h3 class="font-display font-bold text-xl mb-6">Related work</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                @foreach($service->projects->take(4) as $project)
                                    <a href="{{ route('projects.show', $project) }}" class="group bg-ink-800/30 border border-white/5 rounded-xl p-6 hover:border-electric-500/20 transition-all">
                                        <h4 class="font-display font-bold group-hover:text-electric-300 transition-colors">{{ $project->title }}</h4>
                                        <p class="text-sm text-ink-500 mt-1">{{ $project->client_name }} &middot; {{ $project->industry }}</p>
                                        <p class="text-sm text-ink-400 mt-2">{{ $project->excerpt }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div>
                    <div class="sticky top-28 bg-ink-800/50 border border-white/5 rounded-2xl p-8">
                        <h3 class="font-display font-bold text-lg mb-3">Start a project</h3>
                        <p class="text-sm text-ink-400 mb-6">Tell us about your goals and we'll put together a proposal within 48 hours.</p>
                        <a href="{{ route('contact') }}?service={{ $service->id }}" class="w-full inline-flex items-center justify-center px-6 py-3 bg-electric-500 text-white font-semibold rounded-lg hover:bg-electric-400 transition-colors text-sm">Get a Proposal</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.public>
