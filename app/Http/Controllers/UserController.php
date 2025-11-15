<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;


class UserController extends Controller
{
     public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'created_by' => 'system',
            'created_on' => Carbon::now(),
            'updated_by' => 'system',
            'updated_on' => Carbon::now(),
            'Active' => true
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function toggle($id)
    {
        $user = User::findOrFail($id);

        $user->Active = !$user->Active; // toggle aktif/nonaktif
        $user->save();

        return redirect()->route('users.index')->with('success', 'User status updated!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required',
            'role' => 'required',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'updated_by' => 'system',
            'updated_on' => Carbon::now(),
            'Active' => $request->Active ? 1 : 0,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
