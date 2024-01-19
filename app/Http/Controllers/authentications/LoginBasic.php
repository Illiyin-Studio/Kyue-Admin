<?php

namespace App\Http\Controllers\authentications;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;

class LoginBasic extends Controller
{
    public function index()
    {
        return view('content.authentications.auth-login-basic');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $client = new Client;
        $url = env('APP_URL') . "administrator/login";
        $body = [
            'email' => $credentials['email'],
            'password' => $credentials['password']
        ];
        $request = $client->post($url,  [
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        if ($data->success) {
            Session::put('token', $data->data->token);
            Session::put('level', $data->data->level);
            Session::put('username', $data->data->username);
            Session::put('id_admin', $data->data->id);
            Session::put('login', TRUE);
            if ($data->data->level != 3) {
                Session::put('superadmin', TRUE);
            }
            return redirect('/')->withSuccess('You have successfully logged in!');
        } else {
            return redirect()->back()->withInput()->withErrors(['email' => 'Wrong password or email!']);
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect('/auth/login-basic')->withSuccess('You have logged out!');
    }
}
