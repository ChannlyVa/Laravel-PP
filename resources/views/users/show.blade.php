@extends('layouts.master')

@section('title', 'User Details')

@section('content')
    <div class=" shadow-lg bg-white p-5 rounded-lg">
        <div class="mb-4">
            <h2 class="text-3xl font-bold text-center">User Details</h2>
        </div>
        <div class="p-5 mb-4 rounded-lg border border-gray-200">
            <p class="text-sm text-gray-500">Username: {{ $user->name }}</p>
        </div>
        <div class="p-5 mb-4 rounded-lg border border-gray-200">
            <p class="text-sm text-gray-500">Email: {{ $user->email }}</p>
        </div>
        <div class="p-5 mb-4 rounded-lg border border-gray-200">
            <p class="text-sm text-gray-500">Status: {{ $user->status == 0 ? 'Inactive' : 'Active' }}</p>
        </div>
        <div class="p-5 mb-4 rounded-lg border border-gray-200">
            <p class="text-sm text-gray-500">Role: {{ $user->role->role_name }}</p>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('user.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Back</a>
        </div>
    </div>
@endsection
