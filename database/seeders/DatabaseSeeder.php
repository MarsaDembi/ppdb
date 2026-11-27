<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RoleSeeder::class,
            SchoolYearSeeder::class,
        ]);

        $kepsek = User::firstOrCreate(
            ['email' => 'kepsek@gmail.com'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('12345678'),
            ]
        );
        $kepsek->syncRoles(['kepalasekolah']);

        $admin = User::firstOrCreate(
            ['email' => 'tatausaha@gmail.com'],
            [
                'name' => 'Admin Tata Usaha',
                'password' => Hash::make('12345678'),
            ]
        );
        $admin->syncRoles(['admin']);
    }
}
