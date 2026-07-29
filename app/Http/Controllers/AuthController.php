<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= LOGIN VIEW =================

    public function showLogin()
    {
        return view('auth.login');
    }

    // ================= REGISTER VIEW =================

    public function showRegister()
    {
        return view('auth.register');
    }

    // ================= REGISTER =================

    public function register(Request $request)
    {
        // VALIDATION

       $request->validate([
    'name' => 'required',
    'email' => 'required|email|unique:users',
    'phone' => 'required',
    'password' => [
        'required',
        'min:6',
        'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/',
        'confirmed'
    ],
], [
    'name.required' => 'Nama lengkap wajib diisi.',

    'email.required' => 'Email wajib diisi.',
    'email.email' => 'Format email tidak valid.',
    'email.unique' => 'Email sudah terdaftar.',

    'phone.required' => 'Nomor telepon wajib diisi.',

    'password.required' => 'Password wajib diisi.',
    'password.min' => 'Password minimal 6 karakter.',
    'password.regex' => 'Password harus mengandung minimal 1 huruf dan 1 angka.',
    'password.confirmed' => 'Konfirmasi password tidak cocok.',
]);

        // GET ROLE PELANGGAN

        $role = Role::where(
            'name',
            'pelanggan'
        )->first();

        // ROLE NOT FOUND

        if (!$role) {

            return back()->with(
                'error',
                'Role pelanggan belum ada'
            );
        }

        // CREATE USER

        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'password' => Hash::make(
                $request->password
            ),

            'role_id' => $role->id
        ]);

        // REDIRECT

        return redirect('/login')->with(
            'success',
            'Registrasi berhasil'
        );
    }

   // ================= LOGIN =================

public function login(Request $request)
{
    // VALIDATION

    $request->validate([

        'email' => 'required|email',

        'password' => 'required',
    ]);

    // =====================
    // CEK EMAIL
    // =====================

    $user = User::where(
        'email',
        $request->email
    )->first();

    // EMAIL TIDAK DITEMUKAN

    if (!$user) {

        return back()->with(

            'error',

            'Email salah'
        );
    }

    // =====================
    // CEK PASSWORD
    // =====================

    if (
        !Hash::check(
            $request->password,
            $user->password
        )
    ) {

        return back()->with(

            'error',

            'Password salah'
        );
    }

    // =====================
    // LOGIN SUCCESS
    // =====================

    Auth::login($user);

    // ADMIN

    if (
        $user->role &&
        $user->role->name == 'admin'
    ) {

        return redirect()->intended(
            '/admin'
        );
    }

    // OWNER

    if (
        $user->role &&
        $user->role->name == 'owner'
    ) {

        return redirect()->intended(
            '/owner'
        );
    }

    // PELANGGAN

    return redirect()->intended(
        '/dashboard'
    );
}
    // ================= LOGOUT =================

    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}