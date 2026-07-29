<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AdminUser;
use App\Models\Mitra;
use App\Models\MitraUser;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Wilayah
        $wilayah = Wilayah::create([
            'id' => Str::uuid(),
            'name' => 'Kota Tegal',
            'level' => 'city_regency',
        ]);

        // 2. Create Users
        $password = Hash::make('password');

        $superadminUser = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@gmail.com',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $adminUser = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $mitraUser = User::create([
            'name' => 'Mitra Tegal',
            'email' => 'mitra@gmail.com',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $konsumenUser = User::create([
            'name' => 'Konsumen Tegal',
            'email' => 'konsumen@gmail.com',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        // 3. Create Admin Users
        $superadmin = AdminUser::create([
            'id' => Str::uuid(),
            'auth_id' => $superadminUser->id,
            'name' => 'Super Administrator',
            'role' => 'superadmin',
            'is_active' => true,
        ]);

        AdminUser::create([
            'id' => Str::uuid(),
            'auth_id' => $adminUser->id,
            'name' => 'Administrator',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 4. Create Mitra
        $mitra = Mitra::create([
            'id' => Str::uuid(),
            'business_name' => 'Mitra Wisata Tegal',
            'description' => 'Mitra penyedia layanan pariwisata di Tegal.',
            'region_id' => $wilayah->id,
            'status' => 'active',
            'created_by' => $superadmin->id,
        ]);

        // 5. Create Mitra User
        MitraUser::create([
            'id' => Str::uuid(),
            'mitra_id' => $mitra->id,
            'user_id' => $mitraUser->id,
            'role' => 'owner',
        ]);

        $this->command->info('Dummy dataset generated successfully!');
    }
}
