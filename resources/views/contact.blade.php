<x-layouts.public title="Contact">

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-electric-900/10 to-transparent"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <p class="text-electric-400 font-semibold text-sm uppercase tracking-widest mb-3">Get in Touch</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold max-w-3xl">Let's build something worth paying attention to.</h1>
            <p class="mt-4 text-lg text-ink-300 max-w-xl">Tell us about your project. We'll respond within 24 hours with a clear next step — no generic pitch decks.</p>
        </div>
    </section>

    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2">
                    @if(session('success'))
                        <div class="mb-8 bg-accent-400/10 border border-accent-400/20 rounded-xl p-5">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-accent-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-accent-300 font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif
                    <form action="{{ route('inquiries.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-ink-200 mb-1.5">Name *</label>
                                <input type="text" name="name" id="name" required value="{{ old('name') }}" class="w-full bg-ink-800 border border-white/10 rounded-xl text-white placeholder-ink-500 focus:border-electric-500 focus:ring-electric-500 py-3 px-4" placeholder="Your name">
                                @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-ink-200 mb-1.5">Email *</label>
                                <input type="email" name="email" id="email" required value="{{ old('email') }}" class="w-full bg-ink-800 border border-white/10 rounded-xl text-white placeholder-ink-500 focus:border-electric-500 focus:ring-electric-500 py-3 px-4" placeholder="you@company.com">
                                @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="company" class="block text-sm font-medium text-ink-200 mb-1.5">Company</label>
                                <input type="text" name="company" id="company" value="{{ old('company') }}" class="w-full bg-ink-800 border border-white/10 rounded-xl text-white placeholder-ink-500 focus:border-electric-500 focus:ring-electric-500 py-3 px-4" placeholder="Your company">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-ink-200 mb-1.5">Phone</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" class="w-full bg-ink-800 border border-white/10 rounded-xl text-white placeholder-ink-500 focus:border-electric-500 focus:ring-electric-500 py-3 px-4" placeholder="+27 XX XXX XXXX">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="service_id" class="block text-sm font-medium text-ink-200 mb-1.5">What do you need?</label>
                                <select name="service_id" id="service_id" class="w-full bg-ink-800 border border-white/10 rounded-xl text-white focus:border-electric-500 focus:ring-electric-500 py-3 px-4">
                                    <option value="">Select a service</option>
                                    @foreach($services as $s)
                                        <option value="{{ $s->id }}" {{ (old('service_id') ?? request('service')) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="budget" class="block text-sm font-medium text-ink-200 mb-1.5">Budget Range</label>
                                <select name="budget" id="budget" class="w-full bg-ink-800 border border-white/10 rounded-xl text-white focus:border-electric-500 focus:ring-electric-500 py-3 px-4">
                                    <option value="">Select range</option>
                                    <option value="Under R50,000">Under R50,000</option>
                                    <option value="R50,000 - R150,000">R50,000 - R150,000</option>
                                    <option value="R150,000 - R500,000">R150,000 - R500,000</option>
                                    <option value="R500,000+">R500,000+</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-ink-200 mb-1.5">Tell us about your project *</label>
                            <textarea name="message" id="message" rows="5" required class="w-full bg-ink-800 border border-white/10 rounded-xl text-white placeholder-ink-500 focus:border-electric-500 focus:ring-electric-500 py-3 px-4" placeholder="What are you building? What problem are you solving? What does success look like?">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-electric-500 text-white font-bold rounded-xl hover:bg-electric-400 transition-colors">
                            Send Inquiry
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </button>
                    </form>
                </div>
                <div class="space-y-6">
                    <div class="bg-ink-800/50 border border-white/5 rounded-2xl p-8">
                        <h3 class="font-display font-bold text-lg mb-4">Direct Contact</h3>
                        <ul class="space-y-4 text-sm">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-electric-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                <div>
                                    <span class="text-ink-200">hello@attentionco.za</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-electric-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                <div>
                                    <span class="text-ink-200">44 Stanley Avenue</span><br>
                                    <span class="text-ink-500">Milpark, Johannesburg 2092</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-electric-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <span class="text-ink-200">Mon-Fri: 8am-6pm SAST</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-electric-500/5 border border-electric-500/10 rounded-2xl p-8">
                        <h3 class="font-display font-bold text-lg mb-2">What happens next?</h3>
                        <ol class="space-y-3 text-sm text-ink-400 mt-4">
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 bg-electric-500/20 rounded-full flex items-center justify-center text-electric-400 text-xs font-bold flex-shrink-0 mt-0.5">1</span>
                                <span>We review your brief within 24 hours</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 bg-electric-500/20 rounded-full flex items-center justify-center text-electric-400 text-xs font-bold flex-shrink-0 mt-0.5">2</span>
                                <span>A strategy call to understand your goals</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 bg-electric-500/20 rounded-full flex items-center justify-center text-electric-400 text-xs font-bold flex-shrink-0 mt-0.5">3</span>
                                <span>A tailored proposal with timeline and budget</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.public>
