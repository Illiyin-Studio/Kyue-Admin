<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class AdditionalController extends Controller
{
    public function terms()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/terms-show";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);

        return view('content.additional.terms-page', ['terms' => $data->data]);
    }

    public function termsStore(Request $request)
    {
        $termstitle = $request->input('title');
        $termsContent = $request->input('content');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/terms-update";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'title' => $termstitle,
            'content' => $termsContent
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        // if ($data->success) {
        //     return response()->json($termsContent);
        // }
        return response()->json($data);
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
    
}
