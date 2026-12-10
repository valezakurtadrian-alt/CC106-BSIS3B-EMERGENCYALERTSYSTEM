@extends('layouts.app')
@section('title', 'BFP / Barangay Emergency Alerts')
@section('heading', 'BFP / Barangay Simulated Emergency Alerts')

@section('content')
@if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif
@error('alert')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="btn-group btn-group-sm">
        <a href="{{ route('sender.alerts.index') }}" class="btn {{ !$statusFilter ? 'btn-dark' : 'btn-outline-dark' }}">All</a>
        <a href="{{ route('sender.alerts.index', ['status' => 'draft']) }}" class="btn {{ $statusFilter === 'draft' ? 'btn-warning' : 'btn-outline-warning' }}">Draft / Reviewed</a>
        <a href="{{ route('sender.alerts.index', ['status' => 'published']) }}" class="btn {{ $statusFilter === 'published' ? 'btn-danger' : 'btn-outline-danger' }}">Published</a>
        <a href="{{ route('sender.alerts.index', ['status' => 'closed']) }}" class="btn {{ $statusFilter === 'closed' ? 'btn-secondary' : 'btn-outline-secondary' }}">Expired / Cancelled</a>
    </div>
    <a href="{{ route('sender.alerts.create') }}" class="btn btn-primary">+ Create Draft Alert</a>
</div>

<div class="card content-card">
    <div class="card-header fw-bold">Alert Records</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Severity</th>
                    <th>Target Area</th>
                    <th>Status</th>
                    <th>Acks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alerts as $alert)
                    <tr>
                        <td class="fw-semibold">{{ $alert->title }}</td>
                        <td><span class="badge bg-dark text-uppercase">{{ $alert->severity }}</span></td>
                        <td>{{ $alert->target_area }}</td>
                        <td>
                            @php
                                $badge = match($alert->status) {
                                    'draft', 'reviewed' => 'bg-warning text-dark',
                                    'published' => 'bg-danger',
                                    'expired' => 'bg-secondary',
                                    'cancelled' => 'bg-dark',
                                };
                            @endphp
                            <span class="badge {{ $badge }} text-uppercase">{{ $alert->status }}</span>
                        </td>
                        <td>{{ $alert->acknowledgments_count }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('sender.alerts.show', $alert) }}" class="btn btn-sm btn-outline-primary">Workflow</a>
                                @if(in_array($alert->status, ['draft', 'reviewed'], true))
                                    <a href="{{ route('sender.alerts.edit', $alert) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                @endif
                                @if($alert->status === 'draft' && $alert->acknowledgments_count === 0)
                                    <form method="POST" action="{{ route('sender.alerts.destroy', $alert) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">No alerts found for this category.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection