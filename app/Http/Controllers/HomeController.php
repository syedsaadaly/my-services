<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->take(6)->get();
        $testimonials = Testimonial::active()->get();
        return view('home', compact('services', 'testimonials'));
    }

    public function about()
    {
        return view('about');
    }
}
