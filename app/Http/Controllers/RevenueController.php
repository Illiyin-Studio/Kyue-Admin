<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class RevenueController extends Controller
{

    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $headers = ['Authorization' => $authorization];
        // Request Booking Data
        $urlRevenue = env('APP_URL') . "revenue/show-all";
        $requestRevenue = $client->get($urlRevenue,  ['headers' => $headers]);
        $responseRevenue = (string)$requestRevenue->getBody();
        $dataRevenue = json_decode($responseRevenue);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show-all";
        $requestPartner = $client->get($urlPartner,  ['headers' => $headers]);
        $responsePartner = (string)$requestPartner->getBody();
        $dataPartner = json_decode($responsePartner);

        // Request Staff Data
        $urlStaff = env('APP_URL') . "partner-staff/show-all";
        $requestStaff = $client->get($urlStaff,  ['headers' => $headers]);
        $responseStaff = (string)$requestStaff->getBody();
        $dataStaff = json_decode($responseStaff);

        // Request Customer Data
        $urlSummary = env('APP_URL') . "revenue/summary";
        $requestSummary = $client->get($urlSummary, ['headers' => $headers]);
        $responseSummary = (string)$requestSummary->getBody();
        $dataSummary = json_decode($responseSummary);
        

        // Join the data
        $partnerDictionary = collect($dataPartner->data)->keyBy('id_partner');
        $staffDictionary = collect($dataStaff->data)->keyBy('id_staff');
        

        $data = collect($dataRevenue->data)->map(function ($revenue) use ($partnerDictionary, $staffDictionary) {
            $date = Carbon::parse($revenue->datetime);
            $now = Carbon::now();
            $diffInDays = $date->startOfDay()->diffInDays($now->startOfDay());
            $formattedDate = '';
            if ($diffInDays === 0) {
                $formattedDate = 'Today, ' . $date->format('d-M-Y');
            } elseif ($diffInDays === 1) {
                $formattedDate = 'Yesterday, ' . $date->format('d-M-Y');
            } elseif ($diffInDays === -1) {
                $formattedDate = 'Tomorrow, ' . $date->format('d-M-Y');
            } else {
                $formattedDate = $date->format('l, d F Y'); // For dates 2 or more days away
            }

            $revenue->datetime = $formattedDate;
            $revenue->company_name = $partnerDictionary[$revenue->id_partner]->company_name;
            $revenue->staff_name = $staffDictionary[$revenue->id_staff]->name;
            

            return $revenue;
        });


        // dd($dataSummary);
        return view('content.revenue.revenue-page')->with('data', $data)->with( 'summary', $dataSummary);
    }

    public function details()
    {
        $staticRevenuegData = [
            (object) [
                'transactionID' => 12,
                'bookingDate' => $this->formatRelativeDate(Carbon::tomorrow()),
                'salonName' => 'Nihala Beauty Salon',
                'servicesSelected' => ['Blow Dry'],
                'totalPrice' => 60,
            ],
            (object) [
                'transactionID' => 14,
                'bookingDate' => $this->formatRelativeDate(Carbon::create(2023, 8, 31)),
                'salonName' => 'Nihala Beauty Salon',
                'servicesSelected' => ['Blow Dry', 'Fresh Cut'],
                'totalPrice' => 88,
            ],
        ];
        // return view('content.revenue.revenue-page', compact('staticBookingData'));    
        return view('content.revenue.revenue-details-page');
    }

    // Function to format the date
    private function formatRelativeDate($date)
    {
        $carbonDate = Carbon::parse($date);
        $currentDate = Carbon::now();

        if ($carbonDate->toDateString() === $currentDate->toDateString()) {
            return 'Today, ' . $carbonDate->format('j F Y');
        } elseif ($carbonDate->toDateString() === $currentDate->addDay()->toDateString()) {
            return 'Tomorrow, ' . $carbonDate->format('j F Y');
        } elseif ($carbonDate->toDateString() === $currentDate->isYesterday()) {
            return 'Yesterday, ' . $carbonDate->format('j F Y');
        } else {
            return $carbonDate->format('l, j F Y');
        }
    }
}
