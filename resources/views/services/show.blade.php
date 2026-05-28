@extends('layouts.app')

@section('title', $service->title)
@section('meta_description', $service->short_description)

@section('content')

<section class="pt-16 pb-20">
    <div class="max-w-6xl mx-auto px-6">
        <div class="max-w-4xl mx-auto">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-[#888888] mb-8" data-aos="fade-up">
                <a href="{{ route('home') }}" class="hover:text-[#111111]">Home</a>
                <span>/</span>
                <a href="{{ route('services.index') }}" class="hover:text-[#111111]">Services</a>
                <span>/</span>
                <span class="text-[#111111]">{{ $service->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- Main content --}}
                <div class="lg:col-span-2">
                    <div class="w-14 h-14 rounded-2xl bg-[#4F46E5]/10 flex items-center justify-center mb-6" data-aos="fade-up">
                        @include('partials.icon', ['name' => $service->icon, 'class' => 'w-7 h-7 text-[#4F46E5]'])
                    </div>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-[#111111] tracking-tight mb-4" data-aos="fade-up" data-aos-delay="80">
                        {{ $service->title }}
                    </h1>

                    <p class="text-base text-[#666666] leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="120">
                        {{ $service->short_description }}
                    </p>

                    <div class="prose prose-sm max-w-none text-[#444444] leading-relaxed mb-10" data-aos="fade-up" data-aos-delay="160">
                        {!! nl2br(e($service->description)) !!}
                    </div>

                    @if($service->features && count($service->features))
                    <div data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-[#888888] mb-4">What's Included</h3>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($service->features as $feature)
                                <li class="flex items-center gap-3 text-sm text-[#444444]">
                                    <span class="w-5 h-5 rounded-full bg-green-100 flex-shrink-0 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <aside class="space-y-5">
                    {{-- Pricing card --}}
                    <div class="bg-white border border-[#E5E4E0] rounded-2xl p-6" data-aos="fade-up" data-aos-delay="100">
                        @if($service->price_from)
                            <div class="text-xs text-[#888888] mb-1">Starting from</div>
                            <div class="text-4xl font-extrabold text-[#111111] mb-1">${{ number_format($service->price_from, 0) }}</div>
                            <div class="text-xs text-[#888888] mb-6">Final price depends on scope</div>
                        @else
                            <div class="text-lg font-semibold text-[#111111] mb-6">Custom Pricing</div>
                        @endif
                        <a href="{{ route('contact.index') }}?service={{ urlencode($service->title) }}" class="btn-primary w-full justify-center mb-3">
                            Hire Me for This
                        </a>
                        <a href="https://wa.me/923348214425?text={{ urlencode('Hi, I\'m interested in: ' . $service->title) }}" target="_blank" class="btn-outline w-full justify-center text-xs">
                            Chat on WhatsApp
                        </a>
                    </div>

                    {{-- Trust signals --}}
                    <div class="bg-white border border-[#E5E4E0] rounded-2xl p-5 space-y-3">
                        @foreach(['Clean Laravel code', 'SQA tested before delivery', 'Responsive on all devices', 'Post-launch support'] as $point)
                            <div class="flex items-center gap-2 text-xs text-[#444444]">
                                <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ $point }}
                            </div>
                        @endforeach
                    </div>
                </aside>

            </div>

            {{-- Related services --}}
            @if($related->count())
            <div class="mt-16 pt-10 border-t border-[#E5E4E0]" data-aos="fade-up">
                <h3 class="text-lg font-bold text-[#111111] mb-6">Other Services You May Need</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($related as $r)
                    <a href="{{ route('services.show', $r->slug) }}" class="card flex items-center gap-3 group hover:border-[#4F46E5]/30">
                        <div class="w-9 h-9 rounded-lg bg-[#4F46E5]/10 flex-shrink-0 flex items-center justify-center">
                            @include('partials.icon', ['name' => $r->icon, 'class' => 'w-4 h-4 text-[#4F46E5]'])
                        </div>
                        <span class="text-sm font-medium text-[#111111] group-hover:text-[#4F46E5] transition-colors">{{ $r->title }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
</section>

@endsection
