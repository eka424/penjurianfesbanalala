<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $roles = [
            ['name' => 'Administrator', 'slug' => 'admin'],
            ['name' => 'Panitia', 'slug' => 'panitia'],
            ['name' => 'Juri', 'slug' => 'juri'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        // Create default admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@competition.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
        ]);
        $admin->roles()->attach(Role::where('slug', 'admin')->first());

        // Create default panitia user
        $panitia = User::create([
            'name' => 'Panitia User',
            'email' => 'panitia@competition.com',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
        ]);
        $panitia->roles()->attach(Role::where('slug', 'panitia')->first());

        // Create sample jury users
        for ($i = 1; $i <= 3; $i++) {
            $juri = User::create([
                'name' => "Juri {$i}",
                'email' => "juri{$i}@competition.com",
                'password' => Hash::make('password'),
                'phone' => "08123456789" . ($i + 1),
            ]);
            $juri->roles()->attach(Role::where('slug', 'juri')->first());
        }
    }
}