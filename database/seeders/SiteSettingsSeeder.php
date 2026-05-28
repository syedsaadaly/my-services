<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name'           => 'Saad Dev Services',
            'tagline'             => 'Laravel & PHP Backend Engineer',
            'email'               => 'syedsaadaly01@gmail.com',
            'phone'               => '+92 334 8214425',
            'whatsapp'            => '+923348214425',
            'linkedin'            => 'https://linkedin.com/in/syedsaadaly',
            'github'              => 'https://github.com/syedsaadaly',
            'hero_headline'       => 'Premium Laravel & PHP Development — Built to Perform.',
            'hero_subtext'        => 'I build scalable web applications, custom CMS platforms, and robust APIs that drive real business results. Clean code. Bug-free deployments. On time.',
            'about_text'          => "Hi, I'm Syed Saad Ali — a results-driven Back-End Developer from Pakistan. I specialize in the Laravel ecosystem, building maintainable, secure, and high-performance web applications.\n\nWith a solid foundation in Software Quality Assurance, every project I deliver goes through rigorous testing before launch. My goal is simple: write code that works flawlessly and scales with your business.",
            'years_experience'    => '2+',
            'projects_completed'  => '15+',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }
}
