<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() 
    {
        // 0 : Active | 1 : Inactive
        $staticUser = [
            (object) [
                'id' => '1',
                'fullname' => 'Laksamana',
                'username' => 'Laksa',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 1
            ],
            (object)[
                'id' => '2',
                'fullname' => 'Evan Taruna Raditya',
                'username' => 'Taruna',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18	',
                'status' => 1
            ],
            (object)[
                'id' => '3',
                'fullname' => 'Rifky Ananta',
                'username' => 'Bayu',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 1
            ],
            (object)[
                'id' => '4',
                'fullname' => 'Raynend Wijaya',
                'username' => 'Ahmad',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 0
            ],
            (object)[
                'id' => '5',
                'fullname' => 'Wijaya Raynend',
                'username' => 'Solikin',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 0
            ],
            (object)[
                'id' => '6',
                'fullname' => 'Jansen Al nasr',
                'username' => 'Al Nasr',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 1
            ],
            (object)[
                'id' => '7',
                'fullname' => 'Ahmad Raharjo',
                'username' => 'Jojo',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 0
            ],
            (object)[
                'id' => '8',
                'fullname' => 'Rawr',
                'username' => 'Rawr',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 1
            ],
            (object)[
                'id' => '9',
                'fullname' => 'Fiesta Chickhen Nugget',
                'username' => 'Rawr',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 0
            ],
            (object)[
                'id' => '10',
                'fullname' => 'Ferdi Sambo',
                'username' => 'Impostor',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 0
            ],
            (object)[
                'id' => '11',
                'fullname' => 'Sambo Ferdi',
                'username' => 'Sambo',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 1
            ], // Example Statis User
        ];

        return view('content.user.user-page', compact('staticUser'));
    }

    public function details() {
        // 0 : Active | 1 : Inactive 

        $staticUser = [
            (object) [
                'id' => '1',
                'fullname' => 'Laksamana',
                'username' => 'Laksa',
                'email' => 'laksamana.arya1412@gmail.com',
                'phone' => '+628121233412',
                'birth' => '2008-08-18',
                'status' => 1
            ], // Example Static Status User
        ];
       return view('content.user.user-details-page', compact('staticUser'));
    }   
}
