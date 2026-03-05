<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return response()->json($users);
    }

    public function updateRole(Request $request, int $id)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($id);

        // Нельзя менять роль самому себе
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Нельзя изменить свою роль.'], 422);
        }

        $user->update(['role_id' => $request->role_id]);

        return response()->json($user->load('role'));
    }

    public function toggleBlock(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        // Нельзя заблокировать самого себя
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Нельзя заблокировать себя.'], 422);
        }

        $user->update(['is_blocked' => !$user->is_blocked]);

        return response()->json($user->load('role'));
    }
}
