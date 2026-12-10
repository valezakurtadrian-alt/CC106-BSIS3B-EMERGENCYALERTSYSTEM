@extends('layouts.app')
@section('title', $editing ? 'Edit User Account' : 'Create User Account')
@section('heading', $editing ? 'Edit Account' : 'Create BFP/Barangay or Recipient Account')

@section('content')
<div class="card content-card">
    <div class="card-header fw-bold">{{ $editing ? 'Update Account' : 'New Account Details' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ $editing ? route('sender.users.update', $user) : route('sender.users.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Full Name / Office Name</label>
                <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Account Role</label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="sender" @selected(old('role', $user->role) === 'sender')>BFP / Barangay (Sender)</option>
                    <option value="recipient" @selected(old('role', $user->role) === 'recipient')>Recipient (Resident / Responder)</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Password {{ $editing ? '(Leave blank to keep current)' : '' }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $editing ? '' : 'required' }}>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" {{ $editing ? '' : 'required' }}>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $editing ? 'Save Changes' : 'Create Account' }}</button>
                <a href="{{ route('sender.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection