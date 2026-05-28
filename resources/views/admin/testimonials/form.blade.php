@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')

<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.testimonials.index') }}" class="text-xs text-[#888888] hover:text-[#111111]">← Testimonials</a>
    <span class="text-[#E5E4E0]">/</span>
    <span class="text-xs text-[#111111] font-medium">{{ $testimonial->exists ? 'Edit' : 'New' }}</span>
</div>

<form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
      method="POST" class="max-w-2xl">
    @csrf
    @if($testimonial->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white border border-[#E5E4E0] rounded-xl p-6 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Client Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" class="form-input" placeholder="e.g. John Smith" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#444444] mb-1.5">Role / Title</label>
                        <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" class="form-input" placeholder="e.g. CEO">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Company</label>
                    <input type="text" name="company" value="{{ old('company', $testimonial->company) }}" class="form-input" placeholder="e.g. Acme Inc.">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Review <span class="text-red-500">*</span></label>
                    <textarea name="content" rows="5" class="form-input resize-none" placeholder="What did the client say about your work?" required>{{ old('content', $testimonial->content) }}</textarea>
                    @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

            </div>
        </div>

        <div class="space-y-5">
            <div class="bg-white border border-[#E5E4E0] rounded-xl p-5 space-y-4">

                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Rating <span class="text-red-500">*</span></label>
                    <select name="rating" class="form-input">
                        @foreach([5, 4, 3, 2, 1] as $star)
                            <option value="{{ $star }}" {{ old('rating', $testimonial->rating ?? 5) == $star ? 'selected' : '' }}>
                                {{ str_repeat('★', $star) }} — {{ $star }} star{{ $star > 1 ? 's' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="form-input" min="0">
                </div>

                <div class="flex items-center gap-3 pt-1">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }} class="rounded">
                    <label for="is_active" class="text-sm text-[#444444]">Active (visible on site)</label>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <button type="submit" class="btn-primary justify-center py-3">
                    {{ $testimonial->exists ? 'Save Changes' : 'Add Testimonial' }}
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn-outline justify-center text-xs py-2.5">Cancel</a>
            </div>
        </div>

    </div>
</form>

@endsection
