@extends('layouts.app')
@section('title', 'Alert Details & Workflow')
@section('heading', $alert->title)

@section('content')
@if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif
@error('status')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div class="card content-card mb-4">
    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
        <span>Alert Summary &amp; Status Workflow</span>
        <span class="badge bg-info text-dark text-uppercase">{{ $alert->status }}</span>
    </div>
    <div class="card-body">
        <p class="mb-1"><strong>Severity:</strong> <span class="text-uppercase">{{ $alert->severity }}</span></p>
        <p class="mb-1"><strong>Target Area:</strong> {{ $alert->target_area }}</p>
        <p class="mb-1"><strong>Issued By:</strong> {{ $alert->sender->name }}</p>
        <p class="mb-3"><strong>Message:</strong> {{ $alert->message }}</p>

        <div class="d-flex flex-wrap gap-2">
            @if($alert->status === 'draft')
                <form method="POST" action="{{ route('sender.alerts.transition', $alert) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="reviewed">
                    <button class="btn btn-outline-primary">Mark Reviewed</button>
                </form>
            @endif

            @if(in_array($alert->status, ['draft', 'reviewed'], true))
                <form method="POST" action="{{ route('sender.alerts.transition', $alert) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="published">
                    <button class="btn btn-success">Publish Alert</button>
                </form>
            @endif

            @if($alert->status === 'published')
                <form method="POST" action="{{ route('sender.alerts.transition', $alert) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="expired">
                    <button class="btn btn-warning">Mark as Expired</button>
                </form>
            @endif

            @if(in_array($alert->status, ['draft', 'reviewed', 'published'], true))
                <form method="POST" action="{{ route('sender.alerts.transition', $alert) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">
                    <button class="btn btn-danger">Cancel Alert</button>
                </form>
            @endif

            <a href="{{ route('sender.alerts.index') }}" class="btn btn-outline-secondary">Back to Alerts</a>
        </div>
    </div>
</div>

<div class="card content-card">
    <div class="card-header fw-bold">Recipient Acknowledgments ({{ $alert->acknowledgments->count() }})</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @forelse($alert->acknowledgments as $ack)
                <li class="list-group-item px-0">
                    <strong>{{ $ack->recipient->name }}</strong> — {{ $ack->acknowledged_at }}
                    @if($ack->remarks)
                        <span class="text-muted">({{ $ack->remarks }})</span>
                    @endif
                </li>
            @empty
                <li class="list-group-item px-0 text-muted">No recipient acknowledgments recorded yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection