<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingsController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $headers = ['Authorization' => $authorization];
        $dataBooking = null;
        $dataPartner = null;
        $dataStaff = null;
        $dataCustomer = null;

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
        if (isset($dataPartner->data)) {
            $partnerDictionary = collect($dataPartner->data)->keyBy('id_partner');
        }
        if (isset($dataStaff->data)) {
            $staffDictionary = collect($dataStaff->data)->keyBy('id_staff');
        }
        if (isset($dataCustomer->data)) {
            $customerDictionary = collect($dataCustomer->data)->keyBy('id_customer');
        }
        
        $data = null;
        if (isset($dataBooking->data)) {
            $data = collect($dataBooking->data)->map(function ($booking) use ($partnerDictionary, $staffDictionary, $customerDictionary) {
                $booking->company_name = $partnerDictionary[$booking->id_partner]->company_name;
                $booking->customer_name = $customerDictionary[$booking->id_customer]->fullname;
                $booking->staff_name = $staffDictionary[$booking->id_staff]->name;
                $booking->datetime = $this->formatRelativeDate($booking->datetime);
    
                return $booking;
            });
        }
        // dd($data);
        return view('content.booking.booking-page', ['data' => $data]);
    }

    public function details($id)
    {
        $idBooking = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        $headers = ['Authorization' => $authorization];

        // Request Booking With Servicce
        $urlWithService = env('APP_URL') . "booking/show-with-service";
        $body = [
            'id_booking' => $idBooking
        ];
        $requestWithService = $client->post($urlWithService,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseWithService = (string)$requestWithService->getBody();
        $dataWithService = json_decode($responseWithService);
        $dataWithService->data->datetime = Carbon::parse($dataWithService->data->datetime)->format('d M, Y, H:i (T)');

        // Request Booking With Customer
        $urlWithCustomer = env('APP_URL') . "booking/show-with-customer";
        $body = [
            'id_booking' => $idBooking
        ];
        $requestWithCustomer = $client->post($urlWithCustomer,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseWithCustomer = (string)$requestWithCustomer->getBody();
        $dataWithCustomer = json_decode($responseWithCustomer);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show";
        $bodyPartner = [
            'id_partner' => $dataWithService->data->id_partner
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
            'id_staff' => $dataWithService->data->id_staff
        ];
        $requestStaff = $client->post($urlStaff,  [
            'headers' => $headers,
            'form_params' => $bodyStaff
        ]);
        $responseStaff = (string)$requestStaff->getBody();
        $dataStaff = json_decode($responseStaff);
        
        // dd($dataWithCustomer);
        return view('content.booking.booking-page-details', [
            'dataWithService' => $dataWithService,
            'dataWithCustomer' => $dataWithCustomer,
            'dataPartner' => $dataPartner,
            'dataStaff' => $dataStaff
        ]);
    }
    public function preview($id)
    {
        $idBooking = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        $headers = ['Authorization' => $authorization];

        // Request Booking With Servicce
        $urlWithService = env('APP_URL') . "booking/show-with-service";
        $body = [
            'id_booking' => $idBooking
        ];
        $requestWithService = $client->post($urlWithService,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseWithService = (string)$requestWithService->getBody();
        $dataWithService = json_decode($responseWithService);
        $dataWithService->data->datetime = Carbon::parse($dataWithService->data->datetime)->format('d M, Y, H:i (T)');

        // Request Booking With Customer
        $urlWithCustomer = env('APP_URL') . "booking/show-with-customer";
        $body = [
            'id_booking' => $idBooking
        ];
        $requestWithCustomer = $client->post($urlWithCustomer,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseWithCustomer = (string)$requestWithCustomer->getBody();
        $dataWithCustomer = json_decode($responseWithCustomer);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show";
        $bodyPartner = [
            'id_partner' => $dataWithService->data->id_partner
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
            'id_staff' => $dataWithService->data->id_staff
        ];
        $requestStaff = $client->post($urlStaff,  [
            'headers' => $headers,
            'form_params' => $bodyStaff
        ]);
        $responseStaff = (string)$requestStaff->getBody();
        $dataStaff = json_decode($responseStaff);
        
        // dd($dataWithCustomer);
        return view('content.booking.booking-print', [
            'dataWithService' => $dataWithService,
            'dataWithCustomer' => $dataWithCustomer,
            'dataPartner' => $dataPartner,
            'dataStaff' => $dataStaff
        ]);
    }

    public function print($id)
    {
        $idBooking = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        $headers = ['Authorization' => $authorization];

        // Request Booking With Servicce
        $urlWithService = env('APP_URL') . "booking/show-with-service";
        $body = [
            'id_booking' => $idBooking
        ];
        $requestWithService = $client->post($urlWithService,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseWithService = (string)$requestWithService->getBody();
        $dataWithService = json_decode($responseWithService);
        $dataWithService->data->datetime = Carbon::parse($dataWithService->data->datetime)->format('d M, Y, H:i (T)');

        // Request Booking With Customer
        $urlWithCustomer = env('APP_URL') . "booking/show-with-customer";
        $body = [
            'id_booking' => $idBooking
        ];
        $requestWithCustomer = $client->post($urlWithCustomer,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseWithCustomer = (string)$requestWithCustomer->getBody();
        $dataWithCustomer = json_decode($responseWithCustomer);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show";
        $bodyPartner = [
            'id_partner' => $dataWithService->data->id_partner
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
            'id_staff' => $dataWithService->data->id_staff
        ];
        $requestStaff = $client->post($urlStaff,  [
            'headers' => $headers,
            'form_params' => $bodyStaff
        ]);
        $responseStaff = (string)$requestStaff->getBody();
        $dataStaff = json_decode($responseStaff);

        $pdf = Pdf::loadView('content.booking.booking-print', [
            'dataWithService' => $dataWithService,
            'dataWithCustomer' => $dataWithCustomer,
            'dataPartner' => $dataPartner,
            'dataStaff' => $dataStaff
        ]);
        // return $dompdf->stream('booking-details.pdf');
        return $pdf->download('booking-details.pdf');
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
