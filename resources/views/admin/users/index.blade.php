@extends('layouts.app')
@section('title', 'User Accounts')
@section('heading', 'BFP / Barangay & Recipient Accounts')

@section('content')
@if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif
@error('user')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">Manage BFP/Barangay Senders and Community Recipients.</span>
    <a href="{{ route('sender.users.create') }}" class="btn btn-primary">+ Add User Account</a>
</div>

<div class="card content-card">
    <div class="card-header fw-bold">Registered Accounts</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'sender')
                                <span class="badge bg-danger">BFP / Barangay (Sender)</span>
                            @else
                                <span class="badge bg-primary">Recipient</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('sender.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                @if(auth()->id() !== $user->id)
                                    <form method="POST" action="{{ route('sender.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection