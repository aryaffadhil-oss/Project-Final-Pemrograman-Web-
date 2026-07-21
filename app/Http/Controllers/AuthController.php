<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // --- FUNGSI LOGIN ---
    public function login()
    {
        return view('arya.login_ppdb');
    }

    public function prosesLogin(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');
        $role = $request->input('role');

        $user = DB::connection('mysql_login')->table('users')
                    ->where('email', $email)
                    ->where('role', $role)
                    ->first();

        if ($user && Hash::check($password, $user->password)) {
            session([
                'login_sukses' => true,
                'user_name' => $user->nama_lengkap,
                'user_role' => $user->role
            ]);

            $redirectUrl = $user->role === 'admin'
                ? url('/admin/dashboard')
                : url('/homepage');

            return response()->json([
                'status' => 'success',
                'title' => 'Login Berhasil',
                'message' => 'Selamat datang, ' . $user->nama_lengkap . '!',
                'redirect' => $redirectUrl
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'title' => 'Login Gagal',
                'message' => 'Email, password, atau role tidak sesuai.'
            ]);
        }
    }

    // --- FUNGSI HALAMAN REGISTER ---
    public function register()
    {
        return view('arya.register'); 
    }

    public function prosesRegister(Request $request)
    {
        $nama = $request->input('nama');
        $email = $request->input('email');
        $password = $request->input('password');
        $confirmPassword = $request->input('confirmPassword');

        if ($password !== $confirmPassword) {
            return response()->json([
                'status' => 'error',
                'title' => 'Password Tidak Cocok',
                'message' => 'Konfirmasi password tidak cocok!'
            ]);
        }

        DB::connection('mysql_login')->table('users')->insert([
            'nama_lengkap' => $nama,
            'email' => $email,
            'password' => Hash::make($password), 
            'role' => 'user' 
        ]);

        return response()->json([
            'status' => 'success',
            'title' => 'Berhasil!',
            'message' => 'Akun berhasil dibuat. Silakan login.'
        ]);
    }

    // --- FUNGSI HALAMAN LUPA PASSWORD ---
    public function lupaPassword()
    {
        return view('arya.lupa_password'); 
    }

    public function prosesLupaPassword(Request $request)
    {
        $email = $request->input('email');
        $newPassword = $request->input('newPassword');
        $confirmPassword = $request->input('confirmPassword');

        if ($newPassword !== $confirmPassword) {
            return response()->json([
                'status' => 'error',
                'title' => 'Password Tidak Cocok',
                'message' => 'Pastikan password baru dan konfirmasi sama.'
            ]);
        }

        $updated = DB::connection('mysql_login')->table('users')
            ->where('email', $email)
            ->update(['password' => Hash::make($newPassword)]);

        if ($updated) {
            return response()->json([
                'status' => 'success',
                'title' => 'Reset Berhasil',
                'message' => 'Password berhasil diubah. Mengarahkan ke halaman login...'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'title' => 'Email Tidak Ditemukan',
                'message' => 'Tidak ada akun yang terdaftar dengan email tersebut.'
            ]);
        }
    }

    // --- FUNGSI HALAMAN LOGOUT ---
    public function logout()
    {
        session()->forget('login_sukses');
        return redirect('/homepage');
    }
}