<?php

namespace App\Http\Controllers\authentications;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-login-basic');
  }

   public function login(Request $request)
    {
        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        $staticUser = [
            'email' => 'solikin@test.co',
            'password' => 'kyuesuperadmin',
        ];

        if ($credentials['email'] === $staticUser['email'] && $credentials['password'] === $staticUser['password']) {
            return redirect('/'); 
        } else {
            return redirect()->back()->withInput()->withErrors(['email' => 'Wrong password or email!']);
        }
    }

    public function logout()
    {
    //   Auth::logout();
      return redirect('/auth/login-basic');
    }
}
