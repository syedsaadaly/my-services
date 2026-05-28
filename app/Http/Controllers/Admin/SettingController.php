<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    private array $keys = [
        'site_name', 'tagline', 'email', 'phone', 'whatsapp',
        'linkedin', 'github', 'hero_headline', 'hero_subtext',
        'about_text', 'years_experience', 'projects_completed',
    ];

    public function index()
    {
        $settings = [];
        foreach ($this->keys as $key) {
            $settings[$key] = SiteSetting::get($key, '');
        }
        $settings['favicon'] = SiteSetting::get('favicon', '');
        $settings['logo']    = SiteSetting::get('logo', '');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:100',
            'email'     => 'required|email|max:150',
            'favicon'   => 'nullable|image|mimes:ico,png,jpg,jpeg,svg|max:512',
            'logo'      => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:1024',
        ]);

        foreach ($this->keys as $key) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key));
            }
        }

        if ($request->hasFile('favicon')) {
            $this->deleteFile('favicon');
            $ext  = $request->file('favicon')->getClientOriginalExtension();
            $path = $request->file('favicon')->storeAs('', 'favicon.'.$ext, 'public');
            SiteSetting::set('favicon', $path);
        }

        if ($request->hasFile('logo')) {
            $this->deleteFile('logo');
            $ext  = $request->file('logo')->getClientOriginalExtension();
            $path = $request->file('logo')->storeAs('', 'logo.'.$ext, 'public');
            SiteSetting::set('logo', $path);
        }

        return back()->with('success', 'Settings saved successfully.');
    }

    public function deleteLogo()
    {
        $this->deleteFile('logo');
        SiteSetting::set('logo', '');
        return back()->with('success', 'Logo removed.');
    }

    public function deleteFavicon()
    {
        $this->deleteFile('favicon');
        SiteSetting::set('favicon', '');
        return back()->with('success', 'Favicon removed.');
    }

    private function deleteFile(string $key): void
    {
        $path = SiteSetting::get($key);
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
