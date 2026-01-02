<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MyCustomNotification;

class TicketBookingController extends Controller
{
    public function __invoke()
    {
        // Ticket booking logic here...

        event(new MyCustomNotification("A ticket was booked for You"));

        return response()->json([
            'status' => 'success',
            'message' => 'Ticket booked & event broadcasted'
        ]);
    }
}
