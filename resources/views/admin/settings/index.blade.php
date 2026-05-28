@extends('layouts.admin')
@section('title', 'Site Settings')

@section('content')

{{-- ============================================================
     MAIN SETTINGS FORM  (no nested forms inside)
============================================================ --}}
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
    @csrf @method('PUT')

    <div class="space-y-6">

        {{-- General --}}
        <div class="bg-white border border-[#E5E4E0] rounded-xl p-6">
            <h2 class="text-sm font-semibold text-[#111111] mb-5 pb-3 border-b border-[#E5E4E0]">General</h2>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Site Name <span class="text-red-500">*</span></label>
                        <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" class="form-input" required>
                        @error('site_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Tagline</label>
                        <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" class="form-input" placeholder="Laravel & PHP Backend Engineer">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Hero Headline</label>
                    <input type="text" name="hero_headline" value="{{ old('hero_headline', $settings['hero_headline']) }}" class="form-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Hero Subtext</label>
                    <textarea name="hero_subtext" rows="3" class="form-input resize-none">{{ old('hero_subtext', $settings['hero_subtext']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">About Text</label>
                    <textarea name="about_text" rows="5" class="form-input resize-none">{{ old('about_text', $settings['about_text']) }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Years Experience</label>
                        <input type="text" name="years_experience" value="{{ old('years_experience', $settings['years_experience']) }}" class="form-input" placeholder="2+">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Projects Completed</label>
                        <input type="text" name="projects_completed" value="{{ old('projects_completed', $settings['projects_completed']) }}" class="form-input" placeholder="15+">
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ LOGO ============ --}}
        <div class="bg-white border border-[#E5E4E0] rounded-xl p-6">
            <h2 class="text-sm font-semibold text-[#111111] mb-5 pb-3 border-b border-[#E5E4E0]">Site Logo</h2>
            <div class="flex items-start gap-5">

                {{-- Preview box --}}
                <div class="flex-shrink-0 flex flex-col items-center gap-2">
                    <div class="w-36 h-20 rounded-xl border-2 border-dashed border-[#E5E4E0] bg-[#F9F8F5] flex items-center justify-center overflow-hidden p-2">
                        @if($settings['logo'])
                            <img src="{{ asset('storage/'.$settings['logo']).'?v='.time() }}"
                                 alt="Logo" id="logo-preview-img"
                                 class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-sm font-bold text-[#111111] select-none" id="logo-default-text">Saad<span class="text-[#4F46E5]">Dev</span></span>
                            <img src="" alt="" id="logo-preview-img" class="max-h-full max-w-full object-contain hidden">
                        @endif
                    </div>
                    <span class="text-[10px] text-[#888888]">Preview</span>
                    @if($settings['logo'])
                        {{-- type="button" so it does NOT submit the main form --}}
                        <button type="button"
                                onclick="confirmDelete('delete-logo-form', 'Remove the current logo?')"
                                class="inline-flex items-center gap-1 text-[10px] text-red-500 hover:text-red-700 font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete Logo
                        </button>
                    @endif
                </div>

                {{-- Upload area --}}
                <div class="flex-1">
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Upload New Logo</label>
                    <label for="logo-input"
                           class="flex items-center gap-3 cursor-pointer border border-dashed border-[#E5E4E0] hover:border-[#4F46E5] rounded-xl px-4 py-3.5 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-[#4F46E5]/10 flex-shrink-0 flex items-center justify-center group-hover:bg-[#4F46E5]/20 transition-colors">
                            <svg class="w-4 h-4 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[#444444]" id="logo-filename">Click to choose file…</p>
                            <p class="text-[10px] text-[#888888] mt-0.5">PNG, JPG, SVG or WebP · Max 1 MB · Transparent PNG recommended</p>
                        </div>
                    </label>
                    <input type="file" name="logo" id="logo-input" accept=".png,.jpg,.jpeg,.svg,.webp" class="sr-only">
                    @error('logo') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    <p class="text-[10px] text-[#888888] mt-2">
                        @if($settings['logo'])
                            Current file: <strong class="text-[#444444]">{{ basename($settings['logo']) }}</strong> — uploading replaces it.
                        @else
                            No logo uploaded — <strong>SaadDev</strong> text is shown as default.
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- ============ FAVICON ============ --}}
        <div class="bg-white border border-[#E5E4E0] rounded-xl p-6">
            <h2 class="text-sm font-semibold text-[#111111] mb-5 pb-3 border-b border-[#E5E4E0]">Favicon</h2>
            <div class="flex items-start gap-5">

                {{-- Preview box --}}
                <div class="flex-shrink-0 flex flex-col items-center gap-2">
                    <div class="w-20 h-20 rounded-xl border-2 border-dashed border-[#E5E4E0] bg-[#F9F8F5] flex items-center justify-center overflow-hidden p-2">
                        @if($settings['favicon'])
                            <img src="{{ asset('storage/'.$settings['favicon']).'?v='.time() }}"
                                 alt="Favicon" id="favicon-preview-img"
                                 class="max-h-full max-w-full object-contain">
                        @else
                            <svg class="w-8 h-8 text-[#CCCCCC]" id="favicon-placeholder" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <img src="" alt="" id="favicon-preview-img" class="max-h-full max-w-full object-contain hidden">
                        @endif
                    </div>
                    <span class="text-[10px] text-[#888888]">Preview</span>
                    @if($settings['favicon'])
                        <button type="button"
                                onclick="confirmDelete('delete-favicon-form', 'Remove the current favicon?')"
                                class="inline-flex items-center gap-1 text-[10px] text-red-500 hover:text-red-700 font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete
                        </button>
                    @endif
                </div>

                {{-- Upload area --}}
                <div class="flex-1">
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Upload Favicon</label>
                    <label for="favicon-input"
                           class="flex items-center gap-3 cursor-pointer border border-dashed border-[#E5E4E0] hover:border-[#4F46E5] rounded-xl px-4 py-3.5 transition-colors group">
                        <div class="w-9 h-9 rounded-lg bg-[#4F46E5]/10 flex-shrink-0 flex items-center justify-center group-hover:bg-[#4F46E5]/20 transition-colors">
                            <svg class="w-4 h-4 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[#444444]" id="favicon-filename">Click to choose file…</p>
                            <p class="text-[10px] text-[#888888] mt-0.5">PNG, ICO, JPG or SVG · Max 512 KB · Recommended: 32×32 px</p>
                        </div>
                    </label>
                    <input type="file" name="favicon" id="favicon-input" accept=".ico,.png,.jpg,.jpeg,.svg" class="sr-only">
                    @error('favicon') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                    <p class="text-[10px] text-[#888888] mt-2">
                        @if($settings['favicon'])
                            Current file: <strong class="text-[#444444]">{{ basename($settings['favicon']) }}</strong> — uploading replaces it.
                        @else
                            No favicon uploaded — default indigo "S" icon is shown.
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Contact & Social --}}
        <div class="bg-white border border-[#E5E4E0] rounded-xl p-6">
            <h2 class="text-sm font-semibold text-[#111111] mb-5 pb-3 border-b border-[#E5E4E0]">Contact & Social</h2>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $settings['email']) }}" class="form-input" required>
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $settings['phone']) }}" class="form-input">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">WhatsApp Number</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp']) }}" class="form-input" placeholder="923348214425">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">LinkedIn URL</label>
                        <input type="url" name="linkedin" value="{{ old('linkedin', $settings['linkedin']) }}" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">GitHub URL</label>
                    <input type="url" name="github" value="{{ old('github', $settings['github']) }}" class="form-input">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary">Save Settings</button>

    </div>
