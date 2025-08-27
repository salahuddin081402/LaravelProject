<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Public landing dashboard (no auth required).
     * Keep it simple; show marketing/links to login/register/etc.
     */
    public function public()
    {
        return view('backend.dashboard.public', [
            'title' => 'Welcome | Dashboard',
        ]);
    }

    /**
     * Auth/role-aware dashboard entry.
     * For now supports "dev_force_user_id" via config/header.php.
     * After auth is ready, Auth::id() will naturally take over.
     */
    public function index()
    {
        // Prefer real auth; else fall back to forced id in dev
        $forcedId = config('header.dev_force_user_id'); // may be null
        $userId   = Auth::id() ?? $forcedId;

        // If no user at all => treat as guest; send to public landing
        if (!$userId) {
            return redirect()->route('backend.dashboard.public');
        }

        // Pull user & role_type
        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            // If id invalid, also go public
            return redirect()->route('backend.dashboard.public');
        }

        // role_type via roles -> role_types
        $role = DB::table('roles')->where('id', $user->role_id)->first();
        $roleType = null;
        if ($role) {
            $roleType = DB::table('role_types')->where('id', $role->role_type_id)->value('name');
        }

        // Normalize role_type to a simple key (lowercase, dashes)
        $key = $roleType
            ? strtolower(str_replace([' ', '_'], ['-', '-'], $roleType))
            : 'guest';

        /**
         * Map role_type key -> view path
         * Add new roles here (and create the corresponding Blade file).
         */
        $map = [
            'super-admin'  => 'backend.dashboard.super-admin.index',
            'ceo'          => 'backend.dashboard.ceo.index',
            'zonal-admin'  => 'backend.dashboard.zonal-admin.index',
            // 'client'     => 'backend.dashboard.client.index',
            // 'vendor'     => 'backend.dashboard.vendor.index',
            // default fallback:
            'guest'        => 'backend.dashboard.public',
        ];

        $view = $map[$key] ?? $map['guest'];

        return view($view, [
            'title'     => 'Dashboard',
            'user'      => $user,
            'roleType'  => $roleType,
        ]);
    }
}
