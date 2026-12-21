<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $admins = User::latest()->paginate(10)->withQueryString();
        $totalAdmins = User::count();
        return view('admin.users.index', compact('admins', 'totalAdmins'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar sebagai admin.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $admin = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => Hash::make($data['password']),
        ]);

        ActivityLog::record('admin', 'Tambah Admin', "Menambahkan akun admin baru: {$admin->name} ({$admin->email})");

        return redirect()->route('admin.users.index')
            ->with('success', "Akun admin \"{$admin->name}\" berhasil ditambahkan!");
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'new_password' => ['required', 'string', 'min:6'],
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $user->update(['password' => Hash::make($data['new_password'])]);

        ActivityLog::record('admin', 'Reset Password Admin', "Mengubah password akun admin: {$user->name} ({$user->email})");

        return back()->with('success', "Password admin \"{$user->name}\" berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['admin' => 'Kamu tidak bisa menghapus akun yang sedang digunakan.']);
        }

        if (User::count() <= 1) {
            return back()->withErrors(['admin' => 'Minimal harus ada 1 akun admin aktif di dalam sistem.']);
        }

        $name = $user->name;
        $email = $user->email;
        $user->delete();

        ActivityLog::record('admin', 'Hapus Admin', "Menghapus akun admin: {$name} ({$email})");

        return back()->with('success', "Akun admin \"{$name}\" berhasil dihapus.");
    }
}
