@extends('layouts.app')
@section('title', $editing ? 'Edit Draft Alert' : 'Create Draft Alert')
@section('heading', $editing ? 'Edit Simulated Alert' : 'Create BFP / Barangay Simulated Alert')

@section('content')
<div class="card content-card">
    <div class="card-header fw-bold">{{ $editing ? 'Update Draft Details' : 'New Simulated Alert Form' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ $editing ? route('sender.alerts.update', $alert) : route('sender.alerts.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif

            <div class="mb-3">
                <label for="title" class="form-label">Alert Title</label>
                <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $alert->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="severity" class="form-label">Severity Level</label>
                    <select id="severity" name="severity" class="form-select @error('severity') is-invalid @enderror" required>
                        @foreach(['advisory', 'watch', 'warning', 'critical'] as $level)
                            <option value="{{ $level }}" @selected(old('severity', $alert->severity) === $level)>{{ ucfirst($level) }}</option>
                        @endforeach
                    </select>
                    @error('severity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="target_area" class="form-label">Target Area (Barangay / Purok / Zone)</label>
                    <input id="target_area" name="target_area" class="form-control @error('target_area') is-invalid @enderror" value="{{ old('target_area', $alert->target_area) }}" required>
                    @error('target_area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Simulated Advisory Message</label>
                <textarea id="message" name="message" rows="4" class="form-control @error('message') is-invalid @enderror" required>{{ old('message', $alert->message) }}</textarea>
                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="expires_at" class="form-label">Expiration Date &amp; Time (Optional)</label>
                <input id="expires_at" type="datetime-local" name="expires_at" class="form-control @error('expires_at') is-invalid @enderror"
                       value="{{ old('expires_at', optional($alert->expires_at)->format('Y-m-d\TH:i')) }}">
                @error('expires_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $editing ? 'Save Changes' : 'Save Draft' }}</button>
                <a href="{{ route('sender.alerts.index') }}" class="btn btn-outline-secondary">Back to List</a>
            </div>
        </form>
    </div>
</div>
@endsection