@extends('layouts.master')

@section('title', 'Category Details')

@section('content')
    <div class=" shadow-lg bg-white p-5 rounded-lg">
        <div class="mb-4">
            <h2 class="text-3xl font-bold">Category Details</h2>
        </div>
        <div class="p-5 mb-4 rounded-lg border border-gray-200">
            <p class="text-sm text-gray-500">Category Name: {{ $category->category_name }}</p>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ route('category.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Back</a>
        </div>
    </div>
@endsection
