<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Kita hanya mengambil user yang rolenya 'customer'
        $users = User::where('role', 'customer')
                     ->orderBy('is_member', 'desc') // Member VIP muncul di atas
                     ->get();

        return view('admin.users.index', compact('users'));
    }

    public function toggleMember($id)
    {
        $user = User::findOrFail($id);
        $user->is_member = !$user->is_member; // Balikkan status (jika true jadi false, dst)
        $user->save();

        return back()->with('success', 'Status membership ' . $user->name . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Akun pelanggan berhasil dihapus.');
    }
}