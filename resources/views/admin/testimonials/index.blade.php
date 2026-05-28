@extends('layouts.admin')
@section('title', 'Testimonials')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-lg font-bold text-[#111111]">Testimonials</h1>
        <p class="text-xs text-[#888888] mt-0.5">{{ $testimonials->count() }} total</p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="btn-primary text-xs">+ Add Testimonial</a>
</div>

<div class="bg-white border border-[#E5E4E0] rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-[#E5E4E0] bg-[#F9F8F5]">
                <th class="text-left px-5 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Client</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider hidden md:table-cell">Review</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider hidden md:table-cell">Rating</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Status</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E4E0]">
            @forelse($testimonials as $testimonial)
            <tr class="hover:bg-[#F9F8F5] transition-colors">
                <td class="px-5 py-4">
                    <div class="font-medium text-[#111111]">{{ $testimonial->name }}</div>
                    @if($testimonial->role || $testimonial->company)
                        <div class="text-xs text-[#888888] mt-0.5">
                            {{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' @ ') }}
                        </div>
                    @endif
                </td>
                <td class="px-4 py-4 hidden md:table-cell text-[#666666] max-w-xs">
                    <p class="truncate">{{ $testimonial->content }}</p>
                </td>
                <td class="px-4 py-4 hidden md:table-cell text-amber-500">
                    {{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}
                </td>
                <td class="px-4 py-4">
                    @if($testimonial->is_active)
                        <span class="badge bg-green-100 text-green-700">Active</span>
                    @else
                        <span class="badge bg-gray-100 text-gray-500">Inactive</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-xs text-[#4F46E5] hover:text-[#4338CA] font-medium">Edit</a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Delete this testimonial?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-[#888888] text-sm">
                    No testimonials yet. <a href="{{ route('admin.testimonials.create') }}" class="text-[#4F46E5]">Add one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
