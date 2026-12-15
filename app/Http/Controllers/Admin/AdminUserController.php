<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    // Menampilkan daftar seluruh user (Admin, Teknisi, Pelanggan)
    public function index(Request $request)
    {
        $roleFilter = $request->query('role');

        $users = User::when($roleFilter, function ($query, $roleFilter) {
                return $query->where('role', $roleFilter);
            })
            ->orderByRaw("FIELD(role, 'admin', 'teknisi', 'pelanggan')")
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung ringkasan jumlah per role
        $counts = [
            'all'       => User::count(),
            'admin'     => User::where('role', 'admin')->count(),
            'teknisi'   => User::where('role', 'teknisi')->count(),
            'pelanggan' => User::where('role', 'pelanggan')->count(),
        ];

        return view('admin.user.index', compact('users', 'counts', 'roleFilter'));
    }

    // Menyimpan akun Admin atau Teknisi baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,teknisi',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique'       => 'Email ini sudah terdaftar pada akun lain.',
            'role.in'            => 'Admin hanya dapat menambahkan role Admin atau Teknisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.user.index')
                         ->with('success', 'Akun ' . strtoupper($request->role) . ' (' . $request->name . ') berhasil ditambahkan!');
    }

    // Menghapus akun user (dilindungi agar tidak menghapus akun sendiri)
    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $user = User::findOrFail($id);
        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$nama} berhasil dihapus dari sistem.");
    }
}