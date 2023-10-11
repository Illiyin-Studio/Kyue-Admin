<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class UserController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "customer/show-all";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);
        return view('content.user.user-page', ['data' => $data]);
    }

    public function userDetails($id)
    {
        $userUuid = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "customer/show";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'uuid' => $userUuid
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        return view('content.user.user-details-page', ['data' => $data]);
    }
    public function updateStatus(Request $request)
    {
        $userUuid = $request->input('user_uuid');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "customer/update-status";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'uuid' => $userUuid
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        if ($data->success) {
            return response()->json($userUuid);
        }
        return response()->json($userUuid);
    }
}
