@extends('layouts.admin')
@section('title', 'Inquiry from ' . $inquiry->name)

@section('content')

<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.inquiries.index') }}" class="text-xs text-[#888888] hover:text-[#111111]">← Inquiries</a>
    <span class="text-[#E5E4E0]">/</span>
    <span class="text-xs text-[#111111] font-medium">{{ $inquiry->name }}</span>
</div>

<div class="max-w-2xl">
    <div class="bg-white border border-[#E5E4E0] rounded-xl p-6 space-y-5">

        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-lg font-bold text-[#111111]">{{ $inquiry->name }}</h1>
                <div class="text-xs text-[#888888] mt-0.5">Received {{ $inquiry->created_at->format('M d, Y \a\t H:i') }}</div>
            </div>
            <span class="badge {{ $inquiry->is_read ? 'bg-gray-100 text-gray-500' : 'bg-[#4F46E5]/10 text-[#4F46E5]' }}">
                {{ $inquiry->is_read ? 'Read' : 'New' }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm pt-2 border-t border-[#E5E4E0]">
            <div>
                <div class="text-xs text-[#888888] mb-0.5">Email</div>
                <a href="mailto:{{ $inquiry->email }}" class="text-[#4F46E5] hover:text-[#4338CA]">{{ $inquiry->email }}</a>
            </div>
            @if($inquiry->phone)
            <div>
                <div class="text-xs text-[#888888] mb-0.5">Phone</div>
                <a href="tel:{{ $inquiry->phone }}" class="text-[#111111]">{{ $inquiry->phone }}</a>
            </div>
            @endif
            @if($inquiry->service)
            <div>
                <div class="text-xs text-[#888888] mb-0.5">Service Interested</div>
                <div class="text-[#111111]">{{ $inquiry->service }}</div>
            </div>
            @endif
        </div>

        <div class="pt-2 border-t border-[#E5E4E0]">
            <div class="text-xs text-[#888888] mb-2">Message</div>
            <div class="text-sm text-[#444444] leading-relaxed whitespace-pre-wrap bg-[#F9F8F5] rounded-xl p-4">{{ $inquiry->message }}</div>
        </div>

        <div class="flex gap-3 pt-2">
            <a href="mailto:{{ $inquiry->email }}?subject=Re: {{ $inquiry->service ?? 'Your Inquiry' }}" class="btn-primary text-xs">
                Reply via Email
            </a>
            @if($inquiry->phone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}" target="_blank" class="btn-outline text-xs">WhatsApp</a>
            @endif
            <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="ml-auto" onsubmit="return confirm('Delete this inquiry?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium py-2">Delete</button>
            </form>
        </div>

    </div>
</div>

@endsection
