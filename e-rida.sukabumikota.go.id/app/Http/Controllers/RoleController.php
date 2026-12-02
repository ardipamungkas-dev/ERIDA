<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Menampilkan daftar semua role di admin panel.
     */
    public function index()
    {
        $roles = Role::latest()->get(); 
        return view('admin.settings.roles.index', compact('roles'));
    }

    /**
     * Menyimpan role baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'keterangan' => 'nullable|string',
        ]);

        $input = $request->all();
        $input['slug'] = Str::slug($request->name); // Pastikan slug dibuat

        Role::create($input);

        return redirect()->route('admin.settings.roles.index')->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Memperbarui role yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles')->ignore($role->id)],
            'keterangan' => 'nullable|string',
        ]);

        $input = $request->all();
        $input['slug'] = Str::slug($request->name); // Update slug jika nama berubah
        
        $role->update($input);

        return redirect()->route('admin.settings.roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Menghapus role.
     */
    public function destroy($id)
    {
        Role::findOrFail($id)->delete();
        return redirect()->route('admin.settings.roles.index')->with('success', 'Role berhasil dihapus.');
    }
}