<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $roles = User::manageableRoles();
        $hasKepalaSekolah = User::hasKepalaSekolah();

        return view('users.index', compact('users', 'roles', 'hasKepalaSekolah'));
    }

    public function create(): View
    {
        $roles = User::manageableRoles();
        $hasKepalaSekolah = User::hasKepalaSekolah();

        return view('users.create', compact('roles', 'hasKepalaSekolah'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(array_keys(User::manageableRoles()))],
        ]);

        if ($validated['role'] === User::ROLE_KEPALA_SEKOLAH && User::hasKepalaSekolah()) {
            return back()->withInput()->withErrors([
                'role' => 'Hanya boleh ada satu akun Kepala Sekolah.',
            ]);
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $roles = User::manageableRoles();
        $hasKepalaSekolah = User::hasKepalaSekolah($user->id);

        return view('users.edit', compact('user', 'roles', 'hasKepalaSekolah'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(array_keys(User::manageableRoles()))],
        ]);

        if ($validated['role'] === User::ROLE_KEPALA_SEKOLAH && User::hasKepalaSekolah($user->id)) {
            return back()->withInput()->withErrors([
                'role' => 'Hanya boleh ada satu akun Kepala Sekolah.',
            ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->withErrors(['error' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        if ($user->letters()->exists()) {
            return redirect()->route('users.index')
                ->withErrors(['error' => 'Akun tidak dapat dihapus karena masih memiliki surat terkait.']);
        }

        if ($user->letterRequests()->exists()) {
            return redirect()->route('users.index')
                ->withErrors(['error' => 'Akun tidak dapat dihapus karena masih memiliki riwayat permintaan surat.']);
        }

        if ($user->approvedLetters()->exists()) {
            return redirect()->route('users.index')
                ->withErrors(['error' => 'Akun tidak dapat dihapus karena masih memiliki riwayat persetujuan surat.']);
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
