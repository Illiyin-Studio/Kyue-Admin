<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class Analytics extends Controller
{
  public function index()
  {
    $client = new Client;
    $authorization = Session::get('token');
    $headers = ['Authorization' => $authorization];

    // Request Summary Data
    $urlSummary = env('APP_URL') . "admin-dashboard/summary";
    $requestSummary = $client->get($urlSummary,  ['headers' => $headers]);
    $responseSummary = (string)$requestSummary->getBody();
    $dataSummary = json_decode($responseSummary);

    return view('content.dashboard.dashboards-analytics', ['summary' => $dataSummary->data]);
  }

  public function yearlyBooking(Request $request)
  {
    $bookingYear = $request->input('bookingYear');
    $client = new Client;
    $authorization = Session::get('token');
    $headers = ['Authorization' => $authorization];
    $body = [
      'year' => $bookingYear
    ];

    // Request Summary Data
    $urlYearly = env('APP_URL') . "admin-dashboard/booking-list-month";
    $requestYearly = $client->post($urlYearly,  [
      'headers' => $headers,
      'form_params' => $body
    ]);
    $responseYearly = (string)$requestYearly->getBody();
    $dataYearly = json_decode($responseYearly);
    if ($dataYearly->success) {
      return $dataYearly;
    }
    return $dataYearly;
  }
}
