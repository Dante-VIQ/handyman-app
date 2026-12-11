<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;

class UserRoleController extends Controller
{
    /**
     * Roles the signed-in user may hand out. Only an engineer can create
     * masters; nobody can create engineers from the UI.
     */
    private function assignableRoles(): array
    {
        $all = Role::pluck('name')->all();

        return auth()->user()->hasRole('engineer')
            ? array_values(array_diff($all, ['engineer']))
            : array_values(array_diff($all, ['engineer', 'master']));
    }

    public function index()
    {
        $users = User::whereDoesntHave('roles', function ($query) {
            $query->where('name', 'engineer');
        })->paginate(15);

        return view('admin.user.roles.index', [
            'users' => $users,
            'roles' => Role::whereIn('name', $this->assignableRoles())->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $actor = $request->user();

        abort_if($user->is($actor), 403, 'You cannot change your own role.');
        abort_if($user->hasRole('engineer'), 403, 'Engineer accounts cannot be changed here.');
        // A master may not demote or alter another master
        abort_if($user->hasRole('master') && ! $actor->hasRole('engineer'), 403);

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in($this->assignableRoles())],
        ]);

        $user->syncRoles([$validated['role']]);

        return back()->with('success', 'Role updated successfully');
    }
}
