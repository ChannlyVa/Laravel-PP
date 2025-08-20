@extends('layouts.master')

@section('title', 'Article List')

@section('content')
    <div class="shadow-lg bg-white p-5 rounded-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold">Article List</h2>
            @canDo('create_article')
            <a href="{{ route('article.create') }}" class="bg-indigo-500 text-white px-4 p-2 rounded-md">
                <p class="block sm:hidden">+</p>
                <p class="hidden sm:block">Create Article</p>
            </a>
            @endCanDo
        </div>

        <div class="p-5 rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full mb-6 text-sm">
                    <thead>
                        <tr class="border-b-2 border-black text-left">
                            <th class="p-2">#</th>
                            <th class="p-2">Title</th>
                            <th class="p-2">Content</th>
                            <th class="p-2">Category</th>
                            <th class="p-2">Author</th>
                            <th class="p-2">Image</th>
                            <th class="p-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        @foreach ($articles as $article)
                            <tr class="border-b border-gray-200">
                                <td class="p-2">{{ $loop->iteration }}</td>
                                <td class="p-2" title="{{ $article->title }}">{{ Str::limit($article->title, 15) }}</td>
                                <td class="p-2" title="{{ $article->content }}">{{ Str::limit($article->content, 15) }}
                                </td>
                                <td class="p-2">{{ $article->category->category_name ?? 'No Category' }}</td>
                                <td class="p-2">{{ $article->user->name }}</td>
                                <td class="p-2">
                                    @if ($article->image)
                                        <img src="{{ asset('medias/images/' . $article->image) }}"
                                            class="w-10 h-10 object-cover rounded-md" alt="">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td class="p-2 flex justify-start items-center flex-wrap gap-2">
                                    @canDo('view_article')
                                    <a href="{{ route('article.show', $article->id) }}"
                                        class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
                                    @endCanDo

                                    @canDo('edit_article')
                                    <a href="{{ route('article.edit', $article->id) }}"
                                        class="bg-green-500 text-white px-2 py-1 rounded-md">Edit</a>
                                    @endCanDo

                                    @canDo('delete_article')
                                    <form action="{{ route('article.destroy', $article->id) }}" method="POST"
                                        class="delete-form inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 text-white px-2 py-1 rounded-md">Delete</button>
                                    </form>
                                    @endCanDo
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- pagination placeholder -->
                <div class="mt-4">
                    {{-- {{ $articles->links() }} --}}
                </div>
            </div>
        </div>
    </div>
@endsection
