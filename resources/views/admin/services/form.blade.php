@extends('layouts.admin')
@section('title', $service->exists ? 'Edit Service' : 'Add Service')

@section('content')

<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.services.index') }}" class="text-xs text-[#888888] hover:text-[#111111]">← Services</a>
    <span class="text-[#E5E4E0]">/</span>
    <span class="text-xs text-[#111111] font-medium">{{ $service->exists ? 'Edit' : 'New' }}</span>
</div>

<form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
      method="POST" class="max-w-3xl">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main fields --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white border border-[#E5E4E0] rounded-xl p-6 space-y-5">
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $service->title) }}" class="form-input" placeholder="e.g. Custom Web Development" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Short Description <span class="text-red-500">*</span></label>
                    <input type="text" name="short_description" value="{{ old('short_description', $service->short_description) }}" class="form-input" placeholder="One-line summary (shown on cards)" required>
                    @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Full Description <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="6" class="form-input resize-none" placeholder="Detailed description shown on the service page..." required>{{ old('description', $service->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Features (one per line)</label>
                    <textarea name="features_raw" rows="5" class="form-input resize-none font-mono text-xs" placeholder="Clean Laravel code&#10;MySQL optimization&#10;SQA tested">{{ old('features_raw', $service->features ? implode("\n", $service->features) : '') }}</textarea>
                    <p class="text-xs text-[#888888] mt-1">Each line becomes a bullet point on the service page.</p>
                </div>
            </div>
        </div>

        {{-- Sidebar fields --}}
        <div class="space-y-5">
            <div class="bg-white border border-[#E5E4E0] rounded-xl p-5 space-y-4">
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Icon Name</label>
                    <select name="icon" class="form-input">
                        @foreach(['code', 'layout-dashboard', 'plug', 'database', 'shield-check', 'settings', 'zap', 'clock'] as $icon)
                            <option value="{{ $icon }}" {{ old('icon', $service->icon) === $icon ? 'selected' : '' }}>{{ $icon }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Starting Price ($)</label>
                    <input type="number" name="price_from" value="{{ old('price_from', $service->price_from) }}" class="form-input" placeholder="e.g. 150" min="0" step="1">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="form-input" min="0">
                </div>
                <div class="flex items-center gap-3 pt-1">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }} class="rounded">
                    <label for="is_active" class="text-sm text-[#444444]">Active (visible on site)</label>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <button type="submit" class="btn-primary justify-center py-3">
                    {{ $service->exists ? 'Save Changes' : 'Create Service' }}
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn-outline justify-center text-xs py-2.5">Cancel</a>
            </div>
        </div>

    </div>
</form>

@endsection
