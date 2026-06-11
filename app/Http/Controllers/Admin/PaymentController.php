<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
   public function index()
{
    // Menggabungkan tabel payments dengan tabel bookings berdasarkan booking_id
    $payments = \Illuminate\Support\Facades\DB::table('payments')
        ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
        ->select('payments.*', 'bookings.customer_name', 'bookings.notes') // Ambil customer_name dan notes (catatan)
        ->get();

    return view('admin.payments.index', compact('payments'));
}

    public function verify($id)
{
    // 1. Cari data pembayaran berdasarkan ID pembayaran yang diklik
    $payment = \DB::table('payments')->where('id', $id)->first();

    if ($payment) {
        // 2. Update status pembayaran menjadi 'verified' (Lunas)
        \DB::table('payments')
            ->where('id', $id)
            ->update(['status' => 'verified']);

        // 3. 🚀 OTOMATISASI: Update status booking yang terhubung menjadi 'confirmed'
        \DB::table('bookings')
            ->where('id', $payment->booking_id) // Mencocokkan ID booking-nya
            ->update(['status' => 'confirmed']);

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi dan status booking otomatis AKTIF!');
    }

    return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
}
}