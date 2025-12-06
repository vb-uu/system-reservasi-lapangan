@extends('layouts.app')
@section('content')
<div class="mb-4 animate-fade-in-down">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="bi bi-building text-primary"></i> Kelola Lapangan
        </h2>
        <a href="{{ route('admin.fields.create') }}" class="btn btn-success hover-lift">
            <i class="bi bi-plus-circle"></i> Tambah Lapangan
        </a>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm" style="border: none; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: linear-gradient(135deg, rgba(8, 145, 178, 0.08), rgba(79, 70, 229, 0.08));">
                    <tr>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-box"></i> Nama
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-tag"></i> Jenis
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-cash"></i> Harga/Jam
                        </th>
                        <th class="text-primary fw-bold">
                            <i class="bi bi-file-text"></i> Deskripsi
                        </th>
                        <th class="text-primary fw-bold text-center">
                            <i class="bi bi-gear"></i> Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fields as $field)
                    <tr class="align-middle stagger-item" style="transition: background 0.3s ease;">
                        <td class="fw-bold text-primary">{{ $field->name }}</td>
                        <td>
                            <span class="badge bg-info">{{ $field->type }}</span>
                        </td>
                        <td>
                            <span class="text-success fw-bold">
                                Rp {{ number_format($field->price_per_hour,0,',','.') }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($field->description, 40, '...') }}</small>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.fields.edit', $field->id) }}" class="btn btn-warning btn-sm hover-lift" title="Edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.fields.destroy', $field->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm hover-lift" title="Hapus">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox text-secondary" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Belum ada lapangan. Silakan tambah lapangan baru.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
