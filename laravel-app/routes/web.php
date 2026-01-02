<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketBookingController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('ticketbooking', TicketBookingController::class);
