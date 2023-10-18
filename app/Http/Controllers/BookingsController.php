<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class BookingsController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $headers = ['Authorization' => $authorization];
        // Request Booking Data
        $urlBooking = env('APP_URL') . "booking/show-all";
        $requestBooking = $client->get($urlBooking,  ['headers' => $headers]);
        $responseBooking = (string)$requestBooking->getBody();
        $dataBooking = json_decode($responseBooking);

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
        $urlCustomer = env('APP_URL') . "customer/show-all";
        $requestCustomer = $client->get($urlCustomer, ['headers' => $headers]);
        $responseCustomer = (string)$requestCustomer->getBody();
        $dataCustomer = json_decode($responseCustomer);

        // Join the data
        $partnerDictionary = collect($dataPartner->data)->keyBy('id_partner');
        $staffDictionary = collect($dataStaff->data)->keyBy('id_staff');
        $customerDictionary = collect($dataCustomer->data)->keyBy('id_customer');
        
        $data = collect($dataBooking->data)->map(function ($booking) use ($partnerDictionary, $staffDictionary, $customerDictionary) {
            $booking->company_name = $partnerDictionary[$booking->id_partner]->company_name;
            $booking->customer_name = $customerDictionary[$booking->id_customer]->fullname;
            $booking->staff_name = $staffDictionary[$booking->id_staff]->name;

            return $booking;
        });
        dd($data);
        return view('content.booking.booking-page', ['data' => $data]);
    }

    public function details()
    {
        $staticBookingData = [
            (object) [
                'idBooking' => 12,
                'partnerName' => 'Nihala Beauty Salon',
                'customerName' => 'Laksamana',
                'staffName' => 'Jane',
                'servicesSelected' => ['Blow Dry'],
                'customerComment' => 'Hello! I’d like to have a classic bridal makeup.',
                'totalPrice' => 60,
                'bookingDate' => $this->formatRelativeDate(Carbon::tomorrow()),
                'bookingStatus' => 1
            ],
        ];
        return view('content.booking.booking-page-details', compact('staticBookingData'));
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
