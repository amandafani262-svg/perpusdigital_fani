<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataPenggunaController extends Controller
{
    // tampil data
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.data-pengguna.index', compact('users'));
    }

    // form tambah
    public function create()
    {
        return view('admin.data-pengguna.create');
    }

    // simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas,user'
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()
            ->route('admin.data-pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan');
    }

    // form edit
    public function edit(User $data_pengguna)
    {
        return view('admin.data-pengguna.edit', [
            'user' => $data_pengguna
        ]);
    }

    // update data
    public function update(Request $request, User $data_pengguna)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $data_pengguna->id,
            'role' => 'required|in:admin,petugas,user'
        ]);

        $data_pengguna->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role
        ]);

        if ($request->password) {
            $data_pengguna->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return redirect()
            ->route('admin.data-pengguna.index')
            ->with('success', 'Data pengguna berhasil diupdate');
    }

    // hapus
    public function destroy(User $data_pengguna)
    {
        $data_pengguna->delete();

        return redirect()
            ->route('admin.data-pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus');
    }
}
