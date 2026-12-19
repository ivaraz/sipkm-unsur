<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAkunRoleRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class AkunRoleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $role = $request->string('role')->toString();
        $status = $request->string('status')->toString();

        $users = User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($query) => $query->where('status_akun', $status))
            ->when($role !== '', fn ($query) => $query->whereHas('roles', fn ($roles) => $roles->where('name', $role)))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (User $user) => [
                'id' => $user->id_user,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'status_akun' => $user->status_akun,
                'roles' => $user->getRoleNames()->values()->all(),
            ]);

        return Inertia::render('admin/akun-role', [
            'users' => $users,
            'roles' => Role::where('guard_name', 'web')
                ->orderBy('name')
                ->get(['name'])
                ->pluck('name')
                ->values(),
            'filters' => [
                'search' => $search,
                'role' => $role,
                'status' => $status,
            ],
        ]);
    }

    public function update(UpdateAkunRoleRequest $request, User $account)
    {
        if ($account->is(Auth::user()) && (
            $request->validated('status_akun') === 'nonaktif'
            || ! in_array('admin', $request->validated('roles'), true)
        )) {
            return back()->withErrors([
                'roles' => 'Akun admin yang sedang digunakan tidak boleh dinonaktifkan atau kehilangan role admin.',
            ]);
        }

        DB::transaction(function () use ($request, $account) {
            $account->update([
                'status_akun' => $request->validated('status_akun'),
            ]);
            $account->syncRoles($request->validated('roles'));
        });

        return back()->with('success', 'Status akun dan role berhasil diperbarui.');
    }
}
