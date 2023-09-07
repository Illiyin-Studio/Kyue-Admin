<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index() 
    {
        // 0 : Active | 1 : Inactive
        $staticStaff = [
            (object) [
                "id_staff" => 1,
                "name" => "Solikin Al Nasr",
                "email" => "solikin@mail.co",
                'companyName' => 'Star Web Systems',
                "position" => "Owner",
                'status' => 1
            ],
            (object)[
                "id_staff" => 2,
                "name" => "Fahmi",
                "email" => "solikin@mail.co",
                'companyName' => 'Star Web Systems',
                "position" => "Employee",
                'status' => 1
            ],
            (object)[
                "id_staff" => 3,
                "name" => "Evan",
                "email" => "solikin@mail.co",
                'companyName' => 'Star Web Systems',
                "position" => "Employee",
                'status' => 1
            ],
            (object)[
                "id_staff" => 4,
                "name" => "Firman",
                "email" => "solikin@mail.co",
                'companyName' => 'Data Analyst Corp',
                "position" => "Employee",
                'status' => 0
            ],
            (object)[
                "id_staff" => 5,
                "name" => "Windah",
                "email" => "solikin@mail.co",
                'companyName' => 'Data Analyst Corp',
                "position" => "Employee",
                'status' => 0
            ],
            (object)[
                "id_staff" => 6,
                "name" => "Bayu",
                "email" => "solikin@mail.co",
                'companyName' => 'Star Web Systems',
                "position" => "Employee",
                'status' => 0
            ],
            (object)[
                "id_staff" => 7,
                "name" => "Windah",
                "email" => "solikin@mail.co",
                'companyName' => 'Star Web Systems',
                "position" => "Employee",
                'status' => 1
            ],
            (object)[
                "id_staff" => 8,
                "name" => "Windah",
                "email" => "solikin@mail.co",
                'companyName' => 'Data Analyst Corp',
                "position" => "Employee",
                'status' => 0
            ],
            (object)[
                "id_staff" => 9,
                "name" => "Windah",
                "email" => "solikin@mail.co",
                'companyName' => 'Star Web Systems',
                "position" => "Employee",
                'status' => 1
            ],
        ];




        return view('content.staff.staff-page', compact('staticStaff'));
    }

    public function details() {
        // 0 : Active | 1 : Inactive 

        $staticStaff = [
            (object) [
                'id' => '1',
                'companyName' => 'Star Web Systems',
                'name' => 'Solikin Al-Nasr',
                'description' => 'Star Web Systems Employee',
                'position' => 'Owner',
                'rating' => 4.5,
                "email" => "solikin@mail.co",
                'specialization' => 'Hair, Nails, Waxing',
                'status' => 1
            ], // Example Static Company
        ];
       return view('content.staff.staff-details-page', compact('staticStaff'));
    }   
}
