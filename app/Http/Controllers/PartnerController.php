<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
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

        // Request partner staff Data
        
        $requestPartnerStaff = $client->post($urlPartnerStaff,  [
            'headers' => $headers,
            'form_params' => $body
        ]);
        $responsePartnerStaff = $requestPartnerStaff->getBody();
        $partnerStaffRaw = json_decode($responsePartnerStaff);
        if($partnerStaffRaw->success){
            $partnerStaffData = $partnerStaffRaw;
        }else{
            $partnerStaffData = null;
        }
        // dd($partnerStaffData);
        return view('content.partner.partner-details-page', [
            'partnerData' => $partnerData->data,
            'partnerStaffData' => $partnerStaffData,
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
