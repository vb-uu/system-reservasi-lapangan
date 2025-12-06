@extends('layouts.app')
@section('content')
<div class="mb-4 animate-fade-in-down">
    <h2 class="mb-4">
        <i class="bi bi-bookmark text-primary"></i> Booking Saya
    </h2>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-6 stagger-item">
            <div class="card text-bg-primary hover-lift" style="border: none;">
                <div class="card-body">
                    <h6 class="card-title">Total Booking</h6>
                    <p class="card-text display-6 fw-bold">{{ count($bookings) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 stagger-item">
            <div class="card text-bg-success hover-lift" style="border: none;">
                <div class="card-body">
                    <h6 class="card-title">Booking Aktif</h6>
                    <p class="card-text display-6 fw-bold">
                        {{ count($bookings->filter(fn($b) => $b->date >= date('Y-m-d'))) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings Table -->
    @if(count($bookings) > 0)
    <div class="card shadow-sm" style="border: none; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, rgba(8, 145, 178, 0.08), rgba(79, 70, 229, 0.08));">
                    <tr>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-building"></i> Lapangan
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-calendar"></i> Tanggal
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-clock"></i> Jam
                        </th>
                        <th class="text-primary fw-bold text-center">
                            <i class="bi bi-info-circle"></i> Status
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                    <tr class="align-middle stagger-item" style="transition: background 0.3s ease;">
                        <td class="fw-bold text-primary">{{ $b->field->name }}</td>
                        <td>
                            <i class="bi bi-calendar-event text-success"></i>
                            {{ \Carbon\Carbon::parse($b->date)->format('d M Y') }}
                        </td>
                        <td>
                            <i class="bi bi-clock text-info"></i>
                            {{ $b->start_time }} - {{ $b->end_time }}
                        </td>
                        <td class="text-center">
                            @if($b->date >= date('Y-m-d'))
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-archive"></i> Berlalu
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="bi bi-info-circle-fill"></i>
        <strong>Belum Ada Booking!</strong> Mulai booking lapangan sekarang untuk memulai.
        <a href="/fields" class="alert-link">Lihat Daftar Lapangan</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
</div>
@endsection
