@extends('layouts.app')
@section('content')
<div class="mb-4 animate-fade-in-down">
    <h2 class="mb-4">
        <i class="bi bi-list-check text-primary"></i> Daftar Lapangan Tersedia
    </h2>
    
    <!-- Search & Filter Card -->
    <div class="card shadow-sm hover-lift" style="border: none;">
        <div class="card-body">
            <form method="GET" class="mb-0">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="bi bi-search text-primary"></i>
                            </span>
                            <input type="text" name="q" class="form-control border-start-0" placeholder="Cari nama, jenis, atau harga..." value="{{ request('q') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Urutkan --</option>
                            <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>
                                <i class="bi bi-arrow-up"></i> Harga Terendah
                            </option>
                            <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>
                                <i class="bi bi-arrow-down"></i> Harga Tertinggi
                            </option>
                            <option value="name_asc" {{ request('sort')=='name_asc'?'selected':'' }}>Nama (A-Z)</option>
                            <option value="name_desc" {{ request('sort')=='name_desc'?'selected':'' }}>Nama (Z-A)</option>
                            <option value="newest" {{ request('sort')=='newest'?'selected':'' }}>
                                <i class="bi bi-clock"></i> Terbaru
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Fields Grid -->
<div class="row">
    @forelse($fields as $field)
    <div class="col-md-4 mb-4 stagger-item">
        <div class="card shadow-sm h-100 hover-lift" style="border: none; overflow: hidden;">
            <!-- Image Container with Overlay -->
            <div class="position-relative" style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
                @if($field->photo)
                    <img src="{{ asset('storage/' . $field->photo) }}" alt="Foto {{ $field->name }}" class="card-img-top w-100 h-100" style="object-fit: cover; transition: transform 0.3s ease;">
                @else
                    <div class="d-flex align-items-center justify-content-center h-100 text-secondary">
                        <i class="bi bi-image" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                @endif
                <!-- Badge -->
                <div class="position-absolute top-0 end-0 p-2">
                    <span class="badge bg-primary">
                        <i class="bi bi-lightning-fill"></i> Baru
                    </span>
                </div>
            </div>

            <!-- Card Body -->
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold text-primary mb-2">{{ $field->name }}</h5>
                
                <div class="mb-3">
                    <p class="card-text text-muted small mb-2">
                        <i class="bi bi-tag"></i> {{ $field->type }}
                    </p>
                    <p class="card-text text-success fw-bold fs-5">
                        <i class="bi bi-cash"></i> Rp {{ number_format($field->price_per_hour,0,',','.') }}/jam
                    </p>
                </div>

                <p class="card-text text-muted small flex-grow-1 mb-3">
                    {{ Str::limit($field->description, 80, '...') }}
                </p>

                <!-- Action Button -->
                <a href="{{ route('fields.show', $field->id) }}" class="btn btn-primary mt-auto">
                    <i class="bi bi-eye"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Lapangan Tidak Ditemukan!</strong> Silakan ubah filter pencarian Anda.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endforelse
</div>
@endsection
