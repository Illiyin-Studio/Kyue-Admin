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
    
    // Request Revenue Data
    $urlRevenue = env('APP_URL') . "admin-dashboard/revenue-list-month";
    $thisYear = now()->year;
    $body = ['year' => $thisYear];
    $requestRevenue = $client->post($urlRevenue,  ['headers' => $headers, 'form_params' => $body]);
    $responseRevenue = (string)$requestRevenue->getBody();
    $dataRevenue = json_decode($responseRevenue);
    $revenueWithTotal = array_sum((array) $dataRevenue->data->booking_list);
    $dataRevenue->data->total = $revenueWithTotal;

    $urlRegistered = env('APP_URL') . "admin-dashboard/registered";
    $requestRegistered = $client->get($urlRegistered,  ['headers' => $headers]);
    $responseRegistered = (string)$requestRegistered->getBody();
    $dataRegistered = json_decode($responseRegistered);

    $urlLoggedin = env('APP_URL') . "admin-dashboard/loggedin";
    $requestLoggedin = $client->get($urlLoggedin,  ['headers' => $headers]);
    $responseLoggedin = (string)$requestLoggedin->getBody();
    $dataLoggedin = json_decode($responseLoggedin);

    $urlNonactive = env('APP_URL') . "admin-dashboard/nonactive";
    $requestNonactive = $client->get($urlNonactive,  ['headers' => $headers]);
    $responseNonactive = (string)$requestNonactive->getBody();
    $dataNonactive = json_decode($responseNonactive);

    return view('content.dashboard.dashboards-analytics', [
      'summary' => $dataSummary->data,
      'revenue' => $dataRevenue->data,
      'registered' => $dataRegistered->data,
      'loggedin' => $dataLoggedin->data,
      'nonactive' => $dataNonactive->data
    ]);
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
