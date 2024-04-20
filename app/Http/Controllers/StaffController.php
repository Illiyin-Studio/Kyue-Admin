<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class StaffController extends Controller
{
    public function index()
    {
        $client = new Client;
        $authorization = Session::get('token');
        // Request Staff Data
        $urlStaff = env('APP_URL') . "partner-staff/show-all";
        $headers = [
            'Authorization' => $authorization
        ];
        $request = $client->get($urlStaff,  ['headers' => $headers]);
        $response = (string)$request->getBody();
        $staffData = json_decode($response);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show-all";
        $headerspartner = [
            'Authorization' => $authorization
        ];
        $requestPartner = $client->get($urlPartner,  ['headers' => $headerspartner]);
        $responsePartner = (string)$requestPartner->getBody();
        $partnerData = json_decode($responsePartner);

        $data = null;
        if (isset($partnerData->data)) {
            // Create a dictionary of partner data for quick lookup
            $partnerDictionary = collect($partnerData->data)->keyBy('id_partner');
            // dd($partnerDictionary);
            if (isset($staffData->data)) {
                $data = collect($staffData->data)->map(function ($staff) use ($partnerDictionary) {
                    // Check if the id_partner exists in the dictionary
                    // dd($staff);
                    if ($partnerDictionary->has($staff->id_partner)) {
                        // Get the partner's name and add it to the staff data
                        $staff->company_name = $partnerDictionary[$staff->id_partner]->company_name;
                    } else {
                        // Handle the case where the id_partner doesn't match any partner
                        $staff->company_name = 'Unknown Partner';
                    }
                    return $staff;
                });
            }
        }
        // dd($data);
        return view('content.staff.staff-page', ['data' => $data]);
    }

    public function details($id)
    {
        $idStaff = Crypt::decrypt($id);
        $client = new Client;
        $authorization = Session::get('token');
        
        // Request Staff Data
        $urlStaff = env('APP_URL') . "partner-staff/details";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'id_staff' => $idStaff
        ];
        $request = $client->post(
            $urlStaff,
            [
                'headers' => $headers,
                'form_params' => $body
            ]
        );
        $response = (string)$request->getBody();
        $staffData = json_decode($response);

        // Request Partner Data
        $urlPartner = env('APP_URL') . "partner/show-all";
        $headerspartner = [
            'Authorization' => $authorization
        ];
        $requestPartner = $client->get($urlPartner,  ['headers' => $headerspartner]);
        $responsePartner = (string)$requestPartner->getBody();
        $partnerData = json_decode($responsePartner);

        $staffDetails = null;
        if (isset($partnerData->data)) {
            $partnerDictionary = collect($partnerData->data)->keyBy('id_partner');
            if (is_object($staffData)) {
                $staffDetails = $staffData->data;
    
                if (property_exists($staffDetails, 'id_partner') && $partnerDictionary->has($staffDetails->id_partner)) {
                    $staffDetails->company_name = $partnerDictionary[$staffDetails->id_partner]->company_name;
                } else {
                    $staffDetails->company_name = 'Unknown Partner';
                }
            } else {
                $staffDetails = (object) [
                    'company_name' => 'Unknown Company',
                ];
            }
        }

        // dd($staffDetails);
        return view('content.staff.staff-details-page', ['staff' => $staffDetails]);
    }

    public function updateStatus(Request $request)
    {
        $staffId = $request->input('id_staff');

        $client = new Client;
        $authorization = Session::get('token');
        $url = env('APP_URL') . "partner-staff/update-status";
        $headers = [
            'Authorization' => $authorization
        ];
        $body = [
            'id_staff' => $staffId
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
        return response()->json($data);
    }
}
