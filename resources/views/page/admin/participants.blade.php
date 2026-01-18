@extends('layout.master')

{{-- PENTING: Gunakan 'konten' (bukan 'content') --}}
@section('konten') 

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Peserta Event: {{ $event->event_name }}</h3>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($event->participants->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Email</th>
                                <th>Tanggal Join</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($event->participants as $participant)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold">{{ $participant->user->name }}</div>
                                </td>
                                <td>{{ $participant->user->email }}</td>
                                <td>{{ $participant->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-success rounded-pill">
                                        {{ $participant->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning text-center">
                    <i class="bi bi-info-circle me-2"></i> 
                    Belum ada peserta yang mendaftar di event ini.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection