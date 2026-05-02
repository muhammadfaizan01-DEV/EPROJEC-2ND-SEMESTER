<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Default admin account
        DB::table('users')->insert([
            'name' => 'Super Admin',
            'email' => 'admin@eliteattorney.com',
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // 'password'
            'role' => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Sample services
        $services = [
            ['name' => 'Criminal Law', 'description' => 'Defense and prosecution in criminal cases', 'icon' => 'fa-gavel'],
            ['name' => 'Family Law', 'description' => 'Divorce, custody, and family disputes', 'icon' => 'fa-home'],
            ['name' => 'Corporate Law', 'description' => 'Business formation, contracts, mergers', 'icon' => 'fa-briefcase'],
            ['name' => 'Real Estate', 'description' => 'Property transactions and disputes', 'icon' => 'fa-building'],
            ['name' => 'Immigration', 'description' => 'Visa, citizenship and immigration matters', 'icon' => 'fa-globe'],
            ['name' => 'Civil Litigation', 'description' => 'Court representation in civil matters', 'icon' => 'fa-balance-scale'],
        ];

        foreach ($services as &$service) {
            $service['created_at'] = $now;
            $service['updated_at'] = $now;
        }

        DB::table('services')->insert($services);
    }
}
