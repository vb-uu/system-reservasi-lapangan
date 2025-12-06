@extends('layouts.app')
@section('content')
<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm animate-fade-in-up hover-lift" style="border: none; background: linear-gradient(135deg, rgba(8, 145, 178, 0.05), rgba(79, 70, 229, 0.05));">
                <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div>
                        @if($isAdmin)
                            <h2 class="mb-1">
                                <i class="bi bi-shield-check text-primary"></i> Selamat Datang Admin!
                            </h2>
                            <p class="mb-0 text-muted">Kelola sistem reservasi, data lapangan, dan laporan dengan mudah.</p>
                        @else
                            <h2 class="mb-1">
                                <i class="bi bi-calendar-event text-primary"></i> Selamat Datang di Sistem Reservasi Lapangan
                            </h2>
                            <p class="mb-0 text-muted">Booking lapangan dengan mudah, cepat, dan aman.</p>
                        @endif
                    </div>
                    <div class="mt-3 mt-md-0">
                        @if($isAdmin)
                            <a href="{{ route('admin.fields.create') }}" class="btn btn-success me-2 hover-lift animate-fade-in-down">
                                <i class="bi bi-plus-circle"></i> Tambah Lapangan
                            </a>
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-info hover-lift animate-fade-in-down">
                                <i class="bi bi-graph-up"></i> Laporan
                            </a>
                        @else
                            <a href="/fields" class="btn btn-primary hover-lift animate-fade-in-down">
                                <i class="bi bi-calendar-check"></i> Booking Lapangan
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        @if($isAdmin)
            <div class="col-md-3 stagger-item">
                <div class="card text-bg-primary mb-3 hover-lift" style="border: none;">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-calendar-check"></i> Booking Hari Ini
                        </h6>
                        <p class="card-text display-6 fw-bold">{{ $bookingToday ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 stagger-item">
                <div class="card text-bg-success mb-3 hover-lift" style="border: none;">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-building"></i> Lapangan Tersedia
                        </h6>
                        <p class="card-text display-6 fw-bold">{{ $totalFields ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 stagger-item">
                <div class="card text-bg-info mb-3 hover-lift" style="border: none;">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-people"></i> Total User
                        </h6>
                        <p class="card-text display-6">{{ $totalUsers ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Pendapatan Hari Ini</h6>
                        <p class="card-text display-6">Rp {{ number_format($revenueToday ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-6">
                <div class="card text-bg-primary mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Booking Anda Hari Ini</h6>
                        <p class="card-text display-6">
                            {{ $bookings->where('user_id', auth()->id())->count() ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-bg-success mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Lapangan Tersedia</h6>
                        <p class="card-text display-6">{{ $totalFields ?? 0 }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="row mb-4">
        @if($isAdmin)
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        Jadwal Booking Hari Ini
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama User</th>
                                        <th>Lapangan</th>
                                        <th>Jam</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings as $i => $booking)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->field->name }}</td>
                                        <td>{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                        <td>
                                            @php
                                                $start = strtotime($booking->start_time);
                                                $end = strtotime($booking->end_time);
                                                $hours = ($end - $start) / 3600;
                                                $total = $booking->field->price_per_hour * $hours;
                                            @endphp
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada booking hari ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        Lapangan Populer
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @forelse($popularFields as $field)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $field->name }}
                                <span class="badge bg-primary rounded-pill">{{ $field->booking_count }}</span>
                            </li>
                            @empty
                            <li class="list-group-item text-center">Belum ada data.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @else
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        Booking Anda Hari Ini
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Lapangan</th>
                                        <th>Jam</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $userBookings = $bookings->where('user_id', auth()->id()); @endphp
                                    @forelse($userBookings as $i => $booking)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ $booking->field->name }}</td>
                                        <td>{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                        <td>
                                            @php
                                                $start = strtotime($booking->start_time);
                                                $end = strtotime($booking->end_time);
                                                $hours = ($end - $start) / 3600;
                                                $total = $booking->field->price_per_hour * $hours;
                                            @endphp
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Anda belum booking hari ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        Lapangan Populer
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @forelse($popularFields as $field)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $field->name }}
                                <span class="badge bg-primary rounded-pill">{{ $field->booking_count }}</span>
                            </li>
                            @empty
                            <li class="list-group-item text-center">Belum ada data.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
