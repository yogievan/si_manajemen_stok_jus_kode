<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class authController extends Controller
{
    public function loginView()
    {
        return view('auth.login');
    }

    public function registerView()
    {
        // Ganti 'id' menjadi 'id_user' jika primary key tabel users Anda bernama id_user
        $users = User::orderBy('id', 'desc')->paginate(10);

        return view('auth.registerAkunPengguna', compact('users'));
    }

    public function registerAkunTambah(Request $request)
    {
        $validated = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', Rule::in(['inventoryControl', 'storeManager'])],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:3', 'max:12'],
        ], [
            'nama_pengguna.required' => 'Nama lengkap wajib diisi.',
            'nama_pengguna.max' => 'Nama lengkap maksimal 100 karakter.',
            'jabatan.required' => 'Jabatan kerja wajib dipilih.',
            'jabatan.in' => 'Jabatan yang dipilih tidak sesuai.',
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.unique' => 'Username sudah digunakan, silakan gunakan username lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 3 karakter.',
            'password.max' => 'Password maksimal 12 karakter.',
        ]);
        
        User::create([
            'nama_pengguna' => $validated['nama_pengguna'],
            'jabatan' => $validated['jabatan'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        Alert::toast('Akun Pengguna telah ditambahkan!', 'success');

        return redirect()->route('inventoryControl.registerAkun');
    }

    public function autentikasiAkunPengguna(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->jabatan === 'inventoryControl') {
                Alert::toast('Selamat datang, ' . $user->nama_pengguna . '!', 'success');
                return redirect()->route('inventoryControl.dashboard');
            }

            if ($user->jabatan === 'storeManager') {
                Alert::toast('Selamat datang, ' . $user->nama_pengguna . '!', 'success');
                return redirect()->route('manager.dashboard');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Jabatan akun tidak dikenali.',
            ])->onlyInput('username');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Alert::toast('Kamu sudah logout!', 'success');

        return redirect()->route('login');
    }
}