<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Booking::with(['user', 'field']);
        if ($request->start_date) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->where('date', '<=', $request->end_date);
        }
        $bookings = $query->orderBy('date', 'desc')->get();

        $totalBookings = $bookings->count();
        $totalRevenue = $bookings->sum(function($booking) {
            $start = strtotime($booking->start_time);
            $end = strtotime($booking->end_time);
            $hours = ($end - $start) / 3600;
            return $booking->field->price_per_hour * $hours;
        });

        return view('admin.reports.index', [
            'bookings' => $bookings,
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue,
        ]);
    }
    /**
     * Export laporan booking ke PDF
     */
    public function exportPdf(Request $request)
    {
        $query = \App\Models\Booking::with(['user', 'field']);
        if ($request->start_date) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->where('date', '<=', $request->end_date);
        }
        $bookings = $query->orderBy('date', 'desc')->get();

        $totalBookings = $bookings->count();
        $totalRevenue = $bookings->sum(function($booking) {
            $start = strtotime($booking->start_time);
            $end = strtotime($booking->end_time);
            $hours = ($end - $start) / 3600;
            return $booking->field->price_per_hour * $hours;
        });

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.reports.export_pdf', [
            'bookings' => $bookings,
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);
        return $pdf->stream('laporan-booking.pdf');
    }
}
