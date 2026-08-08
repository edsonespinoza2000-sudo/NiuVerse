<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withTrashed()->paginate(30); // el admin ve también los borrados
        return view('admin.users.index', compact('users'));
    }

    public function ban(User $user)
    {
        $user->update(['is_banned' => true, 'banned_at' => now()]);
        return back()->with('status', "Usuario {$user->username} baneado.");
    }

    public function unban(User $user)
    {
        $user->update(['is_banned' => false, 'banned_at' => null]);
        return back()->with('status', "Usuario {$user->username} reactivado.");
    }

    // Eliminación por admin (soft delete, igual que la del propio usuario)
    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('status', 'Cuenta eliminada (soft delete).');
    }

    public function restore(int $id)
    {
        User::withTrashed()->findOrFail($id)->restore();
        return back()->with('status', 'Cuenta restaurada.');
    }
}