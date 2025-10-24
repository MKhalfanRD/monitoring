<?php

namespace App\Http\Controllers;

// use App\Models\User;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{
    public function index()
    {
        $users = Users::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'alamat' => 'nullable|string',
            'no_telpon' => 'nullable|string|max:15',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $data = $request->only(['name', 'email', 'alamat', 'no_telpon']);
        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('users', 'public');
            $data['file_path'] = $filePath;
        }

        Users::create($data);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(Users $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, Users $user)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telpon' => 'required|string|max:15',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $data = $request->only(['nama', 'alamat', 'no_telpon']);

        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($user->file_path) {
                Storage::disk('public')->delete($user->file_path);
            }

            $filePath = $request->file('file')->store('users', 'public');
            $data['file_path'] = $filePath;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(Users $user)
    {
        // Hapus file jika ada
        if ($user->file_path) {
            Storage::disk('public')->delete($user->file_path);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
