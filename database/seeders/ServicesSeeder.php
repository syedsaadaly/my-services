<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title'             => 'Custom Web Development',
                'slug'              => 'custom-web-development',
                'short_description' => 'Fully custom, scalable websites built from scratch using Laravel & PHP.',
                'description'       => 'I build tailor-made web applications using Laravel and PHP that are fast, secure, and scalable. Every line of code is written with clean architecture in mind, ensuring your project is maintainable and future-proof.',
                'icon'              => 'code',
                'features'          => ['Custom Laravel backend', 'Responsive UI', 'MySQL database design', 'REST API development', 'CSRF & security hardening'],
                'price_from'        => 150.00,
                'sort_order'        => 1,
            ],
            [
                'title'             => 'Custom CMS Development',
                'slug'              => 'custom-cms-development',
                'short_description' => 'Intuitive admin dashboards that give you full control over your content.',
                'description'       => 'Get a fully customized Content Management System built specifically for your business needs. Manage your content, images, services, and inquiries from a clean, easy-to-use admin panel — no technical knowledge required.',
                'icon'              => 'layout-dashboard',
                'features'          => ['Custom admin panel', 'Content management', 'Media uploads', 'Role-based access', 'Activity logs'],
                'price_from'        => 100.00,
                'sort_order'        => 2,
            ],
            [
                'title'             => 'API Development & Integration',
                'slug'              => 'api-development-integration',
                'short_description' => 'Robust RESTful APIs and third-party integrations for your platform.',
                'description'       => 'Need to connect your app to payment gateways, external services, or build a backend for your mobile app? I develop clean, well-documented REST APIs and handle complex third-party integrations.',
                'icon'              => 'plug',
                'features'          => ['RESTful API design', 'Payment gateway integration', 'Third-party API integration', 'API documentation', 'Postman collections'],
                'price_from'        => 80.00,
                'sort_order'        => 3,
            ],
            [
                'title'             => 'Database Design & Optimization',
                'slug'              => 'database-design-optimization',
                'short_description' => 'Efficient MySQL schemas and query optimization for peak performance.',
                'description'       => 'Slow queries killing your app performance? I design optimized MySQL database schemas, write efficient queries, add proper indexing, and refactor existing databases to dramatically improve speed.',
                'icon'              => 'database',
                'features'          => ['Schema design', 'Query optimization', 'Index strategy', 'Database migrations', 'Data integrity setup'],
                'price_from'        => 60.00,
                'sort_order'        => 4,
            ],
            [
                'title'             => 'Website Bug Fixing & QA',
                'slug'              => 'bug-fixing-qa',
                'short_description' => 'Thorough testing and bug resolution to make your app production-ready.',
                'description'       => 'Backed by real-world SQA experience, I provide comprehensive manual testing, bug tracking, and resolution services. I identify and fix issues before they reach your users.',
                'icon'              => 'shield-check',
                'features'          => ['Manual testing', 'Bug reporting', 'Cross-browser testing', 'Mobile responsiveness check', 'Performance audit'],
                'price_from'        => 40.00,
                'sort_order'        => 5,
            ],
            [
                'title'             => 'Website Maintenance',
                'slug'              => 'website-maintenance',
                'short_description' => 'Ongoing support and maintenance to keep your website running smoothly.',
                'description'       => 'Focus on your business while I handle the technical side. I offer monthly maintenance packages including updates, security patches, performance monitoring, and content updates.',
                'icon'              => 'settings',
                'features'          => ['Laravel & package updates', 'Security monitoring', 'Performance checks', 'Backup management', 'Priority support'],
                'price_from'        => 50.00,
                'sort_order'        => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
