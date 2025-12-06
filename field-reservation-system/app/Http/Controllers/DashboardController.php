<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $bookingToday = \App\Models\Booking::where('date', $today)->count();
        $totalFields = \App\Models\Field::count();
        $totalUsers = \App\Models\User::count();
        $revenueToday = \App\Models\Booking::where('date', $today)->get()->sum(function($booking) {
            $start = strtotime($booking->start_time);
            $end = strtotime($booking->end_time);
            $hours = ($end - $start) / 3600;
            return $booking->field->price_per_hour * $hours;
        });
        $bookings = \App\Models\Booking::with(['user','field'])->where('date', $today)->orderBy('start_time')->get();
        $popularFields = \App\Models\Field::withCount('bookings')->orderByDesc('bookings_count')->take(5)->get();
        $isAdmin = auth()->user() && auth()->user()->is_admin;
        return view('dashboard', [
            'bookingToday' => $bookingToday,
            'totalFields' => $totalFields,
            'totalUsers' => $totalUsers,
            'revenueToday' => $revenueToday,
            'bookings' => $bookings,
            'popularFields' => $popularFields,
            'isAdmin' => $isAdmin,
        ]);
    }
}
