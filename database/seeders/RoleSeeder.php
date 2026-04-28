<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;


class RoleSeeder extends Seeder
{
    /**
     * @var list<string>
     */
    private const ROLES = [
        'Admin',
        'Corporate Customer',
        'Individual Customer',
        'Delivery Staff',
        'Kitchen Staff',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::ROLES as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }

        $user = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'uuid' => '00000000-0000-0000-0000-000000000002',
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
            ]
        );
        $user->syncRoles('Admin');
    }
}
