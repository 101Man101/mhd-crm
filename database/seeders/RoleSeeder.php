<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat 4 Role Utama
        $roleSuperUser = Role::create(['name' => 'Super User']);
        $roleTeamLeader = Role::create(['name' => 'Team Leader']);
        $roleAdmin = Role::create(['name' => 'Admin']);
        $roleGuest = Role::create(['name' => 'Guest']);

        // 2. Akun Super User
        $superUser = User::create([
            'name' => 'Ilman Fahmi',
            'email' => 'ilman@mhd.co.id',
            'password' => Hash::make('password123'), 
            'email_verified_at' => now(),
        ]);
        $superUser->assignRole($roleSuperUser);

        // 3. Akun Admin Operasional
        $admin = User::create([
            'name' => 'Admin Operasional',
            'email' => 'admin@mhd.co.id',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole($roleAdmin);

        // 4. Akun Team Leader
        $teamLeader = User::create([
            'name' => 'Budi (Team Leader)',
            'email' => 'tl@mhd.co.id',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $teamLeader->assignRole($roleTeamLeader);

        // 5. Akun Guest (Viewer / Read-Only)
        $guest = User::create([
            'name' => 'Tamu (Viewer)',
            'email' => 'guest@mhd.co.id',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $guest->assignRole($roleGuest);
    }
}