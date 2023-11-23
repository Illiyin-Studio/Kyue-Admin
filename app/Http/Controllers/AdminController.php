<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class AdminController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "administrator/show";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);
        return view('content.admin.admin-page', ['data' => $data]);
    }

    public function storeAdmin(Request $request)
    {
        $adminUsername = $request->input('add_username_admin') ?? null;
        $adminEmail = $request->input('add_email_admin') ?? null;
        $adminRole = $request->input('add_role_admin') ?? null;
        $adminPassword = $request->input('add_password_admin') ?? null;

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "administrator/store";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'username' => $adminUsername,
            'email' => $adminEmail,
            'level' => $adminRole,
            'password' => $adminPassword,
            'soft_delete' => 0,
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        if ($data->success) {
            return response()->json($data);
        }
    }
}
