<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Showtime;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'moviesCount' => Movie::count(),
            'cinemasCount' => Cinema::count(),
            'showtimesCount' => Showtime::count(),
            'bookingsCount' => Booking::count(),
        ]);
    }
}
