<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "admin-notifications/show-all";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();

        $data = json_decode($response);

        $desiredStatus = 0;
        $filteredData = array_filter($data->data, function ($item) use ($desiredStatus) {
            return $item->status === $desiredStatus;
        });
        $notification = array_map(function ($item) {
            $createdDate = Carbon::parse($item->created_at);
            $item->date = $createdDate->diffForHumans();
            return $item;
        }, $filteredData);

        return response()->json($notification);
    }
    public function showAllNotif()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "admin-notifications/show-all";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();

        $data = json_decode($response);

        // $desiredStatus = 0;
        // $filteredData = array_filter($data->data, function ($item) use ($desiredStatus) {
        //     return $item;
        // });
        $notification = array_map(function ($item) {
            $createdDate = Carbon::parse($item->created_at);
            $item->date = $createdDate->diffForHumans();
            return $item;
        }, $data->data);

        // return response()->json($notification);
        return view('content.notification.notification-page', ['notifications' => $notification]);
    }
    public function readAll()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "admin-notifications/read-all";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();

        $data = json_decode($response);

        return response()->json($data);
    }
    public function readNotif(Request $request)
    {
        $notificationId = $request->input('notificationId');
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "admin-notifications/read";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'id_admin_notifications' => $notificationId
        ];
        $request = $client->post($url,  ['headers' => $headers,'form_params' => $body]);
        $response = (string)$request->getBody();

        $data = json_decode($response);

        return response()->json($notificationId);
    }

    public function showCategory($id)
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "categories/show";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'id_category' => $id
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        return response()->json($data);
    }

    public function updateCategory(Request $request)
    {
        $categoryId = $request->input('id_category');
        $categoryIcon = $request->file('icon_category') ?? null;
        $categoryName = $request->input('name_category') ?? null;
        // $imageData = file_get_contents($categoryIcon->path());
        // $base64Icon = base64_encode($imageData);

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "categories/store";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'id_category' => $categoryId,
            'icon' => $categoryIcon,
            'category' => $categoryName,
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        if ($data->success) {
            // return response()->json(['succes' => true]);
            return response()->json($categoryIcon);
        }
    }

    public function storeCategory(Request $request)
    {
        $categoryIcon = $request->file('add_icon_category') ?? null;
        $categoryName = $request->input('add_name_category') ?? null;
        
        

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "categories/store";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'icon' => $categoryIcon,
            'soft_delete' => 0,
            'category' => $categoryName,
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
