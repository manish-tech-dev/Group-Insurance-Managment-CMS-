<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles =[
            [
                'name' => 'Super Admin',
                'custom_name' => 'Super Admin'
            ],
            [
                'name' => 'broker',
                'custom_name' => 'Broker'
            ],
            [
                'name' => 'organization',
                'custom_name' => 'Organization'
            ],
            [
                'name' => 'hr',
                'custom_name' => 'HR'
            ],
            [
                'name' => 'employee',
                'custom_name' => 'Employee'
            ]
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']], //this is the if condition to check value is exsits or not
                ['custom_name' => $role['custom_name']] //this is the value to insert or update
            );
        }
    }
}
