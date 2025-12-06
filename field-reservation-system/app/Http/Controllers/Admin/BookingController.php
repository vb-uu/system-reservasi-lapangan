<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Export all bookings to PDF (admin)
     */
    public function exportPdf()
    {
        $bookings = \App\Models\Booking::with('field', 'user')->orderByDesc('date')->get();
        $pdf = \Barryvdh\DomPDF\Facades\Pdf::loadView('bookings.export_pdf', [
            'bookings' => $bookings
        ]);
        return $pdf->download('semua-booking.pdf');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Booking::with('field', 'user');
        if ($request->filled('from')) {
            $query->where('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('date', '<=', $request->to);
        }
        $bookings = $query->orderByDesc('date')->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\Booking::destroy($id);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted!');
    }
}
