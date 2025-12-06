@extends('layouts.app')
@section('content')
<h2>{{ isset($field) ? 'Edit' : 'Tambah' }} Lapangan</h2>
<form action="{{ isset($field) ? route('admin.fields.update', $field->id) : route('admin.fields.store') }}" method="POST" class="card p-3" enctype="multipart/form-data">
    @csrf
    @if(isset($field)) @method('PUT') @endif
    <div class="mb-2">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $field->name ?? '') }}">
    </div>
    <div class="mb-2">
        <label>Jenis</label>
        <input type="text" name="type" class="form-control" required value="{{ old('type', $field->type ?? '') }}">
    </div>
    <div class="mb-2">
        <label>Harga per Jam</label>
        <input type="number" name="price_per_hour" class="form-control" required value="{{ old('price_per_hour', $field->price_per_hour ?? '') }}">
    </div>
    <div class="mb-2">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ old('description', $field->description ?? '') }}</textarea>
    </div>
    <div class="mb-2">
        <label>Foto Lapangan</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
        @if(isset($field) && $field->photo)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $field->photo) }}" alt="Foto Lapangan" style="max-width:150px;max-height:100px;">
            </div>
        @endif
        @if($errors->has('photo'))
            <div class="text-danger small">{{ $errors->first('photo') }}</div>
        @endif
    </div>
    <button class="btn btn-primary">{{ isset($field) ? 'Update' : 'Tambah' }}</button>
</form>
@endsection
