<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Exception;

class RoleController extends Controller
{
    public function createRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
            'description' => 'nullable|max:1000',
        ]);

        $role = new Role();
        $role->name = $validated['name'];
        $role->description = $validated['description'];

        try {
            $role->save();
            return response()->json($role);
        } catch (Exception $exception) {
            return response()->json([
                'error' => 'Failed to save role',
                'message' => $exception->getMessage()
            ], 500);
        }
    }

    public function readAllRoles()
    {
        try {
            $roles = Role::all();
            return response()->json($roles);
        } catch (Exception $exception) {
            return response()->json([
                'error' => 'Failed to fetch roles',
                'message' => $exception->getMessage()
            ], 500);
        }
    }
}
