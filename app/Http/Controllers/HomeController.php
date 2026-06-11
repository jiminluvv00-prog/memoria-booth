<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::all();

        return view('home', compact('packages'));
    }

    public function bookingForm($id)
    {
        $package = DB::table('packages')
            ->where('id', $id)
            ->first();

        $bookings = DB::table('bookings')
            ->join(
                'packages',
                'bookings.package_id',
                '=',
                'packages.id'
            )
            ->select(
                'bookings.event_date',
                'bookings.event_time',
                'packages.duration'
            )
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->get();

        return view(
            'booking-form',
            compact(
                'package',
                'bookings'
            )
        );
    }

    public function storeBooking(Request $request)
    {
        $package = DB::table('packages')
            ->where('id', $request->package_id)
            ->first();

        $newStart = strtotime(
            $request->event_time
        );

        $newEnd = strtotime(
            $request->event_time .
            " +{$package->duration} hour"
        );

        $bookings = DB::table('bookings')
            ->join(
                'packages',
                'bookings.package_id',
                '=',
                'packages.id'
            )
            ->where(
                'event_date',
                $request->event_date
            )
            ->select(
                'bookings.*',
                'packages.duration'
            )
            ->get();

        foreach ($bookings as $booking) {

            $oldStart = strtotime(
                $booking->event_time
            );

            $oldEnd = strtotime(
                $booking->event_time .
                " +{$booking->duration} hour"
            );

            if (
                $newStart < $oldEnd &&
                $newEnd > $oldStart
            ) {
                return back()->with(
                    'error',
                    'Jadwal bentrok dengan booking lain.'
                );
            }
        }

        DB::table('bookings')->insert([

            'package_id' => $package->id,

            'customer_name' => $request->customer_name,

            'phone' => $request->phone,

            'event_date' => $request->event_date,

            'event_time' => $request->event_time,

            'location' => $request->location,

            'notes' => $request->notes,

            'total_price' => $package->price,

            'status' => 'pending',

            'created_at' => now(),

            'updated_at' => now(),

        ]);

        $bookingId = DB::getPdo()->lastInsertId();

        return redirect(
            '/payment/upload/' . $bookingId
        );
    }

    public function paymentForm($booking_id)
{
    // Ambil data booking berdasarkan ID. 
    // Jika model Booking kamu terhubung dengan model Package, kamu bisa mengambil harganya.
    $booking = \App\Models\Booking::findOrFail($booking_id);

    // Kirim data $booking ke halaman upload customer
    return view('payment-upload', compact('booking')); 
    // Note: sesuaikan 'customer.payment_form' dengan nama file view upload-mu
}

 public function storePayment(Request $request)
{
    // 1. Proses pemindahan file gambar bukti transfer dari input name="proof"
    $namaFileGambar = null;
    if ($request->hasFile('proof')) {
        $file = $request->file('proof');
        $namaFileGambar = time() . '_' . $file->getClientOriginalName();
        
        // File gambar fisik disimpan ke folder public/uploads/payments laptopmu
        $file->move(public_path('uploads/payments'), $namaFileGambar);
    }

    // 2. Masukkan data bersih langsung ke tabel database payments
    \DB::table('payments')->insert([
        'booking_id'   => $request->booking_id,
        'bank_name'    => $request->bank_name,
        'account_name' => $request->account_name,
        'total'        => $request->total ?? 0, // Mengambil nominal lemparan form
        'proof'  => $namaFileGambar,       // Menyimpan nama file gambar ke kolom proof_image
        'status'       => 'pending',              // Set status awal verifikasi
        'created_at'   => now(),
    ]);

    // 3. Kembalikan ke halaman awal dengan pesan sukses beres
    return redirect('/')->with('success', 'Bukti pembayaran berhasil dikirim! Admin akan segera melakukan verifikasi.');
}
}