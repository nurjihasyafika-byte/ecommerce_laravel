<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Login admin
        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {

            return redirect()->route('admin.dashboard');
        }

        // Login user
        if (Auth::guard('web')->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {

            return redirect()->route('user.dashboard');
        }

        Alert::error('Login Gagal!', 'Email atau Password salah!');
        return back();
    }

    public function admin_logout()
    {
        Auth::logout();

        toast('Berhasil Logout!', 'success');

        return redirect('/');
    }

    public function user_logout()
    {
        Auth::logout();

        toast('Berhasil Logout!', 'success');

        return redirect('/');
    }

    public function register()
    {
        return view('register');
    }

    public function post_register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required',
            'email'    => 'required|email:dns',
            'password' => 'required|min:8|max:8',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal!', 'Pastikan semua terisi dengan benar!');
            return redirect()->back();
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'point'    => 10000,
        ]);

        if ($user) {
            Alert::success(
                'Berhasil!',
                'Akun baru berhasil dibuat, silahkan melakukan login!'
            );

            return redirect('/');
        }

        Alert::error(
            'Gagal!',
            'Akun gagal dibuat, silahkan coba lagi!'
        );

        return redirect()->back();
    }
}