<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    // =====================
    // LIST
    // =====================
    public function index()
    {
        $permissions = Permission::latest()->get();
        return view('admin.permission.index', compact('permissions'));
    }

    // =====================
    // FORM CREATE
    // =====================
    public function create()
    {
        return view('admin.permission.create');
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name'
        ]);

        Permission::create([
            'name' => $request->name
        ]);

        return redirect('/admin/permission')->with('success', 'Permission berhasil ditambahkan');
    }

    // =====================
    // FORM EDIT
    // =====================
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('admin.permission.edit', compact('permission'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $permission = Permission::findOrFail($id);

        $permission->update([
            'name' => $request->name
        ]);

        return redirect('/admin/permission')->with('success', 'Permission berhasil diupdate');
    }

    // =====================
    // DELETE
    // =====================
    public function destroy($id)
    {
        Permission::destroy($id);
        return back()->with('success', 'Permission berhasil dihapus');
    }
}