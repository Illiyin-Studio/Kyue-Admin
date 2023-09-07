<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MessagesController extends Controller
{
    public function index()
    {
        $staticMessageData = [
            (object) [
                'idBooking' => 12,
                'partnerName' => 'Nihala Beauty Salon',
                'customerName' => 'Laksamana',
                'staffName' => 'Jane',
                'servicesSelected' => ['Blow Dry'],
                'customerComment' => 'Hello! I’d like to have a classic bridal makeup.',
                'totalPrice' => 60,
                'bookingDate' => Carbon::tomorrow(),
                'bookingStatus' => 1
            ], 
            (object) [
                'idBooking' => 14,
                'partnerName' => 'Nihala Beauty Salon',
                'customerName' => 'Rivaldi',
                'staffName' => 'Jane',
                'servicesSelected' => ['Blow Dry', 'Fresh Cut'], 
                'customerComment' => 'Hello! I’d like to have a classic bridal makeup.',
                'totalPrice' => 88,
                'bookingDate' => Carbon::yesterday(),
                'bookingStatus' => 0
            ], 
        ];
        $messages = [
            [
                'Customer' => 'Jane',
                'Chat' => [
                    [
                        'Sender' => 'Jane',
                        'content' => [
                            'Hello',
                            'How are you?',
                        ],
                    ],
                    [
                        'Sender' => 'Staff',
                        'content' => [
                            'Hi Jane, I`m doing well. How can I assist you?',
                        ],
                    ],
                    // Additional chat messages for Jane...
                ]
            ],
            // Additional customers and their chat messages...
        ];
        return view('content.messages.messages-page');
        // return view('content.booking.booking-page', compact('staticBookingData'));
    }
}
