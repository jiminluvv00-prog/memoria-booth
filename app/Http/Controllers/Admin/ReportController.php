<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // 🟢 FUNGSI 1: Untuk menampilkan halaman laporan di browser
    public function index(Request $request)
    {
        // 1. Buat dasar pencarian menggunakan leftJoin agar data tetap aman
        $query = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id');

        // Filter Rentang Tanggal jika diisi oleh admin
        if ($request->from && $request->to) {
            $query->whereBetween('bookings.event_date', [$request->from, $request->to]);
        }

        // 2. Hitung Ringkasan Menggunakan CLONE (Agar query utama tidak rusak)
        $totalPendapatan = (clone $query)->where('payments.status', 'verified')->sum('payments.total');
        $totalSukses     = (clone $query)->where('payments.status', 'verified')->count();
        $totalPending    = DB::table('payments')->where('status', 'pending')->count();

        // 3. Ambil data utama dengan select yang jelas
        $reports = $query->select(
            'payments.*',
            'bookings.customer_name',
            'bookings.event_date',
            'bookings.notes'
        )->get();

        // 4. Kirim semua variabel ke file tampilan web admin
        return view('admin.reports.index', compact(
            'reports', 
            'totalPendapatan', 
            'totalSukses', 
            'totalPending'
        ));
    }

    // 🟢 FUNGSI 2: Khusus untuk membuat dan mengunduh file PDF
    public function exportPdf(Request $request)
    {
        $query = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id');

        if ($request->from && $request->to) {
            $query->whereBetween('bookings.event_date', [$request->from, $request->to]);
        }

        $reports = $query->select(
            'payments.*',
            'bookings.customer_name',
            'bookings.event_date',
            'bookings.notes'
        )->get();

        $totalPendapatan = (clone $query)->where('payments.status', 'verified')->sum('payments.total');

        // Menggunakan container wrapper agar bebas dari eror "Class not found"
        $pdf = app('dompdf.wrapper')->loadView('admin.reports.pdf', compact('reports', 'totalPendapatan', 'request'));

        return $pdf->download('Laporan_Transaksi_PhotoBooth_' . date('Y-m-d') . '.pdf');
    }
}