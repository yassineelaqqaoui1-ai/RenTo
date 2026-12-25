<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $route = match ($request->user()?->getAttribute('role')) {
            'admin' => 'admin.dashboard',
            'client' => 'client.dashboard',
            default => abort(403),
        };

        return redirect()->route($route);
    }

    public function admin(Request $request): View
    {
        return view('auth.admin-dashboard', ['user' => $request->user()]);
    }

    public function client(Request $request): View
    {
        return view('auth.client-dashboard', ['user' => $request->user()]);
    }
}
