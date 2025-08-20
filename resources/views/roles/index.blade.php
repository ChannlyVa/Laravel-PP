@extends('layouts.master')

@section('title', 'Role List')

@section('content')
    <div class="shadow-lg bg-white p-5 rounded-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold">Role List</h2>
            @canDo('create_role')
            <a href="{{ route('role.create') }}" class="bg-indigo-500 text-white px-4 p-2 rounded-md">
                <p class="block sm:hidden">+</p>
                <p class="hidden sm:block">Create Role</p>
            </a>
            @endCanDo

        </div>

        <div class="p-5 rounded-lg border border-gray-200">
            <table class="w-full mt-4">
                <thead class="text-sm mb-2">
                    <tr class="border-b-2 border-black p-2">
                        <th class="text-left p-2">#</th>
                        <th class="text-left p-2">Role Name</th>
                        <th class="text-left p-2">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-500">
                    @foreach ($roles as $role)
                        <tr class="border-b border-gray-200 py-5">
                            <td class="p-2">{{ $loop->iteration }}</td>
                            <td class="p-2">{{ $role->role_name }}</td>
                            <td class="p-2 flex justify-start items-center flex-wrap gap-2">
                                @canDo('view_role')
                                <a href="{{ route('role.show', $role->id) }}"
                                    class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
                                @endCanDo

                                @canDo('edit_role')
                                <a href="{{ route('role.edit', $role->id) }}"
                                    class="bg-green-500 text-white px-2 py-1 rounded-md">Edit</a>
                                @endCanDo

                                @canDo('delete_role')
                                <form action="{{ route('role.destroy', $role->id) }}" method="POST"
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

            <div class="flex justify-end mt-4">
                {{ $roles->links() }}
            </div>
        </div>
    </div>
@endsection
