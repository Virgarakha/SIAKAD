<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = json_decode(
            file_get_contents(database_path('data/menu.json')),
            true
        );

        foreach ($menus as $group) {
            $this->seedMenu($group);
        }
    }

    private function seedMenu(array $item, ?int $parentId = null): void
    {
        $menuId = DB::table('menus')->insertGetId([
            'parent_id' => $parentId,
            'name' => $item['name'],
            'module' => $item['module'],
            'slug' => $item['slug'],
            'type' => $item['type'],
            'icon' => $item['icon'] ?? null,
            'url' => $item['url'] ?? null,
            'location' => $item['location'],
            'topbar_group' => $item['topbar_group'] ?? null,
            'order' => $item['order'],
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (! empty($item['childrens'])) {
            foreach ($item['childrens'] as $child) {
                $this->seedMenu($child, $menuId);
            }
        }
    }
}
