<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooking = DB::table('bookings')->count();

        $totalPayment = DB::table('payments')->count();

        $totalCustomer = DB::table('users')
            ->where('role', 'customer')
            ->count();

        $totalOmzet = DB::table('bookings')
            ->sum('total_price');
        
        $upcomingBookings = DB::table('bookings')
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->limit(10)
            ->get();  

        return view(
            'admin.dashboard',
            compact(
                'totalBooking',
                'totalPayment',
                'totalCustomer',
                'totalOmzet',
                'upcomingBookings'
            )
        );
    }
}