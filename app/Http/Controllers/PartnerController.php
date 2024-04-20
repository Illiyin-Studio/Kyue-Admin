<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class PartnerController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "partner/show-all";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($url,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $data = json_decode($response);
        // dd($data->data);
        return view('content.partner.partner-page', ['data' => $data]);
    }

    public function details($id)
    {
        $idPartner = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        $urlPartner = env('APP_URL') . "partner/show";
        $urlCustomer = env('APP_URL') . "customer/show-all";
        $urlPartnerReviews = env('APP_URL') . "partner/reviews";
        $urlPartnerStaff = env('APP_URL') . "partner-staff/list";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'id_partner' => $idPartner
        ];

        // Request partner Data
        $requestPartner = $client->post($urlPartner,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responsePartner = $requestPartner->getBody();
        $partnerData = json_decode($responsePartner);

        // Request customer Data
        $requestCustomer = $client->get($urlCustomer,  ['headers' => $headers]);
        $responseCustomer = $requestCustomer->getBody();
        $customerData = json_decode($responseCustomer);
        $customerCollection = null;
        if (isset($customerData->data)) {
            $customerCollection = $customerData->data;
        }

        // Request Partner Reviews
        $requestReviews = $client->post($urlPartnerReviews,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responseReviews = $requestReviews->getBody();
        $partnerReviews = json_decode($responseReviews);
        $reviewsCollection = $partnerReviews->data;

        // Request partner staff Data
        $requestPartnerStaff = $client->post($urlPartnerStaff,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responsePartnerStaff = $requestPartnerStaff->getBody();
        $partnerStaffRaw = json_decode($responsePartnerStaff);
        if ($partnerStaffRaw->success) {
            $partnerStaffData = $partnerStaffRaw;
        } else {
            $partnerStaffData = null;
        }
        
        // Use collections to join the data
        // dd($partnerReviews);
        if ($reviewsCollection != "Reviews is empty") {
            $reviewsData = collect($reviewsCollection)->map(function ($review) use ($customerCollection) {
                $customer = collect($customerCollection)->firstWhere('id_customer', $review->id_customer);
                $review->customer_name = $customer->fullname;
                $review->customer_icon = $customer->profile_icon;
                $review->created_at = Carbon::parse($review->created_at)->diffForHumans();
                return $review;
            });
        } else {
            $reviewsData = null;
        }

        return view('content.partner.partner-details-page', [
            'partnerData' => $partnerData->data,
            'partnerStaffData' => $partnerStaffData,
            'partnerReviews' => $reviewsData,
        ]);
    }

    public function updateStatus(Request $request)
    {
        $partnerUuid = $request->input('partner_uuid');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "partner/update-status";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'uuid' => $partnerUuid
        ];
        $request = $client->post($url,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $response = $request->getBody();
        $data = json_decode($response);
        if ($data->success) {
            return response()->json($partnerUuid);
        }
        return response()->json($partnerUuid);
    }
}
