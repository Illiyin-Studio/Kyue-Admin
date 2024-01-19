<?php

namespace App\Http\Controllers\authentications;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;

class UpdatePassword extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-change-password');
  }

  public function store(Request $request)
  {
    $credentials = $request->validate([
      'new-password' => 'required',
      'confirm-new-password' => 'required',
    ]);

    $client = new Client;
    $authorization = Session::get('token');
    $id_admin = Session::get('id_admin');
    $headers = ['Authorization' => $authorization];
    $url = env('APP_URL') . "administrator/store";
    $body = [
        'id_admin' => $id_admin,
        'password' => $credentials['new-password']
    ];
    if ($credentials['new-password'] == $credentials['confirm-new-password']) {
      $request = $client->post($url,  [
          'headers' => $headers,
          'form_params' => $body
      ]);
      $response = $request->getBody();
      $data = json_decode($response);
      if ($data->success) {
          return redirect('/')->withSuccess('Update Password Success!');
      } else {
          return redirect()->back()->withInput()->withErrors(['Failed to Update Password']);
      }
    }else{
      return redirect()->back()->withInput()->withErrors(['Confirm Password not match']);
    }
  }
}
