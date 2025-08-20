@extends('layouts.master')

@section('title', 'Article Show')

@section('content')
    <div class="max-w-4xl mx-auto shadow-lg bg-white p-8 rounded-lg">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-6 border-b pb-4 leading-relaxed">{{ $article->title }}</h1>

        <div class="flex items-center text-gray-600 text-sm mb-6">
            <span class="mr-4"><strong>Category:</strong> {{ $article->category->category_name }}</span>
            <span class=" mr-4"><strong>Author:</strong> {{ $article->user->name }}</span>
            <span><strong>Created at:</strong> {{ $article->created_at }}</span>
        </div>

        @if ($article->image)
            <div class="mb-6 flex items-center justify-center bg-gray-100 rounded-lg shadow-md p-4">
                <img src="{{ asset('medias/images/' . $article->image) }}" class="max-w-full max-h-96 object-contain"
                    alt="Article Image">
            </div>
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

        <div class="prose max-w-none mb-6 leading-relaxed text-gray-700">
            <h2 class="text-2xl font-bold mb-3">Content</h2>
            <p class=" text-justify">{{ $article->content }}</p>
        </div>

        <div class="mb-6 text-sm text-gray-500 border-t pt-4">
            <strong>Slug:</strong> {{ $article->slug }}
        </div>

        <div class="flex justify-end mt-8">
            <a href="{{ route('article.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300 ease-in-out shadow-md">Back
                to List</a>
        </div>

    </div>
@endsection
