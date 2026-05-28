@extends('layouts.admin')
@section('title', 'Inquiries')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-lg font-bold text-[#111111]">Inquiries</h1>
        <p class="text-xs text-[#888888] mt-0.5">{{ $inquiries->total() }} total · {{ \App\Models\ContactInquiry::where('is_read', false)->count() }} unread</p>
    </div>
</div>

<div class="bg-white border border-[#E5E4E0] rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-[#E5E4E0] bg-[#F9F8F5]">
                <th class="text-left px-5 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">From</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider hidden md:table-cell">Service</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider hidden lg:table-cell">Message</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Date</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E4E0]">
            @forelse($inquiries as $inquiry)
            <tr class="{{ !$inquiry->is_read ? 'bg-[#4F46E5]/3' : '' }} hover:bg-[#F9F8F5] transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        @if(!$inquiry->is_read)
                            <span class="w-1.5 h-1.5 rounded-full bg-[#4F46E5] flex-shrink-0"></span>
                        @endif
                        <div>
                            <div class="font-medium text-[#111111]">{{ $inquiry->name }}</div>
                            <div class="text-xs text-[#888888]">{{ $inquiry->email }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-4 hidden md:table-cell text-[#444444] text-xs">{{ $inquiry->service ?? '—' }}</td>
                <td class="px-4 py-4 hidden lg:table-cell">
                    <div class="text-xs text-[#666666] truncate max-w-xs">{{ Str::limit($inquiry->message, 60) }}</div>
                </td>
                <td class="px-4 py-4 text-xs text-[#888888]">{{ $inquiry->created_at->format('M d, Y') }}</td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-xs text-[#4F46E5] hover:text-[#4338CA] font-medium">View</a>
                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-[#888888] text-sm">No inquiries yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($inquiries->hasPages())
    <div class="px-5 py-4 border-t border-[#E5E4E0]">
        {{ $inquiries->links() }}
    </div>
    @endif
</div>

@endsection
