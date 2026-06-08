<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('admin.user.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'phone'    => 'nullable|max:20',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone'    => $validated['phone'] ?? null,
            'is_active'=> true,
        ]);

        $user->assignRole($validated['role']);

        AuditLog::record('create', "User baru dibuat: {$user->name} ({$user->email}) - Role: {$validated['role']}", $user);

        return redirect()->route('user.index')->with('success', "User {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => 'required|max:100',
            'email'     => "required|email|unique:users,email,{$user->id}",
            'password'  => 'nullable|min:8|confirmed',
            'role'      => 'required|exists:roles,name',
            'phone'     => 'nullable|max:20',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);
        $user->syncRoles([$validated['role']]);

        AuditLog::record('update', "User diupdate: {$user->name} - Role: {$validated['role']}", $user);

        return redirect()->route('user.index')->with('success', "User berhasil diupdate.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('user.index')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        AuditLog::record('delete', "User dihapus: {$user->name} ({$user->email})", $user);
        $user->delete();

        return redirect()->route('user.index')->with('success', "User berhasil dihapus.");
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        AuditLog::record('update', "User {$status}: {$user->name}", $user);
        return redirect()->route('user.index')->with('success', "User berhasil {$status}.");
    }
}
