@extends('layouts.master')

@section('title', 'Permission List')

@section('content')
    <div class="shadow-lg bg-white p-5 rounded-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold">Permission List</h2>
            <a href="" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-md transition">
                Create Permission
            </a>
        </div>

        <div class="p-5 rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full mb-6 text-sm">
                    <thead>
                        <tr class="border-b-2 border-black text-left">
                            <th class="py-2">#</th>
                            <th class="py-2">Permission Name</th>
                            <th class="py-2">Slug</th>
                            <th class="py-2">Group</th>
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        @php $i = 1; @endphp
                        @forelse ($groupedPermissions as $group => $permissions)
                            @foreach ($permissions as $permission)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2">{{ $i++ }}</td>
                                    <td class="py-2">{{ $permission->permission_name }}</td>
                                    <td class="py-2">{{ $permission->slug }}</td>
                                    <td class="py-2">{{ $group }}</td>
                                    <td class="py-2 space-x-1">
                                        <a href=""
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded-md transition">
                                            View
                                        </a>
                                        <a href=""
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded-md transition">
                                            Edit
                                        </a>
                                        <form action="" method="POST" class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded-md transition">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">No permissions found.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
                <!-- pagination links -->
                <div class="mt-4">
                    {{ $pagination->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
