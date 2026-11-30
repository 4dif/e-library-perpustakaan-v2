<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $messages = [
            'image.image' => 'Field image harus berupa file gambar.',
            'image.mimes' => 'Field image hanya boleh berupa file dengan format: jpeg, jpg, atau png.',
            'image.max' => 'Ukuran file pada field image tidak boleh lebih dari 1 MB.',
            'email.required' => 'Field email wajib diisi.',
            'email.email' => 'Field email harus berisi alamat email yang valid.',
            'email.max' => 'Field email tidak boleh lebih dari 255 karakter.',
            'email.unique' => 'Field email sudah terdaftar. Silakan gunakan email lain.',
            'role_id.required' => 'Role wajib dipilih.',
        ];

        $request->validate([
            'image' => 'image|mimes:jpeg,jpg,png|max:1024',
            'email' => 'required|email|max:255|unique:users',
            // PERBAIKAN: role_id wajib, kolom role_id di database tidak boleh NULL
            'role_id' => 'required|in:1,2',
        ], $messages);

        // Upload dan simpan gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profil-pic', 'public');
        } else {
            $imagePath = 'profil-pic/default.jpg';
        }

        // Simpan data ke dalam database
        $data = $request->only(['nama', 'alamat', 'email', 'role_id']);
        $data['image'] = $imagePath;
        $data['password'] = Hash::make('password');
        $data['is_active'] = 1;

        User::create($data);

        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        return json_encode($user);
    }

    public function edit(User $user)
    {
        // PERBAIKAN: modul memanggil view('users.edit') yang tidak pernah dibuat.
        // Edit user dilakukan lewat modal di halaman index.
        return redirect()->route('admin.master.user.index');
    }

    public function update(Request $request, User $user)
    {
        $messages = [
            'image.image' => 'Field image harus berupa file gambar.',
            'image.mimes' => 'Field image hanya boleh berupa file dengan format: jpeg, jpg, atau png.',
            'image.max' => 'Ukuran file pada field image tidak boleh lebih dari 1 MB.',
        ];

        $request->validate([
            'image' => 'image|mimes:jpeg,jpg,png|max:1024',
        ], $messages);

        // Simpan data ke dalam database
        $data = $request->only(['nama', 'alamat', 'email', 'role_id']);

        if ($request->file('image')) {
            if ($request->oldImage && $request->oldImage <> 'profil-pic/default.jpg') {
                Storage::delete($request->oldImage);
            }
            $imagePath = $request->file('image')->store('profil-pic');
            $data['image'] = $imagePath;
        }
        $data['is_active'] = $request->status;

        User::where('id', $user->id)->update($data);

        return redirect()->back()->with('success', 'User berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        // PERBAIKAN: admin tidak bisa menghapus akunnya sendiri yang sedang dipakai login
        if ($user->id == auth()->id()) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus akun yang sedang login.');
        }

        try {
            // PERBAIKAN: User::destroy('id', $user->id) diganti $user->delete()
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'User tidak bisa dihapus karena masih memiliki data peminjaman.');
        }

        if ($user->image && $user->image <> 'profil-pic/default.jpg') {
            Storage::delete($user->image);
        }
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    public function resetPassword(User $user)
    {
        User::where('id', $user->id)->update(['password' => Hash::make('password')]);
        return redirect()->route('admin.master.user.index')->with('success', 'Password berhasil direset');
    }
}
