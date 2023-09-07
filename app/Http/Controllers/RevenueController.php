<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RevenueController extends Controller
{
    
    public function index()
    {
        $staticRevenuegData = [
            (object) [
                'transactionID' => 12,
                'bookingDate' => $this->formatRelativeDate(Carbon::tomorrow()),
                'salonName' => 'Nihala Beauty Salon',                
                'servicesSelected' => ['Blow Dry'],                
                'totalPrice' => 60,                
            ], 
            (object) [
                'transactionID' => 14,
                'bookingDate' => $this->formatRelativeDate(Carbon::create(2023, 8, 31)),
                'salonName' => 'Nihala Beauty Salon',                
                'servicesSelected' => ['Blow Dry', 'Fresh Cut'],                 
                'totalPrice' => 88,                
            ], 
        ];
        return view('content.revenue.revenue-page', compact('staticRevenuegData'));    
        // return view('content.revenue.revenue-page');    
    }

    public function details(){
        $staticRevenuegData = [
            (object) [
                'transactionID' => 12,
                'bookingDate' => $this->formatRelativeDate(Carbon::tomorrow()),
                'salonName' => 'Nihala Beauty Salon',                
                'servicesSelected' => ['Blow Dry'],                
                'totalPrice' => 60,                
            ], 
            (object) [
                'transactionID' => 14,
                'bookingDate' => $this->formatRelativeDate(Carbon::create(2023, 8, 31)),
                'salonName' => 'Nihala Beauty Salon',                
                'servicesSelected' => ['Blow Dry', 'Fresh Cut'],                 
                'totalPrice' => 88,                
            ], 
        ];
        // return view('content.revenue.revenue-page', compact('staticBookingData'));    
        return view('content.revenue.revenue-details-page');    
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
