<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')
            ->leftJoin('user_role', 'users.id', '=', 'user_role.user_id')
            ->leftJoin('roles', 'user_role.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.role_name')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = DB::table('roles')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'email'    => 'required|unique:users',
            'password' => 'required|min:6',
            'role_id'  => 'required',
        ]);

        // Insert user
        $user_id = DB::table('users')->insertGetId([
            'username' => $request->username,
            'email'    => $request->email,
            'password_hash' => Hash::make($request->password), // AUTO HASH
            'created_at' => now()
        ]);

        // Insert role
        DB::table('user_role')->insert([
            'user_id' => $user_id,
            'role_id' => $request->role_id
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat!');
    }

    public function edit($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        $roles = DB::table('roles')->get();
        $user_role = DB::table('user_role')->where('user_id', $id)->first();

        return view('admin.users.edit', compact('user', 'roles', 'user_role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'email'    => 'required',
            'role_id'  => 'required',
        ]);

        DB::table('users')->where('id', $id)->update([
            'username' => $request->username,
            'email'    => $request->email,
        ]);

        // Update role
        DB::table('user_role')->where('user_id', $id)->update([
            'role_id' => $request->role_id
        ]);

        // Optional: update password jika diisi
        if ($request->password) {
            DB::table('users')->where('id', $id)->update([
                'password_hash' => Hash::make($request->password)
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('user_role')->where('user_id', $id)->delete();
        DB::table('users')->where('id', $id)->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }
}
