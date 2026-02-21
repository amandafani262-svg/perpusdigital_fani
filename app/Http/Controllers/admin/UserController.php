<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.data-pengguna', compact('users'));
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back();
    }
}
