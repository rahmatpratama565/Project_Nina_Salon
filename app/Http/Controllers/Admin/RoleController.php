<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller
{
    // =====================
    // LIST
    // =====================
    public function index()
    {
        $roles = Role::latest()->get();
        return view('admin.role.index', compact('roles'));
    }

    // =====================
    // FORM CREATE (FIX 🔥)
    // =====================
    public function create()
    {
        $permissions = Permission::all(); // ✅ WAJIB

        return view('admin.role.create', compact('permissions'));
    }

    // =====================
    // STORE + SIMPAN PERMISSION (FIX 🔥)
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name'
        ]);

        // buat role
        $role = Role::create([
            'name' => $request->name
        ]);

        // 🔥 simpan permission ke role
        $role->permissions()->sync($request->permissions ?? []);

        return redirect('/admin/role')->with('success', 'Role berhasil dibuat');
    }

    // =====================
    // FORM EDIT
    // =====================
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();

        return view('admin.role.edit', compact('role', 'permissions'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $role->update([
            'name' => $request->name
        ]);

        // 🔥 update permission
        $role->permissions()->sync($request->permissions ?? []);

        return redirect('/admin/role')->with('success', 'Role & permission berhasil diupdate');
    }

    // =====================
    // DELETE
    // =====================
    public function destroy($id)
    {
        Role::destroy($id);
        return back()->with('success', 'Role berhasil dihapus');
    }
}