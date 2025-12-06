@extends('layouts.app')
@section('content')
<div class="mb-4 animate-fade-in-down">
    <h2 class="mb-4">
        <i class="bi bi-calendar-check text-primary"></i> Semua Booking
    </h2>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 stagger-item">
            <div class="card text-bg-primary hover-lift" style="border: none;">
                <div class="card-body">
                    <h6 class="card-title">Total Booking</h6>
                    <p class="card-text display-6 fw-bold">{{ count($bookings) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 stagger-item">
            <div class="card text-bg-success hover-lift" style="border: none;">
                <div class="card-body">
                    <h6 class="card-title">Booking Hari Ini</h6>
                    <p class="card-text display-6 fw-bold">
                        {{ count($bookings->filter(fn($b) => $b->date == date('Y-m-d'))) }}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 stagger-item">
            <div class="card text-bg-info hover-lift" style="border: none;">
                <div class="card-body">
                    <h6 class="card-title">User Aktif</h6>
                    <p class="card-text display-6 fw-bold">
                        {{ count($bookings->pluck('user_id')->unique()) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm" style="border: none; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, rgba(8, 145, 178, 0.08), rgba(79, 70, 229, 0.08));">
                    <tr>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-building"></i> Lapangan
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-person"></i> User
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-calendar"></i> Tanggal
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-clock"></i> Jam
                        </th>
                        <th class="text-primary fw-bold text-center">
                            <i class="bi bi-gear"></i> Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr class="align-middle stagger-item" style="transition: background 0.3s ease;">
                        <td class="fw-bold text-primary">{{ $b->field->name }}</td>
                        <td>
                            <span class="badge bg-info">{{ $b->user->name }}</span>
                        </td>
                        <td>
                            <i class="bi bi-calendar-event text-success"></i>
                            {{ \Carbon\Carbon::parse($b->date)->format('d M Y') }}
                        </td>
                        <td>
                            <i class="bi bi-clock text-primary"></i>
                            {{ $b->start_time }} - {{ $b->end_time }}
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.bookings.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus booking ini?');">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm hover-lift" title="Hapus Booking">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox text-secondary" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Belum ada booking apapun.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
