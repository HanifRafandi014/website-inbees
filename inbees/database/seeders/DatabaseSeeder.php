<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Team;
use App\Models\Event;
use App\Models\Tenant;
use App\Models\Product;
use App\Models\GalleryCategory;
use App\Models\Gallery;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin INBEES',
            'email' => 'admin@inbees.id',
            'password' => bcrypt('password'),
        ]);

        // Create Team Members
        $teams = [
            ['name' => 'John Doe', 'position' => 'CEO & Founder', 'order' => 1],
            ['name' => 'Jane Smith', 'position' => 'Chief Technology Officer', 'order' => 2],
            ['name' => 'Mike Johnson', 'position' => 'Head of Operations', 'order' => 3],
            ['name' => 'Sarah Williams', 'position' => 'Marketing Director', 'order' => 4],
            ['name' => 'David Brown', 'position' => 'Business Development', 'order' => 5],
            ['name' => 'Emily Davis', 'position' => 'Program Manager', 'order' => 6],
        ];

        foreach ($teams as $team) {
            Team::create([
                'name' => $team['name'],
                'position' => $team['position'],
                'bio' => 'Passionate about fostering innovation and supporting startups to achieve their full potential.',
                'email' => strtolower(str_replace(' ', '.', $team['name'])) . '@inbees.id',
                'order' => $team['order'],
                'is_active' => true,
            ]);
        }

        // Create Events
        $events = [
            [
                'title' => 'Startup Bootcamp 2025',
                'description' => 'Intensive 3-day bootcamp covering everything from ideation to pitching. Learn from industry experts and successful entrepreneurs.',
                'location' => 'INBEES Hub, Surabaya',
                'start_date' => now()->addDays(15),
                'end_date' => now()->addDays(17),
                'max_participants' => 50,
            ],
            [
                'title' => 'Tech Innovation Summit',
                'description' => 'Join us for a day of cutting-edge technology discussions, networking, and innovation showcases.',
                'location' => 'Grand City Convention Center',
                'start_date' => now()->addDays(30),
                'end_date' => now()->addDays(30),
                'max_participants' => 200,
            ],
            [
                'title' => 'Product Launch Workshop',
                'description' => 'Learn the essentials of launching your product successfully in the market.',
                'location' => 'INBEES Hub, Surabaya',
                'start_date' => now()->addDays(45),
                'end_date' => now()->addDays(45),
                'max_participants' => 30,
            ],
        ];

        foreach ($events as $event) {
            Event::create([
                'title' => $event['title'],
                'slug' => \Illuminate\Support\Str::slug($event['title']),
                'description' => $event['description'],
                'location' => $event['location'],
                'start_date' => $event['start_date'],
                'end_date' => $event['end_date'],
                'max_participants' => $event['max_participants'],
                'is_registration_open' => true,
                'is_published' => true,
            ]);
        }

        // Create Tenants
        $tenants = [
            [
                'name' => 'TechFlow Solutions',
                'description' => 'Innovative SaaS platform for business automation and workflow management.',
                'joined_year' => 2023,
                'is_featured' => true,
            ],
            [
                'name' => 'GreenEco Products',
                'description' => 'Sustainable and eco-friendly products for everyday use.',
                'joined_year' => 2023,
                'is_featured' => true,
            ],
            [
                'name' => 'EduTech Hub',
                'description' => 'E-learning platform revolutionizing education through technology.',
                'joined_year' => 2024,
                'is_featured' => true,
            ],
            [
                'name' => 'FoodieBox',
                'description' => 'Healthy meal subscription service with locally sourced ingredients.',
                'joined_year' => 2024,
                'is_featured' => false,
            ],
            [
                'name' => 'FitLife App',
                'description' => 'Personal fitness and wellness tracking application.',
                'joined_year' => 2024,
                'is_featured' => true,
            ],
            [
                'name' => 'ArtisanCraft Marketplace',
                'description' => 'Online marketplace connecting local artisans with customers worldwide.',
                'joined_year' => 2023,
                'is_featured' => true,
            ],
        ];

        foreach ($tenants as $tenantData) {
            $tenant = Tenant::create([
                'name' => $tenantData['name'],
                'slug' => \Illuminate\Support\Str::slug($tenantData['name']),
                'description' => $tenantData['description'],
                'joined_year' => $tenantData['joined_year'],
                'status' => 'active',
                'is_featured' => $tenantData['is_featured'],
            ]);

            // Create 2-4 products for each tenant
            $productCount = rand(2, 4);
            for ($i = 1; $i <= $productCount; $i++) {
                Product::create([
                    'tenant_id' => $tenant->id,
                    'name' => $tenant->name . ' Product ' . $i,
                    'slug' => \Illuminate\Support\Str::slug($tenant->name . '-product-' . $i),
                    'description' => 'High-quality product from ' . $tenant->name . ' designed to meet your needs.',
                    'price' => rand(50000, 500000),
                    'category' => ['Tech', 'F&B', 'Education', 'Lifestyle'][rand(0, 3)],
                    'is_active' => true,
                ]);
            }
        }

        // Create Gallery Categories
        $categories = [
            ['name' => 'Workshop', 'color' => '#FF8C00'],
            ['name' => 'Seminar', 'color' => '#FFD700'],
            ['name' => 'Competition', 'color' => '#1A1A1A'],
            ['name' => 'Networking', 'color' => '#6B6B6B'],
            ['name' => 'Exhibition', 'color' => '#FF6B35'],
        ];

        foreach ($categories as $category) {
            $cat = GalleryCategory::create([
                'name' => $category['name'],
                'slug' => \Illuminate\Support\Str::slug($category['name']),
                'color' => $category['color'],
            ]);

            // Create 3-5 gallery items per category
            for ($i = 1; $i <= rand(3, 5); $i++) {
                Gallery::create([
                    'gallery_category_id' => $cat->id,
                    'title' => $category['name'] . ' Event ' . $i,
                    'description' => 'Memorable moments from our ' . $category['name'] . ' event.',
                    'year' => [2023, 2024][rand(0, 1)],
                    'event_date' => now()->subDays(rand(1, 365)),
                    'is_featured' => rand(0, 1) == 1,
                ]);
            }
        }

        $this->command->info('Database seeded successfully!');
    }
}