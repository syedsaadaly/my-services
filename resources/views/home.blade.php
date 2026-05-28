@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ============================================================
     HERO SECTION
============================================================ --}}
<section class="relative overflow-hidden pt-20 pb-24 md:pt-28 md:pb-32">
    {{-- Dot-grid background --}}
    <div class="absolute inset-0 -z-10" aria-hidden="true">
        <svg class="absolute inset-0 w-full h-full opacity-[0.035]" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="dot-pattern" x="0" y="0" width="28" height="28" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="#4F46E5"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#dot-pattern)"/>
        </svg>
        {{-- Soft glow blobs --}}
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#4F46E5]/8 rounded-full blur-3xl -translate-y-1/3 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-[#4F46E5]/5 rounded-full blur-3xl translate-y-1/3 -translate-x-1/4"></div>
    </div>

    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="max-w-xl">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 bg-white border border-[#E5E4E0] rounded-full px-4 py-1.5 text-xs font-medium text-[#4F46E5] mb-6" data-aos="fade-up">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                Available for new projects
            </div>

            <h1 class="text-4xl md:text-6xl font-extrabold text-[#111111] leading-tight tracking-tight mb-6" data-aos="fade-up" data-aos-delay="100">
                Premium Laravel &amp; PHP Development —
                <span class="text-[#4F46E5]">Built to Perform.</span>
            </h1>

            <p class="text-lg text-[#444444] leading-relaxed mb-10 max-w-2xl" data-aos="fade-up" data-aos-delay="200">
                I build scalable web applications, custom CMS platforms, and robust APIs that drive real business results.
                Clean code. Bug-free deployments. On time.
            </p>

            <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('contact.index') }}" class="btn-primary">
                    Start a Project
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('services.index') }}" class="btn-outline">
                    View Services
                </a>
            </div>

            {{-- Stats --}}
            <div class="flex flex-wrap gap-8 mt-14 pt-10 border-t border-[#E5E4E0]" data-aos="fade-up" data-aos-delay="400">
                <div>
                    <div class="text-3xl font-bold text-[#111111]">2+</div>
                    <div class="text-sm text-[#888888] mt-0.5">Years Experience</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-[#111111]">15+</div>
                    <div class="text-sm text-[#888888] mt-0.5">Projects Delivered</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-[#111111]">100%</div>
                    <div class="text-sm text-[#888888] mt-0.5">Client Satisfaction</div>
                </div>
            </div>
        </div>

        {{-- Right: Decorative illustration --}}
        <div class="hidden lg:flex items-center justify-center" data-aos="fade-left" data-aos-delay="200">
            <div class="relative w-full max-w-sm">
                {{-- Glowing card backdrop --}}
                <div class="absolute inset-0 bg-[#4F46E5]/10 rounded-3xl blur-2xl scale-110"></div>

                {{-- Illustration card --}}
                <div class="relative bg-white border border-[#E5E4E0] rounded-3xl p-8 shadow-xl">
                    {{-- Browser bar decoration --}}
                    <div class="flex items-center gap-1.5 mb-5">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                        <div class="flex-1 ml-2 h-5 bg-[#F9F8F5] rounded-md flex items-center px-2">
                            <span class="text-[10px] text-[#888888]">services.test</span>
                        </div>
                    </div>

                    {{-- Code lines --}}
                    <div class="space-y-2.5 font-mono text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-[#888888] select-none w-4">1</span>
                            <span class="text-[#4F46E5] font-semibold">class</span>
                            <span class="text-amber-600 font-semibold">ServiceController</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#888888] select-none w-4">2</span>
                            <span class="text-[#888888]">{</span>
                        </div>
                        <div class="flex items-center gap-2 pl-4">
                            <span class="text-[#888888] select-none w-4">3</span>
                            <span class="text-[#4F46E5]">public function</span>
                            <span class="text-green-600">index()</span>
                        </div>
                        <div class="flex items-center gap-2 pl-4">
                            <span class="text-[#888888] select-none w-4">4</span>
                            <span class="text-[#888888]">{</span>
                        </div>
                        <div class="flex items-center gap-2 pl-8 bg-[#4F46E5]/5 -mx-2 px-2 py-0.5 rounded">
                            <span class="text-[#888888] select-none w-4">5</span>
                            <span class="text-[#444444]">return</span>
                            <span class="text-amber-600">Service</span>
                            <span class="text-[#444444]">::active()-></span>
                            <span class="text-green-600">get()</span>
                        </div>
                        <div class="flex items-center gap-2 pl-4">
                            <span class="text-[#888888] select-none w-4">6</span>
                            <span class="text-[#888888]">}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#888888] select-none w-4">7</span>
                            <span class="text-[#888888]">}</span>
                        </div>
                    </div>

                    {{-- Bottom badges --}}
                    <div class="flex flex-wrap gap-2 mt-6 pt-5 border-t border-[#E5E4E0]">
                        @foreach(['Laravel 13', 'PHP 8.3', 'MySQL', 'REST API'] as $badge)
                            <span class="bg-[#4F46E5]/8 text-[#4F46E5] text-[10px] font-semibold px-2.5 py-1 rounded-full">{{ $badge }}</span>
                        @endforeach
                    </div>
                </div>

                {{-- Floating accent dots --}}
                <div class="absolute -top-3 -right-3 w-6 h-6 bg-[#4F46E5] rounded-full opacity-60"></div>
                <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-[#4F46E5] rounded-full opacity-40"></div>
                <div class="absolute top-1/2 -right-5 w-3 h-3 bg-amber-400 rounded-full opacity-70"></div>
            </div>
        </div>

        </div>{{-- end grid --}}
    </div>
</section>

{{-- ============================================================
     TECH STACK STRIP
============================================================ --}}
<section class="border-y border-[#E5E4E0] bg-white py-5">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
            <span class="text-xs text-[#888888] font-medium uppercase tracking-widest mr-2">Built with</span>
            @foreach(['Laravel', 'PHP 8.3', 'MySQL', 'CSS', 'JavaScript', 'REST APIs'] as $tech)
                <span class="text-sm font-semibold text-[#444444]">{{ $tech }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     SERVICES SECTION
============================================================ --}}
<section class="py-20 md:py-28">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3" data-aos="fade-up">What I Offer</p>
                <h2 class="section-heading" data-aos="fade-up" data-aos-delay="100">Services Tailored<br>to Your Needs</h2>
            </div>
            <a href="{{ route('services.index') }}" class="btn-outline self-start md:self-auto" data-aos="fade-up">
                View All Services →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $index => $service)
            <article class="card group" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                <div class="w-11 h-11 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center mb-5">
                    @include('partials.icon', ['name' => $service->icon])
                </div>
                <h3 class="text-base font-semibold text-[#111111] mb-2">{{ $service->title }}</h3>
                <p class="text-sm text-[#666666] leading-relaxed mb-5">{{ $service->short_description }}</p>
                @if($service->price_from)
                    <div class="text-xs text-[#888888] mb-4">Starting from <span class="font-semibold text-[#111111]">${{ number_format($service->price_from, 0) }}</span></div>
                @endif
                <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#4F46E5] group-hover:gap-2 transition-all duration-150">
                    Learn more
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     WHY CHOOSE ME SECTION
============================================================ --}}
<section class="py-20 bg-[#111111] text-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="max-w-xl mb-14">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3" data-aos="fade-up">Why Work With Me</p>
            <h2 class="text-3xl md:text-4xl font-bold tracking-tight" data-aos="fade-up" data-aos-delay="100">Agency-Grade Quality,<br>Freelancer Flexibility.</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            $reasons = [
                ['icon' => 'shield-check', 'title' => 'SQA Tested', 'desc' => 'Every delivery goes through rigorous manual testing. No broken links, no layout bugs, no surprises.'],
                ['icon' => 'zap', 'title' => 'Clean Code', 'desc' => 'Laravel best practices, proper architecture, and maintainable code you can hand over to any developer.'],
                ['icon' => 'clock', 'title' => 'On-Time Delivery', 'desc' => 'I respect deadlines. You get a clear timeline upfront and regular progress updates throughout.'],
                ['icon' => 'message-circle', 'title' => 'Clear Communication', 'desc' => 'No technical jargon. Plain-English updates. I keep you in the loop every step of the way.'],
            ];
            @endphp
            @foreach($reasons as $i => $reason)
            <div class="border border-white/10 rounded-2xl p-6" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center mb-4">
                    @include('partials.icon', ['name' => $reason['icon'], 'class' => 'w-5 h-5 text-[#4F46E5]'])
                </div>
                <h3 class="font-semibold text-white mb-2">{{ $reason['title'] }}</h3>
                <p class="text-sm text-gray-400 leading-relaxed">{{ $reason['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     PROCESS SECTION
============================================================ --}}
<section class="py-20 md:py-28">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-14">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3" data-aos="fade-up">How It Works</p>
            <h2 class="section-heading" data-aos="fade-up" data-aos-delay="100">Simple 3-Step Process</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
            $steps = [
                ['num' => '01', 'title' => 'Discovery Call', 'desc' => 'We discuss your project requirements, timeline, and goals. I ask the right questions to understand exactly what you need.'],
                ['num' => '02', 'title' => 'Development', 'desc' => 'I build your project using clean Laravel architecture, with regular check-ins so you\'re always informed.'],
                ['num' => '03', 'title' => 'Testing & Launch', 'desc' => 'Thorough QA testing across all devices before a smooth, confident launch. Post-launch support included.'],
            ];
            @endphp
            @foreach($steps as $i => $step)
            <div class="relative" data-aos="fade-up" data-aos-delay="{{ $i * 120 }}">
                <div class="text-6xl font-extrabold text-[#4F46E5]/10 mb-4 leading-none">{{ $step['num'] }}</div>
                <h3 class="text-lg font-semibold text-[#111111] mb-2">{{ $step['title'] }}</h3>
                <p class="text-sm text-[#666666] leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     TESTIMONIALS SECTION
============================================================ --}}
@if($testimonials->isNotEmpty())
<section class="py-20 md:py-28 bg-[#F9F8F5]">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-14">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3" data-aos="fade-up">Client Feedback</p>
            <h2 class="section-heading" data-aos="fade-up" data-aos-delay="100">What Clients Say</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $i => $testimonial)
            <div class="bg-white border border-[#E5E4E0] rounded-2xl p-6 flex flex-col" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                {{-- Stars --}}
                <div class="flex gap-0.5 text-amber-400 text-base mb-4">
                    @for($s = 1; $s <= 5; $s++)
                        <span>{{ $s <= $testimonial->rating ? '★' : '☆' }}</span>
                    @endfor
                </div>

                {{-- Content --}}
                <p class="text-sm text-[#444444] leading-relaxed flex-1">"{{ $testimonial->content }}"</p>

                {{-- Client --}}
                <div class="flex items-center gap-3 mt-6 pt-5 border-t border-[#E5E4E0]">
                    <div class="w-9 h-9 rounded-full bg-[#4F46E5]/10 flex items-center justify-center text-sm font-bold text-[#4F46E5] flex-shrink-0">
                        {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-[#111111]">{{ $testimonial->name }}</div>
                        @if($testimonial->role || $testimonial->company)
                            <div class="text-xs text-[#888888]">
                                {{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' @ ') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     CTA SECTION
============================================================ --}}
<section class="py-16 md:py-20">
    <div class="max-w-6xl mx-auto px-6">
        <div class="bg-[#4F46E5] rounded-3xl px-8 md:px-14 py-14 md:py-16 text-center text-white" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready to Build Something Great?</h2>
            <p class="text-indigo-200 text-base mb-8 max-w-lg mx-auto">Let's discuss your project and see how I can help you ship it faster, cleaner, and more securely.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 bg-white text-[#4F46E5] font-semibold px-7 py-3.5 rounded-full hover:bg-gray-50 transition-colors text-sm">
                    Start a Project
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="https://wa.me/923348214425" target="_blank" class="inline-flex items-center gap-2 bg-white/10 text-white border border-white/20 font-semibold px-7 py-3.5 rounded-full hover:bg-white/20 transition-colors text-sm">
                    Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
