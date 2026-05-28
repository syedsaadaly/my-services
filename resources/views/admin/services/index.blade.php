@extends('layouts.admin')
@section('title', 'Services')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-lg font-bold text-[#111111]">Services</h1>
        <p class="text-xs text-[#888888] mt-0.5">{{ $services->count() }} total</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn-primary text-xs">+ Add Service</a>
</div>

<div class="bg-white border border-[#E5E4E0] rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-[#E5E4E0] bg-[#F9F8F5]">
                <th class="text-left px-5 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Service</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider hidden md:table-cell">Price</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider hidden md:table-cell">Order</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Status</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-[#888888] uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#E5E4E0]">
            @forelse($services as $service)
            <tr class="hover:bg-[#F9F8F5] transition-colors">
                <td class="px-5 py-4">
                    <div class="font-medium text-[#111111]">{{ $service->title }}</div>
                    <div class="text-xs text-[#888888] mt-0.5 truncate max-w-xs">{{ $service->short_description }}</div>
                </td>
                <td class="px-4 py-4 hidden md:table-cell text-[#444444]">
                    {{ $service->price_from ? '$'.number_format($service->price_from, 0) : '—' }}
                </td>
                <td class="px-4 py-4 hidden md:table-cell text-[#444444]">{{ $service->sort_order }}</td>
                <td class="px-4 py-4">
                    @if($service->is_active)
                        <span class="badge bg-green-100 text-green-700">Active</span>
                    @else
                        <span class="badge bg-gray-100 text-gray-500">Inactive</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-xs text-[#4F46E5] hover:text-[#4338CA] font-medium">Edit</a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-[#888888] text-sm">
                    No services yet. <a href="{{ route('admin.services.create') }}" class="text-[#4F46E5]">Add one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
