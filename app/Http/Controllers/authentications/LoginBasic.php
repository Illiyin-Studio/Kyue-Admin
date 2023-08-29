<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginBasic extends Controller
{
  public function index(Request $request)
  {
    // $credentials = [
    //         'email' => $request->input('email'),
    //         'password' => $request->input('password'),
    // ];

    // $staticUser = [
    //     'email' => 'solikin@test.co',
    //     'password' => 'solikin',
    // ];

    // if ($credentials['email'] === $staticUser['email'] && $credentials['password'] === $staticUser['password']) {
    //         // Autentikasi berhasil
    //         return redirect('/'); // Ganti ini dengan halaman setelah login
    //     } else {
    //         // Autentikasi gagal
    //         return redirect()->back()->withInput()->withErrors(['email' => 'Wrong email or password!']);
    //     }
  }
}
