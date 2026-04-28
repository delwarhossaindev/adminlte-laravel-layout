<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users'       => User::count(),
            'roles'       => Role::count(),
            'permissions' => Permission::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
