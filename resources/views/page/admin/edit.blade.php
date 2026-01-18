@extends('layout.master')

@section('konten')
<div class="container mt-4">
    <h2>Edit Event: {{ $event->event_name }}</h2>
    
    <div class="card mt-3">
        <div class="card-body">
            {{-- Form mengarah ke route admin.update dengan ID event --}}
            <form action="{{ route('admin.update', $event->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Wajib ada untuk proses update --}}

                <div class="mb-3">
                    <label>Nama Event</label>
                    <input type="text" name="event_name" class="form-control" 
                           value="{{ old('event_name', $event->event_name) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kategori</label>
                        {{-- Tampilkan nama kategori yang sudah tersimpan --}}
                        <input type="text" 
                            name="category_name" 
                            class="form-control" 
                            value="{{ old('category_name', $event->category->name ?? '') }}" 
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tanggal</label>
                        {{-- Format tanggal harus disesuaikan agar terbaca oleh input datetime-local --}}
                        <input type="datetime-local" name="date" class="form-control"
                               value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Lokasi</label>
                    <input type="text" name="location" class="form-control" 
                           value="{{ old('location', $event->location) }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ old('description', $event->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Total Kuota</label>
                        <input type="number" name="total_quota" class="form-control" 
                               value="{{ old('total_quota', $event->total_quota) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            {{-- Cek status saat ini untuk menambahkan atribut 'selected' --}}
                            <option value="open" {{ $event->status == 'open' ? 'selected' : '' }}>Open</option>
                            <option value="closed" {{ $event->status == 'closed' ? 'selected' : '' }}>Closed</option>
                            <option value="on_progress" {{ $event->status == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="finished" {{ $event->status == 'finished' ? 'selected' : '' }}>Finished</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-save"></i> Update Event
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection