@extends('layouts.app')

@section('title', 'Contact')
@section('meta_description', 'Get in touch to discuss your project. Hire Syed Saad Ali for Laravel, PHP development, CMS, or API work.')

@section('content')

<section class="pt-16 pb-24">
    <div class="max-w-6xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

            {{-- Left Info --}}
            <div class="lg:col-span-2" data-aos="fade-up">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#4F46E5] mb-3">Get in Touch</p>
                <h1 class="section-heading mb-4">Let's Build Something Together</h1>
                <p class="text-[#666666] text-sm leading-relaxed mb-8">
                    Have a project in mind? Fill out the form and I'll get back to you within 24 hours with a detailed response.
                </p>

                <div class="space-y-5">
                    <a href="mailto:syedsaadaly01@gmail.com" class="flex items-center gap-4 group">
                        <div class="w-10 h-10 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-[#888888]">Email</div>
                            <div class="text-sm font-medium text-[#111111] group-hover:text-[#4F46E5] transition-colors">syedsaadaly01@gmail.com</div>
                        </div>
                    </a>
                    <a href="tel:+923348214425" class="flex items-center gap-4 group">
                        <div class="w-10 h-10 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-[#888888]">Phone / WhatsApp</div>
                            <div class="text-sm font-medium text-[#111111] group-hover:text-[#4F46E5] transition-colors">+92 334 8214425</div>
                        </div>
                    </a>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-[#888888]">Location</div>
                            <div class="text-sm font-medium text-[#111111]">Karachi, Pakistan</div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <a href="https://linkedin.com/in/syedsaadaly" target="_blank" class="w-9 h-9 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center text-[#4F46E5] hover:bg-[#4F46E5] hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="https://github.com/syedsaadaly" target="_blank" class="w-9 h-9 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center text-[#4F46E5] hover:bg-[#4F46E5] hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    <a href="https://wa.me/923348214425" target="_blank" class="w-9 h-9 rounded-xl bg-[#4F46E5]/10 flex items-center justify-center text-[#4F46E5] hover:bg-[#4F46E5] hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Right: Contact Form --}}
            <div class="lg:col-span-3">
                <div class="bg-white border border-[#E5E4E0] rounded-2xl p-8 md:p-10" data-aos="fade-up" data-aos-delay="100">

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-6 text-sm flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <h2 class="text-lg font-bold text-[#111111] mb-6">Send a Message</h2>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-medium text-[#444444] mb-1.5">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" class="form-input @error('name') border-red-400 @enderror">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#444444] mb-1.5">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" class="form-input @error('email') border-red-400 @enderror">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-medium text-[#444444] mb-1.5">Phone (Optional)</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+92 ..." class="form-input">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-[#444444] mb-1.5">Service Interested In</label>
                                <select name="service" class="form-input">
                                    <option value="">Select a service</option>
                                    @foreach($services as $id => $title)
                                        <option value="{{ $title }}" {{ old('service') == $title || request('service') == $title ? 'selected' : '' }}>{{ $title }}</option>
                                    @endforeach
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#444444] mb-1.5">Message <span class="text-red-500">*</span></label>
                            <textarea name="message" rows="5" placeholder="Describe your project or question..." class="form-input resize-none @error('message') border-red-400 @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full justify-center py-3.5">
                            Send Message
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
