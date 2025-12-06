@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Laporan Booking</h2>
    <!-- Filter Periode -->
    <form method="GET" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
            <label for="start_date" class="form-label">Tanggal Mulai</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-4">
            <label for="end_date" class="form-label">Tanggal Selesai</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Reset</a>
            <a href="{{ route('admin.reports.exportPdf', request()->all()) }}" class="btn btn-danger" target="_blank"><i class="fas fa-file-pdf"></i> Export PDF</a>
        </div>
    </form>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Booking</h5>
                    <p class="card-text display-6">{{ $totalBookings ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Pendapatan</h5>
                    <p class="card-text display-6">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Booking -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Booking</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Harga/Jam</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $i => $booking)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->field->name }}</td>
                            <td>{{ $booking->date }}</td>
                            <td>{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                            <td>Rp {{ number_format($booking->field->price_per_hour, 0, ',', '.') }}</td>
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
                            <td colspan="7" class="text-center">Tidak ada data booking.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
