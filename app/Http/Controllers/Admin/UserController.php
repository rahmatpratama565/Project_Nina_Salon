<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =====================
    // LIST USER
    // =====================

    public function index()
    {
        $users = User::with('role')
            ->latest()
            ->get();

        return view(
            'admin.user.index',
            compact('users')
        );
    }

    // =====================
    // FORM CREATE
    // =====================

    public function create()
    {
        $roles = Role::all();

        return view(
            'admin.user.create',
            compact('roles')
        );
    }

    // =====================
    // STORE
    // =====================

    public function store(Request $request)
    {
        // VALIDATION

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email',

            'phone' => 'required',

            'password' => 'required|min:6',

            'role_id' => 'required'
        ]);

        // CREATE USER

        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'password' => Hash::make(
                $request->password
            ),

            'role_id' => $request->role_id
        ]);

        // REDIRECT

        return redirect('/admin/user')
            ->with(
                'success',
                'User berhasil ditambahkan'
            );
    }

    // =====================
    // FORM EDIT
    // =====================

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $roles = Role::all();

        return view(
            'admin.user.edit',
            compact(
                'user',
                'roles'
            )
        );
    }

    // =====================
    // UPDATE
    // =====================

    public function update(Request $request, $id)
    {
        // VALIDATION

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email,' . $id,

            'phone' => 'required',

            'role_id' => 'required'
        ]);

        // FIND USER

        $user = User::findOrFail($id);

        // UPDATE USER

        $user->update([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'role_id' => $request->role_id
        ]);

        // UPDATE PASSWORD OPTIONAL

        if ($request->password) {

            $user->update([

                'password' => Hash::make(
                    $request->password
                )
            ]);
        }

        // REDIRECT

        return redirect('/admin/user')
            ->with(
                'success',
                'User berhasil diupdate'
            );
    }

    // =====================
// DELETE
// =====================

public function destroy($id)
{
    // ================= FIND USER =================

    $user = User::with('role')
        ->findOrFail($id);

    // ================= CEK ROLE ADMIN =================

    if (
        $user->role &&
        $user->role->name == 'admin'
    ) {

        return back()->with(
            'error',
            'Role admin tidak bisa dihapus'
        );
    }

    // ================= DELETE USER =================

    $user->delete();

    // ================= REDIRECT =================

    return back()->with(
        'success',
        'User berhasil dihapus'
    );
}
}