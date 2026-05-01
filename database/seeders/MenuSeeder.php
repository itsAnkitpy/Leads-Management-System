<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DB::table('menus')->truncate();
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $menus = [
            [
                'name' => 'Client',
                'master' => 'master',
                'path' => '/master/clients',
                'icon' => '<i class="bi bi-bullseye"></i>',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Role',
                'master' => 'master',
                'path' => '/master/roles',
                'icon' => '<i class="bi bi-bullseye"></i>',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'User',
                'master' => 'master',
                'path' => '/master/users',
                'icon' => '<i class="bi bi-bullseye"></i>',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Menu',
                'master' => 'master',
                'path' => '/master/menu',
                'icon' => '<i class="bi bi-bullseye"></i>',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        Menu::insert($menus);
    }
}
