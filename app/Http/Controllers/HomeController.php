<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->take(6)->get();
        return view('home', compact('services'));
    }

    public function about()
    {
        return view('about');
    }
}
