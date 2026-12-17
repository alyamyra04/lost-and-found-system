<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sample Users
        $users = [
            [
                'name' => 'Aisyah Rahman',
                'email' => 'aisyah@example.com',
            ],
            [
                'name' => 'Ahmad Hakim',
                'email' => 'hakim@example.com',
            ],
            [
                'name' => 'Nur Amira',
                'email' => 'amira@example.com',
            ],
        ];

        foreach ($users as $user) {
            if (!DB::table('users')
                ->where('email', $user['email'])->exists()) {
                DB::table('users')->insert([
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'password' => Hash::make('TestPassword123!'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 2. Sample Categories
        $categories = [
            [
                'category_name' => 'Electronics',
                'description' => 'Electronic devices and accessories.',
            ],
            [
                'category_name' => 'Personal Belongings',
                'description' => 'Personal items and belongings.',
            ],
            [
                'category_name' => 'Stationery',
                'description' => 'Writing and educational materials.',
            ],
        ];

        foreach ($categories as $category) {
            if (!DB::table('categories')
                ->where('category_name', $category['category_name'])
                ->exists()) {
                DB::table('categories')->insert([
                    'category_name' => $category['category_name'],
                    'description' => $category['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 3. Retrieve User IDs
        $aisyah = DB::table('users')
            ->where('email', 'aisyah@example.com')->value('id');

        $hakim = DB::table('users')
            ->where('email', 'hakim@example.com')->value('id');

        $amira = DB::table('users')
            ->where('email', 'amira@example.com')->value('id');

        // 4. Retrieve Category IDs
        $electronics = DB::table('categories')
            ->where('category_name', 'Electronics')->value('id');

        $personal = DB::table('categories')
            ->where('category_name', 'Personal Belongings')->value('id');

        $stationery = DB::table('categories')
            ->where('category_name', 'Stationery')->value('id');

        // 5. Sample Item Reports
        $reports = [
            [
                'user_id' => $aisyah,
                'category_id' => $electronics,
                'item_name' => 'USB Flash Drive',
                'description' => 'A black USB flash drive.',
                'report_type' => 'Lost',
                'location' => 'Computer Lab',
                'date_reported' => '2026-12-16',
                'status' => 'Open',
            ],
            [
                'user_id' => $hakim,
                'category_id' => $personal,
                'item_name' => 'Water Bottle',
                'description' => 'A blue water bottle.',
                'report_type' => 'Found',
                'location' => 'Library',
                'date_reported' => '2026-12-16',
                'status' => 'Open',
            ],
            [
                'user_id' => $amira,
                'category_id' => $stationery,
                'item_name' => 'Calculator',
                'description' => 'A scientific calculator.',
                'report_type' => 'Lost',
                'location' => 'Lecture Hall',
                'date_reported' => '2026-12-16',
                'status' => 'Open',
            ],
        ];

        foreach ($reports as $report) {
            if (!DB::table('item_reports')
                ->where('item_name', $report['item_name'])
                ->where('user_id', $report['user_id'])
                ->exists()) {
                DB::table('item_reports')->insert(
                    array_merge($report, [
                        'image' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }
        }
    }
}
