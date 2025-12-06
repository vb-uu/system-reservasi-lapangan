@extends('layouts.app')
@section('content')
<div class="animate-fade-in-up">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/fields">Daftar Lapangan</a></li>
            <li class="breadcrumb-item active">{{ $field->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Field Details -->
        <div class="col-md-7">
            <div class="card shadow-sm hover-lift" style="border: none;">
                <!-- Image -->
                @if($field->photo)
                    <img src="{{ asset('storage/' . $field->photo) }}" alt="Foto Lapangan" class="card-img-top" style="height: 350px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                        <i class="bi bi-image text-secondary" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                @endif

                <!-- Details -->
                <div class="card-body">
                    <h2 class="card-title text-primary fw-bold mb-3">{{ $field->name }}</h2>
                    
                    <div class="mb-4 p-3" style="background: rgba(8, 145, 178, 0.05); border-radius: 10px;">
                        <p class="mb-2">
                            <i class="bi bi-tag text-primary"></i> 
                            <strong>Jenis Lapangan:</strong> 
                            <span class="badge bg-info">{{ $field->type }}</span>
                        </p>
                        <p class="mb-0">
                            <i class="bi bi-cash text-success"></i> 
                            <strong>Harga:</strong> 
                            <span class="text-success fw-bold fs-5">Rp {{ number_format($field->price_per_hour,0,',','.') }}/jam</span>
                        </p>
                    </div>

                    <h5 class="mb-3">
                        <i class="bi bi-file-text text-primary"></i> Deskripsi
                    </h5>
                    <p class="text-muted mb-4">{{ $field->description }}</p>

                    <!-- Schedule Section -->
                    <h5 class="mb-3 border-top pt-4">
                        <i class="bi bi-calendar-event text-primary"></i> Jadwal Terisi
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead style="background: rgba(8, 145, 178, 0.08);">
                                <tr>
                                    <th class="text-primary fw-bold">Tanggal</th>
                                    <th class="text-primary fw-bold">Jam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($field->bookings as $booking)
                                    <tr class="stagger-item">
                                        <td>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-danger">{{ $booking->start_time }} - {{ $booking->end_time }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-3 text-success">
                                            <i class="bi bi-check-circle"></i> Lapangan tersedia sepanjang waktu
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="col-md-5">
            @auth
                @if(!auth()->user()->is_admin)
                    <div class="card shadow-sm hover-lift" style="border: none; position: sticky; top: 100px;">
                        <div class="card-header" style="background: linear-gradient(135deg, rgba(8, 145, 178, 0.1), rgba(79, 70, 229, 0.1)); border: none;">
                            <h5 class="mb-0 text-primary">
                                <i class="bi bi-calendar-check"></i> Pesan Lapangan
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('booking.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="field_id" value="{{ $field->id }}">

                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-calendar-event"></i> Tanggal
                                    </label>
                                    <input type="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" required value="{{ old('date') }}">
                                    @error('date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-clock"></i> Jam Mulai
                                    </label>
                                    <input type="time" name="start_time" class="form-control" required value="{{ old('start_time') }}">
                                    @error('start_time')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-clock"></i> Jam Selesai
                                    </label>
                                    <input type="time" name="end_time" class="form-control" required value="{{ old('end_time') }}">
                                    @error('end_time')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Total Price -->
                                <div class="mb-3 p-3" style="background: rgba(16, 185, 129, 0.1); border-radius: 8px;">
                                    <p class="mb-0">
                                        <strong>Estimasi Harga:</strong>
                                        <span class="text-success fw-bold fs-5">Rp {{ number_format($field->price_per_hour,0,',','.') }}</span>
                                        <small class="text-muted">(per jam)</small>
                                    </p>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 hover-lift" style="padding: 12px; font-weight: bold;">
                                    <i class="bi bi-check-circle"></i> Pesan Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="bi bi-info-circle-fill"></i>
                        <strong>Informasi!</strong> Anda adalah admin. Gunakan menu "Kelola Lapangan" untuk mengelola lapangan.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @else
                <div class="card shadow-sm" style="border: none;">
                    <div class="card-body text-center">
                        <i class="bi bi-lock text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 mb-2">Login Diperlukan</h5>
                        <p class="text-muted mb-3">Silakan login terlebih dahulu untuk melakukan pemesanan lapangan.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <p class="mt-2 mb-0">
                            <small class="text-muted">Belum punya akun? 
                                <a href="{{ route('register') }}" class="text-primary fw-bold">Daftar di sini</a>
                            </small>
                        </p>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
