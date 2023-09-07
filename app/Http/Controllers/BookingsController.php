<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingsController extends Controller
{
    public function index()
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
            (object) [
                'idBooking' => 14,
                'partnerName' => 'Nihala Beauty Salon',
                'customerName' => 'Rivaldi',
                'staffName' => 'Jane',
                'servicesSelected' => ['Blow Dry', 'Fresh Cut'], 
                'customerComment' => 'Hello! I’d like to have a classic bridal makeup.',
                'totalPrice' => 88,
                'bookingDate' => $this->formatRelativeDate(Carbon::yesterday()),
                'bookingStatus' => 0
            ], 
        ];
        return view('content.booking.booking-page', compact('staticBookingData'));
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
