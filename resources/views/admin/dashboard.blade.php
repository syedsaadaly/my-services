@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
    $statCards = [
        ['label' => 'Total Services', 'value' => $stats['total_services'], 'color' => 'bg-[#4F46E5]', 'icon' => 'code'],
        ['label' => 'Active Services', 'value' => $stats['active_services'], 'color' => 'bg-green-500', 'icon' => 'zap'],
        ['label' => 'Total Inquiries', 'value' => $stats['total_inquiries'], 'color' => 'bg-amber-500', 'icon' => 'message'],
        ['label' => 'Unread Inquiries', 'value' => $stats['unread_inquiries'], 'color' => 'bg-red-500', 'icon' => 'bell'],
    ];
    @endphp
    @foreach($statCards as $card)
    <div class="bg-white border border-[#E5E4E0] rounded-xl p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 {{ $card['color'] }} rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($card['icon'] === 'code')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    @elseif($card['icon'] === 'zap')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    @elseif($card['icon'] === 'message')<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    @else<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    @endif
                </svg>
            </div>
        </div>
        <div class="text-2xl font-bold text-[#111111]">{{ $card['value'] }}</div>
        <div class="text-xs text-[#888888] mt-0.5">{{ $card['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- Recent Inquiries --}}
<div class="bg-white border border-[#E5E4E0] rounded-xl">
    <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E4E0]">
        <h2 class="text-sm font-semibold text-[#111111]">Recent Inquiries</h2>
        <a href="{{ route('admin.inquiries.index') }}" class="text-xs text-[#4F46E5] hover:text-[#4338CA]">View all →</a>
    </div>

    @if($recent_inquiries->isEmpty())
        <div class="px-5 py-10 text-center text-sm text-[#888888]">No inquiries yet.</div>
    @else
        <div class="divide-y divide-[#E5E4E0]">
            @foreach($recent_inquiries as $inquiry)
            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-[#F9F8F5] transition-colors">
                <div class="w-8 h-8 rounded-full bg-[#4F46E5]/10 flex items-center justify-center flex-shrink-0 text-xs font-bold text-[#4F46E5]">
                    {{ strtoupper(substr($inquiry->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-[#111111] flex items-center gap-2">
                        {{ $inquiry->name }}
                        @if(!$inquiry->is_read)
                            <span class="w-1.5 h-1.5 rounded-full bg-[#4F46E5]"></span>
                        @endif
                    </div>
                    <div class="text-xs text-[#888888] truncate">{{ $inquiry->service ?? 'General inquiry' }} · {{ $inquiry->email }}</div>
                </div>
                <div class="text-xs text-[#888888]">{{ $inquiry->created_at->diffForHumans() }}</div>
            </a>
            @endforeach
        </div>
    @endif
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
    <a href="{{ route('admin.services.create') }}" class="bg-white border border-[#E5E4E0] rounded-xl p-5 hover:border-[#4F46E5]/40 hover:shadow-sm transition-all flex items-center gap-4">
        <div class="w-9 h-9 bg-[#4F46E5]/10 rounded-lg flex items-center justify-center">
            <svg class="w-4 h-4 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </div>
        <div>
            <div class="text-sm font-semibold text-[#111111]">Add New Service</div>
            <div class="text-xs text-[#888888]">Create a service listing</div>
        </div>
    </a>
    <a href="{{ route('admin.inquiries.index') }}" class="bg-white border border-[#E5E4E0] rounded-xl p-5 hover:border-[#4F46E5]/40 hover:shadow-sm transition-all flex items-center gap-4">
        <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center">
            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <div class="text-sm font-semibold text-[#111111]">View Inquiries</div>
            <div class="text-xs text-[#888888]">{{ $stats['unread_inquiries'] }} unread</div>
        </div>
    </a>
    <a href="{{ route('admin.settings.index') }}" class="bg-white border border-[#E5E4E0] rounded-xl p-5 hover:border-[#4F46E5]/40 hover:shadow-sm transition-all flex items-center gap-4">
        <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <div class="text-sm font-semibold text-[#111111]">Site Settings</div>
            <div class="text-xs text-[#888888]">Update site content</div>
        </div>
    </a>
</div>

@endsection
