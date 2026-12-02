<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:reader,admin']);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Вы не можете изменить свою собственную роль.');
        }

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Роль пользователя обновлена.');
    }
}