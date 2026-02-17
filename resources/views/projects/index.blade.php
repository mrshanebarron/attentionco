<x-layouts.public title="Work">

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-electric-900/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-3">Our Work</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold max-w-3xl">Every project tells a story. Here are some of our favourites.</h1>
        </div>
    </section>

    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="group relative bg-ink-800/30 border border-white/5 rounded-2xl overflow-hidden hover:border-electric-500/20 transition-all {{ $loop->first ? 'md:col-span-2' : '' }}">
                        <div class="aspect-[{{ $loop->first ? '21/9' : '16/10' }}] bg-gradient-to-br from-electric-900/20 to-ink-800 flex items-center justify-center">
                            <span class="font-display text-8xl font-bold text-white/[0.03] group-hover:text-white/[0.06] transition-colors">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="p-8">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                @if($project->service)<span class="text-xs bg-electric-500/10 text-electric-400 px-2.5 py-1 rounded-full font-medium">{{ $project->service->name }}</span>@endif
                                <span class="text-xs text-ink-500">{{ $project->industry }}</span>
                                <span class="text-xs text-ink-600">&middot;</span>
                                <span class="text-xs text-ink-500">{{ $project->client_name }}</span>
                            </div>
                            <h2 class="font-display font-bold text-xl sm:text-2xl group-hover:text-electric-300 transition-colors">{{ $project->title }}</h2>
                            <p class="mt-2 text-ink-400 leading-relaxed">{{ $project->excerpt }}</p>
                            @if($project->metrics)
                                <div class="mt-4 flex flex-wrap gap-3">
                                    @foreach(array_slice($project->metrics, 0, 3) as $metric)
                                        <span class="text-xs bg-accent-400/10 text-accent-300 px-2.5 py-1 rounded-full font-medium">{{ $metric }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
