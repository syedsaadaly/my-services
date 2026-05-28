@php
    $logo        = \App\Models\SiteSetting::get('logo');
    $navServices = \App\Models\Service::active()->take(6)->get();
@endphp

<header class="sticky top-0 z-50 px-4 pt-3" id="site-header">
    {{-- ===== Floating pill nav ===== --}}
    <nav id="main-nav"
         class="max-w-6xl mx-auto flex items-center justify-between
                bg-white/80 backdrop-blur-xl
                border border-[#E5E4E0]
                rounded-2xl px-5 h-14
                shadow-sm shadow-black/[0.06]
                transition-all duration-300">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center flex-shrink-0">
            @if($logo)
                <img src="{{ asset('storage/'.$logo) }}" alt="Logo" class="h-7 w-auto object-contain">
            @else
                <span class="text-base font-extrabold tracking-tight text-[#111111]">
                    Saad<span class="text-[#4F46E5]">Dev</span>
                </span>
            @endif
        </a>

        {{-- ===== Desktop links (centre) ===== --}}
        <ul class="hidden md:flex items-center gap-1">

            {{-- Home --}}
            <li>
                <a href="{{ route('home') }}"
                   class="nav-pill {{ request()->routeIs('home') ? 'nav-pill-active' : '' }}">
                    Home
                </a>
            </li>

            {{-- Services dropdown --}}
            <li class="relative group/services">
                <button class="nav-pill flex items-center gap-1 {{ request()->routeIs('services.*') ? 'nav-pill-active' : '' }}">
                    Services
                    <svg class="w-3.5 h-3.5 text-[#888888] transition-transform duration-200 group-hover/services:rotate-180"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Mega dropdown --}}
                <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-[420px]
                            bg-white border border-[#E5E4E0] rounded-2xl shadow-2xl shadow-black/10
                            opacity-0 invisible translate-y-1
                            group-hover/services:opacity-100 group-hover/services:visible group-hover/services:translate-y-0
                            transition-all duration-200 overflow-hidden">

                    {{-- Header row --}}
                    <div class="flex items-center justify-between px-4 py-3 border-b border-[#E5E4E0] bg-[#F9F8F5]">
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-[#888888]">Services</span>
                        <a href="{{ route('services.index') }}"
                           class="text-[10px] font-semibold text-[#4F46E5] hover:text-[#4338CA] flex items-center gap-0.5">
                            View all
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    {{-- Service links grid --}}
                    <div class="grid grid-cols-2 gap-0.5 p-2">
                        @foreach($navServices as $s)
                        <a href="{{ route('services.show', $s->slug) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-[#F9F8F5] transition-colors group/item">
                            <div class="w-7 h-7 rounded-lg bg-[#4F46E5]/10 flex items-center justify-center flex-shrink-0 group-hover/item:bg-[#4F46E5]/20 transition-colors">
                                @include('partials.icon', ['name' => $s->icon, 'class' => 'w-3.5 h-3.5 text-[#4F46E5]'])
                            </div>
                            <span class="text-xs font-medium text-[#333333] group-hover/item:text-[#111111] leading-tight">{{ $s->title }}</span>
                        </a>
                        @endforeach
                    </div>

                    {{-- CTA footer --}}
                    <div class="mx-2 mb-2 mt-0.5 bg-[#4F46E5]/5 rounded-xl px-4 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#111111]">Not sure what you need?</p>
                            <p class="text-[10px] text-[#888888] mt-0.5">Get a free consultation</p>
                        </div>
                        <a href="{{ route('contact.index') }}"
                           class="text-xs font-semibold text-[#4F46E5] hover:text-[#4338CA] flex items-center gap-1 whitespace-nowrap">
                            Talk to me →
                        </a>
                    </div>
                </div>
            </li>

            {{-- About --}}
            <li>
                <a href="{{ route('about') }}"
                   class="nav-pill {{ request()->routeIs('about') ? 'nav-pill-active' : '' }}">
                    About
                </a>
            </li>

            {{-- Contact --}}
            <li>
                <a href="{{ route('contact.index') }}"
                   class="nav-pill {{ request()->routeIs('contact.*') ? 'nav-pill-active' : '' }}">
                    Contact
                </a>
            </li>
        </ul>

        {{-- ===== Right side ===== --}}
        <div class="hidden md:flex items-center gap-2">
            {{-- Availability badge --}}
            <span class="hidden lg:inline-flex items-center gap-1.5 text-[10px] font-medium text-green-700 bg-green-50 border border-green-200 rounded-full px-2.5 py-1">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                Available
            </span>

            {{-- CTA --}}
            <a href="{{ route('contact.index') }}"
               class="inline-flex items-center gap-1.5 bg-[#111111] hover:bg-[#222222]
                      text-white text-xs font-semibold
                      px-4 py-2 rounded-xl
                      transition-all duration-200 hover:shadow-lg hover:-translate-y-px">
                Hire Me
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Mobile hamburger --}}
        <button id="mobile-menu-btn"
                class="md:hidden flex items-center justify-center w-9 h-9 rounded-xl border border-[#E5E4E0] text-[#444444] hover:bg-[#F9F8F5] transition-colors"
                aria-label="Toggle menu">
            <svg id="menu-icon-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg id="menu-icon-close" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </nav>

    {{-- ===== Mobile Menu ===== --}}
    <div id="mobile-menu"
         class="hidden md:hidden max-w-6xl mx-auto mt-1.5
                bg-white border border-[#E5E4E0] rounded-2xl
                shadow-xl shadow-black/[0.06] overflow-hidden">
        <div class="p-3 space-y-0.5">
            <a href="{{ route('home') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-[#4F46E5] text-white' : 'text-[#444444] hover:bg-[#F9F8F5] hover:text-[#111111]' }} transition-colors">
                Home
            </a>
            <a href="{{ route('services.index') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('services.*') ? 'bg-[#4F46E5] text-white' : 'text-[#444444] hover:bg-[#F9F8F5] hover:text-[#111111]' }} transition-colors">
                Services
            </a>
            <a href="{{ route('about') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('about') ? 'bg-[#4F46E5] text-white' : 'text-[#444444] hover:bg-[#F9F8F5] hover:text-[#111111]' }} transition-colors">
                About
            </a>
            <a href="{{ route('contact.index') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('contact.*') ? 'bg-[#4F46E5] text-white' : 'text-[#444444] hover:bg-[#F9F8F5] hover:text-[#111111]' }} transition-colors">
                Contact
            </a>
        </div>
        <div class="px-3 pb-3">
            <a href="{{ route('contact.index') }}"
               class="flex items-center justify-center gap-2 w-full bg-[#111111] text-white text-sm font-semibold px-4 py-3 rounded-xl hover:bg-[#222222] transition-colors">
                Hire Me
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>

    {{-- Bottom padding so content isn't hidden under the floating nav --}}
    <div class="h-3"></div>
</header>

@push('scripts')
<script>
    // Mobile toggle
    const btn   = document.getElementById('mobile-menu-btn');
    const menu  = document.getElementById('mobile-menu');
    const open  = document.getElementById('menu-icon-open');
    const close = document.getElementById('menu-icon-close');

    btn.addEventListener('click', () => {
        const isHidden = menu.classList.toggle('hidden');
        open.classList.toggle('hidden', !isHidden);
        close.classList.toggle('hidden', isHidden);
    });

    // Scroll — elevate nav shadow on scroll
    const nav = document.getElementById('main-nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            nav.classList.add('shadow-md', 'shadow-black/[0.10]');
            nav.classList.remove('shadow-sm', 'shadow-black/[0.06]');
        } else {
            nav.classList.remove('shadow-md', 'shadow-black/[0.10]');
            nav.classList.add('shadow-sm', 'shadow-black/[0.06]');
        }
    }, { passive: true });
</script>
@endpush
