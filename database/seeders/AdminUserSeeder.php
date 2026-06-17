<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $schoolId = DB::table('schools')->insertGetId([
            'name' => 'SMK Negeri 1',
            'npsn' => '12345678',
            'education_level' => 'smk',
            'address' => 'Jl. Pendidikan No. 1',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '10110',
            'phone' => '021-1234567',
            'email' => 'info@smkn1.sch.id',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@siakad.test'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'status' => 'active',
                'school_id' => $schoolId,
            ]
        );

        $roleId = DB::table('roles')->where('name', 'super_admin')->value('id');
        if ($roleId) {
            $exists = DB::table('model_has_roles')
                ->where('model_id', $admin->id)
                ->where('model_type', User::class)
                ->where('role_id', $roleId)
                ->exists();

            if (! $exists) {
                DB::table('model_has_roles')->insert([
                    'model_id' => $admin->id,
                    'model_type' => User::class,
                    'role_id' => $roleId,
                    'school_id' => $schoolId,
                ]);
            }
        }
    }
}
