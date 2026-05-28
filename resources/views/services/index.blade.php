@extends('layouts.app')

@section('title', 'Services')
@section('meta_description', 'Explore all Laravel & PHP web development services — custom apps, CMS, APIs, database optimization, bug fixing, and maintenance.')

@section('content')

<section class="pt-16 pb-10">
    <div class="max-w-6xl mx-auto px-6">
        <div class="max-w-2xl" data-aos="fade-up">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3">What I Offer</p>
            <h1 class="section-heading mb-4">Services Built for Real Business Outcomes</h1>
            <p class="text-[#666666] text-base leading-relaxed">
                Every service is backed by clean Laravel code, thorough QA testing, and a commitment to delivering on time.
            </p>
        </div>
    </div>
</section>

<section class="pb-24">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($services as $index => $service)
            <article class="card flex gap-5" data-aos="fade-up" data-aos-delay="{{ ($index % 2) * 80 }}">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center">
                    @include('partials.icon', ['name' => $service->icon])
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-base font-semibold text-[#111111] mb-1.5">{{ $service->title }}</h2>
                    <p class="text-sm text-[#666666] leading-relaxed mb-4">{{ $service->short_description }}</p>
                    @if($service->features && count($service->features))
                        <ul class="space-y-1 mb-4">
                            @foreach(array_slice($service->features, 0, 3) as $feature)
                                <li class="flex items-center gap-2 text-xs text-[#666666]">
                                    <svg class="w-3.5 h-3.5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="flex items-center justify-between">
                        @if($service->price_from)
                            <span class="text-xs text-[#888888]">From <span class="font-semibold text-[#111111]">${{ number_format($service->price_from, 0) }}</span></span>
                        @else
                            <span></span>
                        @endif
                        <a href="{{ route('services.show', $service->slug) }}" class="text-xs font-semibold text-[#4F46E5] hover:text-[#4338CA] inline-flex items-center gap-1">
                            Details →
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Bottom CTA --}}
        <div class="mt-16 bg-white border border-[#E5E4E0] rounded-2xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6" data-aos="fade-up">
            <div>
                <h3 class="text-xl font-bold text-[#111111] mb-1">Not sure which service you need?</h3>
                <p class="text-sm text-[#666666]">Tell me about your project and I'll recommend the best approach.</p>
            </div>
            <a href="{{ route('contact.index') }}" class="btn-primary whitespace-nowrap">Get Free Consultation</a>
        </div>
    </div>
</section>

@endsection
