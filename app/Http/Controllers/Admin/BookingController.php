<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = DB::table('bookings')
            ->join(
                'packages',
                'bookings.package_id',
                '=',
                'packages.id'
            )
            ->select(
                'bookings.*',
                'packages.name as package_name'
            )
            ->get();

        return view(
            'admin.bookings.index',
            compact('bookings')
        );
    }
    public function checkSchedule()
    {
        $duplicates = DB::table('bookings')
            ->select(
                'event_date',
                'event_time',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(
                'event_date',
                'event_time'
            )
            ->having('total', '>', 1)
            ->get();

        return view(
        'admin.bookings.schedule-check',
        compact('duplicates')
         );
    }

    public function show($id)
    {
        $booking = DB::table('bookings')
            ->join(
                'packages',
                'bookings.package_id',
                '=',
                'packages.id'
            )
            ->select(
                'bookings.*',
                'packages.name as package_name'
            )
            ->where('bookings.id', $id)
            ->first();

        return view(
            'admin.bookings.show',
            compact('booking')
        );
    }

    public function updateStatus(Request $request, $id)
    {
        DB::table('bookings')
            ->where('id', $id)
            ->update([
                'status' => $request->status
            ]);

        return back();
    }
}