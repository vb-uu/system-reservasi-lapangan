@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="d-flex align-items-center mb-4 gap-3">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:2rem;">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
                <div>
                    <h2 class="mb-0">Profil Saya</h2>
                    <div class="text-muted small">{{ auth()->user()->email }}</div>
                </div>
            </div>
            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <!-- Informasi User - View Mode -->
            <div class="card shadow-sm mb-4" id="viewMode">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Nama</label>
                            <p class="h6 mb-0">{{ auth()->user()->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <p class="h6 mb-0">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted">Bergabung Sejak</label>
                            <p class="h6 mb-0">{{ auth()->user()->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Status</label>
                            <p class="h6 mb-0">
                                @if(auth()->user()->is_admin)
                                    <span class="badge bg-danger">Admin</span>
                                @else
                                    <span class="badge bg-success">User</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Informasi User - Edit Mode -->
            <div class="card shadow-sm mb-4" id="editMode" style="display: none;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted">Bergabung Sejak</label>
                                <p class="h6 mb-0">{{ auth()->user()->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted">Status</label>
                                <p class="h6 mb-0">
                                    @if(auth()->user()->is_admin)
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-success">User</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="toggleEditMode()">
                                <i class="fas fa-times"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Statistik User (hanya untuk user biasa) -->
            @if(!auth()->user()->is_admin)
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Statistik Booking</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="text-muted">Total Booking</label>
                                <p class="h4 text-primary">{{ auth()->user()->bookings()->count() }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted">Total Pengeluaran</label>
                                <p class="h4 text-success">
                                    @php
                                        $total = 0;
                                        foreach(auth()->user()->bookings as $booking) {
                                            $startTime = strtotime($booking->start_time);
                                            $endTime = strtotime($booking->end_time);
                                            $hours = ($endTime - $startTime) / 3600;
                                            $total += $booking->field->price_per_hour * $hours;
                                        }
                                    @endphp
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <!-- Tombol Aksi -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Pengaturan Akun</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary" onclick="toggleEditMode()">
                            <i class="bi bi-pencil"></i> Edit Profil
                        </button>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
       
<script>
function toggleEditMode() {
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    if (editMode.style.display === 'none') {
        viewMode.style.display = 'none';
        editMode.style.display = 'block';
    } else {
        viewMode.style.display = 'block';
        editMode.style.display = 'none';
    }
}
</script>
@endsection
