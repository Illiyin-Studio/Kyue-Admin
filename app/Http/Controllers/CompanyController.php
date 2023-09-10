<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
   public function index() 
    {
        // 0 : Active | 1 : Inactive
        $staticCompany = [
            (object) [
                'id' => '1',
                'companyName' => 'Nihala Beuaty Salon',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '11211',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 1
            ],
            (object)[
                'id' => '2',
                'companyName' => 'Robo Data Analytics',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '11772',
                'city' => 'Chicago',
                'country' => 'USA	',
                'status' => 1
            ],
            (object)[
                'id' => '3',
                'companyName' => 'Sideline Web Informatics',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '11772',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 1
            ],
            (object)[
                'id' => '4',
                'companyName' => 'Nebula Informatics Corp',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '66156',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 0
            ],
            (object)[
                'id' => '5',
                'companyName' => 'Macro Analytica',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '11772',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 0
            ],
            (object)[
                'id' => '6',
                'companyName' => 'Sideline Web Informatics',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '66156',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 1
            ],
            (object)[
                'id' => '7',
                'companyName' => 'Nebula Informatics Corp',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '11772',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 0
            ],
            (object)[
                'id' => '8',
                'companyName' => 'Star Web Systems',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '16155',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 1
            ],
            (object)[
                'id' => '9',
                'companyName' => 'Fiesta Chickhen Nugget',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '11772',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 0
            ],
            (object)[
                'id' => '10',
                'companyName' => 'Nebula Informatics Corp',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '1672',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 0
            ],
            (object)[
                'id' => '11',
                'companyName' => 'Macro Analytica',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'postcode' => '66156',
                'city' => 'Chicago',
                'country' => 'USA',
                'status' => 1
            ], // Example Static Company
        ];

        return view('content.company.company-page', compact('staticCompany'));
    }

    public function details() {
        // 0 : Active | 1 : Inactive 

        $staticCompany = [
            (object) [
                'id' => '1',
                'companyName' => 'Nihala Beuaty Salon',
                'address' => '93 NORTH 9TH STREET, BROOKLYN NY 11211',
                'description' => 'A beauty salon is a business that deals with cosmetic, facial, and hair care for both men and women.',
                'postcode' => '66156',
                'city' => 'Chicago',
                'country' => 'USA',
                'owner' => 'John Doe',
                'ownerPhoneNumber' => '+1155426',
                'mainServices' => 'Haircut, Nails, Facial',
                'heard' => 'Recommended by friend',
                'status' => 0
            ], // Example Static Company
        ];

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

       return view('content.company.company-details-page', compact('staticCompany','staticStaff'));
    }   
}
