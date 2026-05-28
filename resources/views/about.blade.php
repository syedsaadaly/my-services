@extends('layouts.app')

@section('title', 'About')
@section('meta_description', 'Learn about Syed Saad Ali — Laravel & PHP Backend Developer from Karachi. Building scalable, secure, bug-free web applications.')

@section('content')

<section class="pt-16 pb-24">
    <div class="max-w-6xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-start">

            {{-- Left: Bio --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3" data-aos="fade-up">About Me</p>
                <h1 class="section-heading mb-6" data-aos="fade-up" data-aos-delay="80">
                    Building the Web,<br>One Clean Function at a Time.
                </h1>

                <div class="space-y-4 text-[#555555] text-base leading-relaxed" data-aos="fade-up" data-aos-delay="160">
                    <p>Hi, I'm <strong class="text-[#111111]">Syed Saad Ali</strong> — a results-driven Back-End Developer from Pakistan. I specialize in the Laravel and PHP ecosystem, crafting maintainable, secure, and high-performance web applications.</p>
                    <p>My background is a bit unique: before focusing on development, I worked in Software Quality Assurance. That means every project I deliver goes through rigorous testing before launch — broken links, layout bugs, and functional crashes don't make it to your users.</p>
                    <p>I'm currently an Associate Back-End Developer at <strong class="text-[#111111]">Olive Digital Pvt. Ltd.</strong>, where I build and maintain scalable backend systems using PHP and Laravel, and optimize MySQL databases for performance.</p>
                </div>

                {{-- Stats --}}
                <div class="grid grid-cols-3 gap-6 mt-10 pt-8 border-t border-[#E5E4E0]" data-aos="fade-up" data-aos-delay="240">
                    @foreach([['2+', 'Years of Experience'], ['15+', 'Projects Delivered'], ['100%', 'On-Time Rate']] as $stat)
                    <div class="text-center">
                        <div class="text-2xl font-extrabold text-[#4F46E5]">{{ $stat[0] }}</div>
                        <div class="text-xs text-[#888888] mt-1">{{ $stat[1] }}</div>
                    </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-3 mt-8" data-aos="fade-up" data-aos-delay="280">
                    <a href="{{ route('contact.index') }}" class="btn-primary">Work With Me</a>
                    <a href="https://linkedin.com/in/syedsaadaly" target="_blank" class="btn-outline">View LinkedIn</a>
                </div>
            </div>

            {{-- Right: Skills & Experience --}}
            <div class="space-y-8">

                {{-- Skills --}}
                <div class="card" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-sm font-semibold text-[#111111] uppercase tracking-wider mb-5">Technical Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Laravel', 'PHP 8', 'MySQL', 'REST APIs', 'HTML/CSS', 'JavaScript', 'Bootstrap', 'Tailwind CSS', 'GitHub', 'Postman', 'Jira', 'Manual Testing'] as $skill)
                            <span class="badge bg-[#4F46E5]/10 text-[#4F46E5]">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>

                {{-- Experience --}}
                <div class="card" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-sm font-semibold text-[#111111] uppercase tracking-wider mb-5">Experience</h3>
                    <div class="space-y-5">
                        @php
                        $jobs = [
                            ['title' => 'Associate Back-End Developer', 'company' => 'Olive Digital Pvt. Ltd.', 'period' => 'Jun 2025 – Present', 'desc' => 'Building scalable backend systems with PHP & Laravel. Optimizing MySQL queries for performance.'],
                            ['title' => 'QA Intern', 'company' => 'ETL Online (Remote)', 'period' => 'May 2025 – Jul 2025', 'desc' => 'Test case design, traceability matrix, bug tracking via Jira.'],
                            ['title' => 'Web Development Intern', 'company' => 'Codsoft', 'period' => 'Aug 2023 – Sep 2023', 'desc' => 'HTML, CSS, JavaScript fundamentals and responsive web layouts.'],
                        ];
                        @endphp
                        @foreach($jobs as $job)
                        <div class="flex gap-4">
                            <div class="w-2 h-2 rounded-full bg-[#4F46E5] mt-2 flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-semibold text-[#111111]">{{ $job['title'] }}</div>
                                <div class="text-xs text-[#4F46E5] mb-1">{{ $job['company'] }} · {{ $job['period'] }}</div>
                                <div class="text-xs text-[#666666]">{{ $job['desc'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Education --}}
                <div class="card" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-sm font-semibold text-[#111111] uppercase tracking-wider mb-5">Education</h3>
                    <div class="flex gap-4">
                        <div class="w-2 h-2 rounded-full bg-[#4F46E5] mt-2 flex-shrink-0"></div>
                        <div>
                            <div class="text-sm font-semibold text-[#111111]">Bachelor of Computer Science</div>
                            <div class="text-xs text-[#4F46E5]">Sindh Madressatul Islam University · 2021 – 2025</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
