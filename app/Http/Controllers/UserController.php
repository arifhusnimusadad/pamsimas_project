<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $petugas = User::where('role', 'petugas')->get();
        return view('admin.manajemen_user', compact('users', 'petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'role' => 'required',
            'password' => 'required|min:6',
        ]);

        if ($request->role === 'pelanggan') {
            $request->validate([
                'no_hp' => 'required',
                'alamat' => 'required',
                'petugas_id' => 'required|exists:users,id',
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        if ($request->role === 'pelanggan') {
            Pelanggan::create([
                'user_id' => $user->id,
                'nama' => $request->name,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'status' => 'aktif',
                'petugas_id' => $request->petugas_id,
            ]);
        }

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required',
        ]);

        // Update data user
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        // Jika role pelanggan
        if ($request->role === 'pelanggan') {
            // Validasi tambahan
            $request->validate([
                'no_hp' => 'required',
                'alamat' => 'required',
                'petugas_id' => 'required|exists:users,id',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            // Jika belum punya data pelanggan, buat baru
            if (!$user->pelanggan) {
                Pelanggan::create([
                    'user_id' => $user->id,
                    'nama' => $request->name,
                    'alamat' => $request->alamat,
                    'no_hp' => $request->no_hp,
                    'status' => $request->status,
                    'petugas_id' => $request->petugas_id,
                ]);
            } else {
                // Jika sudah ada, update
                $user->pelanggan->update([
                    'nama' => $request->name,
                    'alamat' => $request->alamat,
                    'no_hp' => $request->no_hp,
                    'status' => $request->status,
                    'petugas_id' => $request->petugas_id,
                ]);
            }
        } else {
            // Jika role diubah menjadi selain pelanggan, hapus data pelanggan
            if ($user->pelanggan) {
                $user->pelanggan->delete();
            }
        }

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui');
    }


    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = Hash::make('password');
        $user->save();

        return redirect()->route('admin.user.index')->with('success', 'Password berhasil direset ke default.');
    }
}
