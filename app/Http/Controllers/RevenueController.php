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
        // Request Revenue Data
        $urlRevenue = env('APP_URL') . "revenue/show-all";
        $requestRevenue = $client->get($urlRevenue,  ['headers' => $headers]);
        $responseRevenue = (string)$requestRevenue->getBody();
        $dataRevenue = json_decode($responseRevenue);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show-all";
        $requestPartner = $client->get($urlPartner,  ['headers' => $headers]);
        $responsePartner = (string)$requestPartner->getBody();
        $dataPartner = json_decode($responsePartner);


        // Request Booking Data
        $urlBooking = env('APP_URL') . "booking/show-all";
        $requestBooking = $client->get($urlBooking,  ['headers' => $headers]);
        $responseBooking = (string)$requestBooking->getBody();
        $dataBooking = json_decode($responseBooking);

        // Request Summary Data
        $urlSummary = env('APP_URL') . "revenue/summary";
        $requestSummary = $client->get($urlSummary, ['headers' => $headers]);
        $responseSummary = (string)$requestSummary->getBody();
        $dataSummary = json_decode($responseSummary);


        // Join the data
        $partnerDictionary = null;
        $bookingDictionary = null;
        if (isset($dataPartner->data)) {
            $partnerDictionary = collect($dataPartner->data)->keyBy('id_partner');
        }
        if (isset($dataBooking->data)) {
            $bookingDictionary = collect($dataBooking->data)->keyBy('id_booking');
        }

        $data = null;
        if (isset($dataRevenue->data)) {
            $data = collect($dataRevenue->data)->map(function ($revenue) use ($partnerDictionary, $bookingDictionary) {
                // $date = Carbon::parse($revenue->datetime);
                // $now = Carbon::now();
                // $diffInDays = $date->startOfDay()->diffInDays($now->startOfDay());
                // $formattedDate = '';
                // if ($diffInDays === 0) {
                //     $formattedDate = 'Today, ' . $date->format('d-M-Y');
                // } elseif ($diffInDays === 1) {
                //     $formattedDate = 'Yesterday, ' . $date->format('d-M-Y');
                // } elseif ($diffInDays === -1) {
                //     $formattedDate = 'Tomorrow, ' . $date->format('d-M-Y');
                // } else {
                //     $formattedDate = $date->format('l, d F Y'); // For dates 2 or more days away
                // }
    
                $revenue->datetime = $this->formatRelativeDate($revenue->datetime);
                $revenue->company_name = $partnerDictionary[$revenue->id_partner]->company_name;
                $revenue->booking_service = $bookingDictionary[$revenue->id_booking]->booking_service;
    
    
                return $revenue;
            });
        }
        // dd($data);
        return view('content.revenue.revenue-page')->with('data', $data)->with('summary', $dataSummary);
    }

    public function details($id)
    {
        $idBooking = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        $headers = [
            'Authorization' => $authorization
        ];
        // Request Revenue Data
        $urlRevenue = env('APP_URL') . "revenue/show";
        $body = [
            'id_booking' => $idBooking
        ];
        $request = $client->post($urlRevenue,[
                'headers' => $headers,
                'form_params' => $body
            ]
        );
        $response = (string)$request->getBody();
        $revenueData = json_decode($response);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show";
        $bodyPartner = [
            'id_partner' => $revenueData->data->id_partner
        ];
        $requestPartner = $client->post($urlPartner,  [
            'headers' => $headers,
            'form_params' => $bodyPartner
        ]);
        $responsePartner = (string)$requestPartner->getBody();
        $dataPartner = json_decode($responsePartner);

        // Request Staff Data
        $urlStaff = env('APP_URL') . "partner-staff/details";
        $bodyStaff = [
            'id_staff' => $revenueData->data->id_staff
        ];
        $requestStaff = $client->post($urlStaff,  [
            'headers' => $headers,
            'form_params' => $bodyStaff
        ]);
        $responseStaff = (string)$requestStaff->getBody();
        $dataStaff = json_decode($responseStaff);

        // Request Booking Service Data
        $urlBooking = env('APP_URL') . "booking/show-with-service";
        $bodyBooking = [
            'id_booking' => $revenueData->data->id_booking
        ];
        $requestBooking = $client->post($urlBooking,  [
            'headers' => $headers,
            'form_params' => $bodyBooking
        ]);
        $responseBooking = (string)$requestBooking->getBody();
        $dataBooking = json_decode($responseBooking);
        $dataBooking->data->datetime = Carbon::parse($dataBooking->data->datetime)->format('d M, Y, H:i (T)');

        // Request Booking Customer Data
        $urlBookingCustomer = env('APP_URL') . "booking/show-with-customer";
        $bodyBookingCustomer = [
            'id_booking' => $revenueData->data->id_booking
        ];
        $requestBookingCustomer = $client->post($urlBookingCustomer,  [
            'headers' => $headers,
            'form_params' => $bodyBookingCustomer
        ]);
        $responseBookingCustomer = (string)$requestBookingCustomer->getBody();
        $dataBookingCustomer = json_decode($responseBookingCustomer);

        // Request Staff Data
        $urlCustomer = env('APP_URL') . "customer/show";
        $bodyCustomer = [
            'uuid' => $dataBooking->data->uuid
        ];
        $requestCustomer = $client->post($urlCustomer,  [
            'headers' => $headers,
            'form_params' => $bodyCustomer
        ]);
        $responseCustomer = (string)$requestCustomer->getBody();
        $dataCustomer = json_decode($responseCustomer);

        // dd($dataBookingCustomer);
        return view('content.revenue.revenue-details-page', [
            'revenue' => $revenueData->data,
            'partner' => $dataPartner->data,
            'staff' => $dataStaff->data,
            'customer' => $dataBookingCustomer->data->customer,
            'booking' => $dataBooking->data,
            ]
        );
        // return view('content.revenue.revenue-details-page');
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
