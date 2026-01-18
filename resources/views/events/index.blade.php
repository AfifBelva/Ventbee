@extends('layout.master')
@section('title', 'Events')

@section('konten')
<h5 class="name-title" style="padding: 5px">{{ __('dashboard.event') }}</h5>
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-2">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="">All</option>
            <option value="open" {{ request('status')=='open'?'selected':'' }}>Open</option>
            <option value="closed" {{ request('status')=='closed'?'selected':'' }}>Closed</option>
        </select>
    </div>

    <div class="col-md-3">
        <label>Keyword</label>
        <input type="text" name="keyword" class="form-control"
               value="{{ request('keyword') }}" placeholder="Type keyword">
    </div>

    <div class="col-md-3">
        <label>Category</label>
        <select name="category" class="form-select">
            <option value="">All</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ request('category')==$cat->id?'selected':'' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-success">Filter</button>
    </div>
</form>

<form method="GET" class="mb-3">
    <label>Show</label>
    <select name="show" onchange="this.form.submit()">
        @foreach([10,20,50,100] as $val)
            <option value="{{ $val }}" {{ request('show')==$val?'selected':'' }}>
                {{ $val }}
            </option>
        @endforeach
    </select>

    {{-- keep filters --}}
    <input type="hidden" name="status" value="{{ request('status') }}">
    <input type="hidden" name="category" value="{{ request('category') }}">
    <input type="hidden" name="keyword" value="{{ request('keyword') }}">
</form>

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>No</th>
            <th>Status</th>
            <th>Category</th>
            <th>Event Name</th>
            <th>Total Quota</th>
            <th>Quota Taken</th>
            <th>Role</th>
            <th>Opening</th>
            <th>Closing</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>

    <tbody>
    @forelse($events as $event)
        <tr>
            <td>{{ $loop->iteration + $events->firstItem() - 1 }}</td>
            <td>
                <span class="badge bg-warning">
                    {{ ucfirst($event->status) }}
                </span>
            </td>
            <td>{{ $event->category->name }}</td>
            <td>{{ $event->event_name }}</td>
            <td>{{ $event->total_quota }}</td>
            <td>{{ $event->quota_taken }}</td>
            <td>{{ $event->role }}</td>
            <td>{{ \Carbon\Carbon::parse($event->registration_open)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($event->registration_close)->format('d M Y') }}</td>
            <td class="text-center">
                <a href="#" class="btn btn-sm btn-outline-primary">Detail</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="10" class="text-center text-muted">
                Tidak ada event
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-between align-items-center">
    <div>
        Showing {{ $events->firstItem() }} - {{ $events->lastItem() }}
        of {{ $events->total() }} items
    </div>

    <div>
        {{ $events->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection