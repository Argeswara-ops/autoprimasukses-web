<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::orderByRaw("CASE WHEN approval_status = 'pending' THEN 0 WHEN role = 'super_admin' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->paginate(20);

        $pendingCount = User::where('approval_status', User::APPROVAL_PENDING)->count();

        return view('admin.users.index', compact('users', 'pendingCount'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'approval_status' => User::APPROVAL_APPROVED,
            'approved_at' => now(),
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin_users.index')->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    public function edit(User $adminUser): View
    {
        return view('admin.users.edit', ['user' => $adminUser]);
    }

    public function update(Request $request, User $adminUser): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($adminUser->id)],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($adminUser->id === $request->user()->id && $validated['role'] !== User::ROLE_SUPER_ADMIN) {
            return back()->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $adminUser->update($data);

        return redirect()->route('admin_users.index')->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $adminUser): RedirectResponse
    {
        if ($adminUser->id === $request->user()->id) {
            return redirect()->route('admin_users.index')
                ->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }

        $adminUser->delete();

        return redirect()->route('admin_users.index')->with('success', 'Akun admin berhasil dihapus.');
    }

    public function approve(User $adminUser): RedirectResponse
    {
        $adminUser->update([
            'role' => $adminUser->isSuperAdmin() ? User::ROLE_SUPER_ADMIN : User::ROLE_ADMIN,
            'approval_status' => User::APPROVAL_APPROVED,
            'approved_at' => now(),
        ]);

        return redirect()->route('admin_users.index')
            ->with('success', "Akun {$adminUser->name} ({$adminUser->email}) telah disetujui sebagai {$adminUser->role_label}.");
    }

    public function reject(Request $request, User $adminUser): RedirectResponse
    {
        if ($adminUser->id === $request->user()->id) {
            return redirect()->route('admin_users.index')
                ->with('error', 'Anda tidak dapat menolak akun Anda sendiri.');
        }

        $adminUser->update([
            'approval_status' => User::APPROVAL_REJECTED,
            'approved_at' => null,
        ]);

        return redirect()->route('admin_users.index')
            ->with('success', "Permohonan akses {$adminUser->name} ({$adminUser->email}) telah ditolak.");
    }
}
