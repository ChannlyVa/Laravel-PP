@extends('layouts.master')

@section('title', 'Article Edit')

@section('content')
    <div class="shadow-lg bg-white p-5 rounded-lg">
        <h2 class="text-3xl font-bold mb-4">Article Edit</h2>
        <form action="{{ route('article.update', $article->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class=" w-full gap-2 grid md:grid-cols-2 sm:grid-cols-1">
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" id="title" placeholder="Enter article title"
                        value="{{ old('title', $article->title) }}"
                        class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @error('title')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                    <input type="text" name="slug" id="slug" placeholder="Enter article slug"
                        value="{{ old('slug', $article->slug) }}"
                        class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @error('slug')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                <select name="category" id="category"
                    class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">

                    <option value="" {{ old('category_id', $article->category_id) ? '' : 'selected' }}>
                        Please select category
                    </option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>


            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                <textarea
                    class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    name="content" id="content" placeholder="Enter article content" cols="30" rows="10">{{ old('content', $article->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700">Current Image</label>
                @if ($article->image)
                    <img src="{{ asset('medias/images/' . $article->image) }}"
                        style="max-width: 150px; margin-bottom: 10px;" alt="Current Image">
                @else
                    <div
                        class="mb-6 text-gray-500 italic text-center py-8 border border-dashed rounded-lg bg-gray-50 flex flex-col items-center justify-center">
                        <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L20 20m-6-6l-2.586-2.586a2 2 0 00-2.828 0L6 14m-2 6h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span>No Image Available</span>
                    </div>
                @endif
                <label for="image" class="block text-sm font-medium text-gray-700 mt-2">Upload New Image
                    (Optional)</label>
                <input type="file" name="image" id="image"
                    class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('image')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('article.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Back</a>
                <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-md">Update</button>
            </div>
        </form>
    </div>
@endsection
