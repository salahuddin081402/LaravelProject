<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Nothing to register right now.
     */
    public function register(): void
    {
        // no-op
    }

    /**
     * View wiring.
     *
     * I only compose the header partial so other pages don’t do extra work.
     *
     * Exposes to the view:
     *  - $headerUser : current user row (or emulated)
     *  - $menuTree   : parent/child menu list based on role
     *  - $isGuest    : true when I have no user (no Auth and no forced id)
     *
     * Dev note:
     *  - config/header.php reads HEADER_FORCE_USER_ID from .env
     *  - If Auth::id() is present, that always wins.
     *  - If not logged in, I can emulate any user by setting HEADER_FORCE_USER_ID
     *  - Leave HEADER_FORCE_USER_ID blank to see guest mode (when not authenticated)
     */
    public function boot(): void
    {
        View::composer('backend.layouts.partials.header', function ($view) {
            // decide “current user” id: prefer Auth, else use forced id from config
            $forcedId   = config('header.dev_force_user_id');  // int|null
            $authUserId = Auth::id();                          // int|null
            $currentId  = $authUserId ?? $forcedId;            // null → guest
            $isGuest    = ($currentId === null);

            $headerUser = null;
            $menuTree   = [];

            // load user if I have an id; fall back to guest if not found
            if (!$isGuest) {
                $headerUser = DB::table('users')->where('id', $currentId)->first();
                if (!$headerUser) {
                    $isGuest = true;
                }
            }

            // build role-based menu tree when I have a valid user
            if (!$isGuest) {
                $roleId = (int) ($headerUser->role_id ?? 0);
                if ($roleId > 0) {
                    // pull all menus visible to this role (parents + children), ordered
                    $menus = DB::table('menus as m')
                        ->join('role_menu_mappings as rmm', 'rmm.menu_id', '=', 'm.id')
                        ->where('rmm.role_id', $roleId)
                        ->whereNull('m.deleted_at')
                        ->whereNull('rmm.deleted_at')
                        ->select('m.id', 'm.parent_id', 'm.name', 'm.uri', 'm.icon', 'm.menu_order')
                        ->orderBy('m.menu_order')
                        ->get()
                        ->map(function ($m) {
                            // if `uri` is a route name, resolve URL; otherwise keep '#'
                            $m->url = ($m->uri && Route::has($m->uri)) ? route($m->uri) : '#';
                            return $m;
                        });

                    // group by parent_id → build parent → children structure
                    $byParent = [];
                    foreach ($menus as $m) {
                        $parentKey = $m->parent_id ?? 0; // top-level parents have NULL
                        $byParent[$parentKey][] = $m;
                    }

                    $menuTree = [];
                    foreach (($byParent[0] ?? []) as $parent) {
                        $children = $byParent[$parent->id] ?? [];
                        $menuTree[] = (object) [
                            'id'       => $parent->id,
                            'name'     => $parent->name,
                            'icon'     => $parent->icon,
                            'uri'      => $parent->uri,
                            'url'      => $parent->url,
                            'children' => $children,
                        ];
                    }
                } else {
                    // no role means no menus → treat as guest
                    $isGuest = true;
                }
            }

            // share with the header partial
            $view->with(compact('headerUser', 'menuTree', 'isGuest'));
        });
    }
}
