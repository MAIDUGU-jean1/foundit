<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = strtoupper($request->string('status')->trim()->toString());
        $role = strtoupper($request->string('role')->trim()->toString());

        $query = User::query()
            ->search($search)
            ->when($status === 'ACTIVE', fn ($q) => $q->where('is_active', true))
            ->when($status === 'INACTIVE', fn ($q) => $q->where('is_active', false))
            ->when($role === 'USER', fn ($q) => $q->where('role', UserRole::USER->value))
            ->when($role === 'ADMIN', fn ($q) => $q->whereIn('role', [
                UserRole::SUPER->value,
                UserRole::MODERATOR->value,
                UserRole::CAMPUS_STAFF->value,
            ]))
            ->latest();

        $users = $query->paginate(10)->withQueryString();

        return view('pages.admin.users', [
            'users' => $users,
            'search' => $search,
            'status' => $status,
            'role' => $role,
            'counts' => [
                'total' => User::count(),
                'active' => User::where('is_active', true)->count(),
                'inactive' => User::where('is_active', false)->count(),
                'admins' => User::whereIn('role', [
                    UserRole::SUPER->value,
                    UserRole::MODERATOR->value,
                    UserRole::CAMPUS_STAFF->value,
                ])->count(),
            ],
        ]);
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->is($user)) {
            return back()->withErrors([
                'user' => 'You cannot deactivate your own administrator account.',
            ]);
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $stateLabel = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('status', "Account for {$user->name} has been {$stateLabel}.");
    }
}

