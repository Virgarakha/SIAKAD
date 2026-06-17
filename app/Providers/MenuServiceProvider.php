<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('components.sidebar', function ($view) {
            $topbarGroups = DB::table('menus')
                ->where('type', 'group')
                ->where('location', 'topbar')
                ->where('is_active', true)
                ->orderBy('order')
                ->get();

            $sidebarData = $topbarGroups->map(function ($group) {
                $group->sidebarItems = DB::table('menus')
                    ->where('parent_id', $group->id)
                    ->where('location', 'sidebar')
                    ->where('is_active', true)
                    ->orderBy('order')
                    ->get()
                    ->map(function ($item) {
                        $item->children = DB::table('menus')
                            ->where('parent_id', $item->id)
                            ->where('is_active', true)
                            ->orderBy('order')
                            ->get();

                        return $item;
                    });

                return $group;
            });

            $currentPath = Request::path();
            $activeGroupSlug = null;

            foreach ($sidebarData as $group) {
                foreach ($group->sidebarItems as $item) {
                    if ($item->url && $item->url !== '/' && str_starts_with('/' . ltrim($currentPath, '/'), $item->url)) {
                        $activeGroupSlug = $group->slug;
                        break 2;
                    }
                    foreach ($item->children as $child) {
                        if ($child->url && $child->url !== '/' && str_starts_with('/' . ltrim($currentPath, '/'), $child->url)) {
                            $activeGroupSlug = $group->slug;
                            break 3;
                        }
                    }
                }
            }

            if (! $activeGroupSlug) {
                $activeGroupSlug = $sidebarData->first()?->slug ?? 'main-menu';
            }

            $defaultOpenMenus = [];
            foreach ($sidebarData as $group) {
                foreach ($group->sidebarItems as $item) {
                    if ($item->children->isEmpty()) {
                        continue;
                    }
                    foreach ($item->children as $child) {
                        if ($child->url && request()->is(ltrim($child->url, '/') . '*')) {
                            $defaultOpenMenus[] = $item->id;
                            break;
                        }
                    }
                }
            }

            $view->with('sidebarData', $sidebarData)
                ->with('activeGroupSlug', $activeGroupSlug)
                ->with('defaultOpenMenus', $defaultOpenMenus);
        });

        View::composer('components.topbar', function ($view) {
            $allGroups = DB::table('menus')
                ->where('type', 'group')
                ->where('location', 'topbar')
                ->where('is_active', true)
                ->orderBy('order')
                ->get();

            $standaloneTabs = $allGroups->where('topbar_group', null)->values();

            $dropdownGroups = $allGroups
                ->whereNotNull('topbar_group')
                ->groupBy('topbar_group')
                ->map(function ($groups, $label) {
                    return (object) [
                        'label' => $label,
                        'items' => $groups->values(),
                    ];
                })
                ->values();

            $groupDashUrls = [];
            foreach ($allGroups as $group) {
                $firstSidebarItem = DB::table('menus')
                    ->where('parent_id', $group->id)
                    ->where('location', 'sidebar')
                    ->where('is_active', true)
                    ->orderBy('order')
                    ->value('url');

                $groupDashUrls[$group->slug] = $firstSidebarItem ?? '#';
            }

            $view->with('standaloneTabs', $standaloneTabs)
                ->with('dropdownGroups', $dropdownGroups)
                ->with('groupDashUrls', $groupDashUrls);
        });
    }
}
