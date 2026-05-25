<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // tampilkan semua kategori
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    // form tambah
    public function create()
    {
        return view('admin.category.create');
    }

    // simpan data
    public function store(Request $request)
    {
        Category::create([
            'name' => $request->name
        ]);

        return redirect('/admin/category');
    }

    // form edit
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name
        ]);

        return redirect('/admin/category');
    }

    // hapus data
    public function destroy($id)
    {
        Category::destroy($id);
        return back()->with('success', 'Kategori berhasil dihapus');
    }
}