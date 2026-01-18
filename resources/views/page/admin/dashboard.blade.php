@extends('layout.master')

@section('konten')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <a href="{{ route('admin.create') }}" class="btn btn-primary">+ Tambah Event</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Tanggal</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $event->event_name }}</td>
                        <td>{{ $event->date->format('d M Y') }}</td>
                        <td>{{ $event->quota_taken }} / {{ $event->total_quota }}</td>
                        <td>{{ $event->status }}</td>
                        <td>
                            {{-- Tombol Lihat Peserta --}}
                            <a href="{{ route('admin.participants', $event->id) }}" class="btn btn-info btn-sm text-white">
                                <i class="bi bi-people"></i> Peserta
                            </a>
                            
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.edit', $event->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            
                            {{-- Tombol Hapus --}}
                            <form id="delete-form-{{ $event->id }}" 
                                action="{{ route('admin.delete', $event->id) }}" 
                                method="POST" 
                                class="d-inline">
                                @csrf 
                                @method('DELETE')
                                
                                {{-- Ubah type jadi "button" dan panggil fungsi confirmDelete --}}
                                <button type="button" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="confirmDelete({{ $event->id }})">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection