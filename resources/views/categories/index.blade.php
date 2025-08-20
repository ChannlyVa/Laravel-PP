@extends('layouts.master')

@section('title', 'Category List')

@section('content')
    <div class="shadow-lg bg-white p-5 rounded-lg">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold">Category List</h2>
            @canDo('create_category')
            <a href="{{ route('category.create') }}" class="bg-indigo-500 text-white px-4 p-2 rounded-md">
                <p class="block sm:hidden">+</p>
                <p class="hidden sm:block">Create Category</p>
            </a>
            @endCanDo
        </div>

        {{-- Table --}}
        <div class="p-5 rounded-lg border border-gray-200 overflow-x-auto">
            <table class="w-full mt-4 border-collapse">
                <thead class="text-sm bg-gray-100">
                    <tr class="border-b-2 border-black">
                        <th class="text-left p-2">#</th>
                        <th class="text-left p-2">Category Name</th>
                        <th class="text-left p-2">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600">
                    @forelse ($categories as $category)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="p-2">{{ $loop->iteration }}</td>
                            <td class="p-2">{{ $category->category_name }}</td>
                            <td class="p-2 flex justify-start items-center flex-wrap gap-2">
                                @canDo('view_category')
                                <a href="{{ route('category.show', $category->id) }}"
                                    class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
                                @endCanDo

                                @canDo('edit_category')
                                <a href="{{ route('category.edit', $category->id) }}"
                                    class="bg-green-500 text-white px-2 py-1 rounded-md">Edit</a>
                                @endCanDo

                                @canDo('delete_category')
                                <form action="{{ route('category.destroy', $category->id) }}" method="POST"
                                    class="delete-form inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 text-white px-2 py-1 rounded-md">Delete</button>
                                </form>
                                @endCanDo
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center p-4 text-gray-400">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="flex justify-end mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
