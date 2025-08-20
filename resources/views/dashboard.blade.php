@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
    <div class=" shadow-lg bg-white p-5 rounded-lg">
        <h2 class="text-3xl font-bold mb-4">Dashboard Overview</h2>
        <p class="text-black mb-6">Welcome back! Here's what's happening today.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div
                class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 p-6 rounded-xl border border-white/10 backdrop-blur-xl hover:scale-105 transition">
                <p class="text-black text-sm">Total Users</p>
                <p class="text-3xl font-bold">{{ $usersCount }}</p>

            </div>
            <div
                class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 p-6 rounded-xl border border-white/10 backdrop-blur-xl hover:scale-105 transition">
                <p class="text-black text-sm">Total Roles</p>
                <p class="text-3xl font-bold">{{ $rolesCount }}</p>

            </div>
            <div
                class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 p-6 rounded-xl border border-white/10 backdrop-blur-xl hover:scale-105 transition">
                <p class="text-black text-sm">Total Categories</p>
                <p class="text-3xl font-bold">{{ $categoriesCount }}</p>

            </div>
            <div
                class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 p-6 rounded-xl border border-white/10 backdrop-blur-xl hover:scale-105 transition">
                <p class="text-black text-sm">Total Articles</p>
                <p class="text-3xl font-bold">{{ $articlesCount }}</p>

            </div>
            <!-- Add more cards -->
        </div>
    </div>
@endsection
