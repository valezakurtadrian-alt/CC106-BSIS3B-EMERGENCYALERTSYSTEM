@extends('layouts.app')
@section('title', 'Published & Expired Advisories')
@section('heading', 'Simulated Emergency Advisories')

@section('content')
@if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif
@error('alert')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

@forelse($alerts as $alert)
    <div class="card content-card mb-3">
        <div class="card-header fw-bold d-flex justify-content-between align-items-center">
            <span>{{ $alert->title }} <span class="badge bg-dark text-uppercase ms-1">{{ $alert->severity }}</span></span>
            <span class="badge {{ $alert->status === 'published' ? 'bg-danger' : 'bg-secondary' }} text-uppercase">{{ $alert->status }}</span>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2"><strong>Target Area:</strong> {{ $alert->target_area }} | <strong>Sender:</strong> {{ $alert->sender->name }}</p>
            <p class="mb-3">{{ $alert->message }}</p>

            @if($alert->acknowledgments->isNotEmpty())
                <span class="badge bg-success">
                    Acknowledged at {{ $alert->acknowledgments->first()->acknowledged_at }}
                    @if($alert->acknowledgments->first()->remarks)
                        ({{ $alert->acknowledgments->first()->remarks }})
                    @endif
                </span>
            @elseif($alert->status === 'published')
                <form method="POST" action="{{ route('recipient.alerts.acknowledge', $alert) }}" class="d-flex flex-wrap gap-2">
                    @csrf
                    <input type="text" name="remarks" class="form-control form-control-sm" style="max-width: 320px;" placeholder="Optional safety status / remarks">
                    <button type="submit" class="btn btn-sm btn-primary">Acknowledge Alert</button>
                </form>
            @else
                <span class="text-muted small">This advisory has expired and can no longer be acknowledged.</span>
            @endif
        </div>
    </div>
@empty
    <div class="alert alert-info">No published or expired simulated advisories to display.</div>
@endforelse
@endsection