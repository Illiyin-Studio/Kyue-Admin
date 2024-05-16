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

    public function termsUse()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/terms-use-show";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);
        return view('content.additional.terms-use-page', ['terms' => $data->data]);
    }

    public function termsUseStore(Request $request)
    {
        $termstitle = $request->input('title');
        $termsContent = $request->input('content');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/terms-use-update";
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

    public function cookies()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/cookie-show";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);

        return view('content.additional.cookie-page', ['cookie' => $data->data]);
    }

    public function cookiesStore(Request $request)
    {
        $cookietitle = $request->input('title');
        $cookieContent = $request->input('content');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/cookie-update";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'title' => $cookietitle,
            'content' => $cookieContent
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

    public function policy()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/privacy-show";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);

        return view('content.additional.policy-page', ['policy' => $data->data]);
    }

    public function policyStore(Request $request)
    {
        $policytitle = $request->input('title');
        $policyContent = $request->input('content');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "additional-pages/privacy-update";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'title' => $policytitle,
            'content' => $policyContent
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
    
}
