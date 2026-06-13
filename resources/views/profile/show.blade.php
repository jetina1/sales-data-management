@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>My Profile</h4>
    @can('update', $user)
    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">Edit Profile</a>
    @else
    <span class="text-muted small align-self-center">Contact an administrator to update your profile.</span>
    @endcan
</div>
<div class="card stat-card">
    <div class="card-body">
        <p><strong>Username:</strong> {{ $user->username }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone:</strong> {{ $user->phone ?? '-' }}</p>
        <p><strong>Role:</strong> {{ $user->role->label() }}</p>
        <p><strong>Region:</strong> {{ $user->region?->name ?? '-' }}</p>
        <p><strong>Zone:</strong> {{ $user->zone?->name ?? '-' }}</p>
        <p><strong>District:</strong> {{ $user->district?->name ?? '-' }}</p>
    </div>
</div>
@endsection