</form>

{{-- ============================================================
     DELETE FORMS — outside the main form (no nesting)
============================================================ --}}
@if($settings['logo'])
<form id="delete-logo-form" action="{{ route('admin.settings.logo.delete') }}" method="POST" class="hidden">
    @csrf @method('DELETE')
</form>
@endif

@if($settings['favicon'])
<form id="delete-favicon-form" action="{{ route('admin.settings.favicon.delete') }}" method="POST" class="hidden">
    @csrf @method('DELETE')
</form>
@endif

@push('scripts')
<script>
    // Delete confirmation → submits the standalone hidden form
    function confirmDelete(formId, message) {
        if (confirm(message)) {
            document.getElementById(formId).submit();
        }
    }

    // Live file preview
    function previewFile(inputId, imgId, filenameId, defaultTextId, placeholderId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            document.getElementById(filenameId).textContent = file.name;

            const img = document.getElementById(imgId);
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                img.classList.remove('hidden');
                // hide default text (logo) or SVG placeholder (favicon)
                if (defaultTextId) {
                    const el = document.getElementById(defaultTextId);
                    if (el) el.classList.add('hidden');
                }
                if (placeholderId) {
                    const el = document.getElementById(placeholderId);
                    if (el) el.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    previewFile('logo-input',    'logo-preview-img',    'logo-filename',    'logo-default-text', null);
    previewFile('favicon-input', 'favicon-preview-img', 'favicon-filename', null, 'favicon-placeholder');
</script>
@endpush

@endsection
