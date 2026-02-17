<x-layouts.public title="About">

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-electric-900/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-3">About Us</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold max-w-3xl">We're a team that cares about the work more than the awards.</h1>
            <p class="mt-6 text-lg text-ink-300 max-w-2xl leading-relaxed">Attention Co was founded on a simple premise: the best marketing comes from understanding people, not just platforms. We're strategists, designers, storytellers, and builders based in Johannesburg — working with brands that want to mean something.</p>
        </div>
    </section>

    <section class="border-y border-white/5 bg-ink-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div>
                    <div class="w-12 h-12 bg-electric-500/10 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-electric-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Strategy First</h3>
                    <p class="text-sm text-ink-400 leading-relaxed">We don't start with deliverables. We start with questions. Who are you talking to? What do they need to hear? Why should they care? The answers shape everything.</p>
                </div>
                <div>
                    <div class="w-12 h-12 bg-electric-500/10 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-electric-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/></svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Craft Over Hype</h3>
                    <p class="text-sm text-ink-400 leading-relaxed">We'd rather build one thing beautifully than ten things fast. Every pixel, every word, every campaign is held to a standard that makes us proud to put our name on it.</p>
                </div>
                <div>
                    <div class="w-12 h-12 bg-electric-500/10 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-electric-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Results That Matter</h3>
                    <p class="text-sm text-ink-400 leading-relaxed">We measure success by business outcomes, not vanity metrics. If it doesn't move the needle — more leads, more revenue, more recognition — we rethink the approach.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-3">The Team</p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold mb-16">The people behind the pixels.</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($team as $member)
                    <div class="group">
                        <div class="aspect-[3/4] bg-ink-800 rounded-2xl overflow-hidden mb-4">
                            @if($member->photo)
                                <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-ink-700">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                            @endif
                        </div>
                        <h3 class="font-display font-bold">{{ $member->name }}</h3>
                        <p class="text-sm text-electric-400">{{ $member->role }}</p>
                        <p class="text-sm text-ink-400 mt-2 leading-relaxed">{{ Str::limit($member->bio, 120) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if($testimonials->isNotEmpty())
    <section class="border-t border-white/5 bg-ink-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <h2 class="font-display text-2xl font-bold mb-12 text-center">What our clients say</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($testimonials as $testimonial)
                    <div class="bg-ink-800/50 border border-white/5 rounded-2xl p-8">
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

</x-layouts.public>
