@extends('layouts.master')

@section('title', 'Category Create')

@section('content')
    <div class=" shadow-lg bg-white p-5 rounded-lg">
        <h2 class="text-3xl font-bold mb-4">Category Create</h2>
        <form action="{{ route('category.store') }}" method="post">
            @csrf
            <div class="mb-4">
                <label for="category_name" class="block text-sm font-medium text-gray-700">Category Name</label>
                <input type="text" name="category_name" id="category_name" placeholder="Enter category name"
                    value="{{ old('category_name') }}"
                    class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('category_name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('category.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Back</a>
                <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-md">Create</button>
            </div>
        </form>
    </div>
@endsection
