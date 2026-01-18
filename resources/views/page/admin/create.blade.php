@extends('layout.master')

@section('konten')
<div class="container mt-4">
    <h2>Tambah Event Baru</h2>
    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nama Event</label>
                    <input type="text" name="event_name" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kategori</label>
                        {{-- Ubah jadi Input Text, dan ganti name jadi 'category_name' --}}
                        <input type="text" 
                            name="category_name" 
                            class="form-control" 
                            placeholder="Ketik kategori (Contoh: Seminar, Musik, Olahraga)" 
                            required>
                        <small class="text-muted">Kategori baru akan otomatis tersimpan ke database.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tanggal</label>
                        <input type="datetime-local" name="date" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Lokasi</label>
                    <input type="text" name="location" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Total Kuota</label>
                        <input type="number" name="total_quota" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Simpan Event</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection