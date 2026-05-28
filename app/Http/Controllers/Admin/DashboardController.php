<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_services'   => Service::count(),
            'active_services'  => Service::where('is_active', true)->count(),
            'total_inquiries'  => ContactInquiry::count(),
            'unread_inquiries' => ContactInquiry::where('is_read', false)->count(),
        ];

        $recent_inquiries = ContactInquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_inquiries'));
    }
}
