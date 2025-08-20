@extends('layouts.master')

@section('title', 'User List')

@section('content')
    <div class=" shadow-lg bg-white p-5 rounded-lg">
        <div class=" flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold">user List</h2>
            @canDo('create_user')
            <a href="{{ route('user.create') }}" class="bg-indigo-500 text-white px-4 p-2 rounded-md">
                <p class="block sm:hidden">+</p>
                <p class="hidden sm:block">Create User</p>
            </a>
            @endCanDo
        </div>
        <div class=" p-5 rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full mt-4">
                    <thead class="text-sm mb-2">
                        <tr class="border-b-2 border-black p-2">
                            <th class="text-left p-2">#</th>
                            <th class="text-left p-2">Username</th>
                            <th class="text-left p-2">Email</th>
                            <th class="text-left p-2">Status</th>
                            <th class="text-left p-2">Role</th>
                            <th class="text-left p-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-500">
                        @foreach ($users as $user)
                            <tr class="  border-b border-gray-200 py-5">
                                <td class="p-2">{{ $loop->iteration }}</td>
                                <td class="p-2">{{ $user->name }}</td>
                                <td class="p-2">{{ $user->email }}</td>
                                <td
                                    class="p-2 {{ $user->status == 0 ? 'text-red-700 font-bold ' : 'text-green-700 font-bold' }}">
                                    <span
                                        class="px-2 py-1 rounded-md {{ $user->status == 0 ? 'bg-red-100' : 'bg-green-100' }}">
                                        {{ $user->status == 0 ? 'Inactive' : 'Active' }}</span>
                                </td>
                                <td
                                    class="p-2 {{ $user->role_id == 0 ? 'text-red-700 font-bold ' : 'text-green-700 font-bold' }}">
                                    <span
                                        class="px-2 py-1 rounded-md {{ $user->role_id == 0 ? 'bg-red-100' : 'bg-green-100' }}">
                                        {{ $user->role ? $user->role->role_name : 'No Role' }}</span>
                                </td>
                                <td class="p-2 flex justify-start items-center flex-wrap gap-2">
                                    @canDo('view_user')
                                    <a href="{{ route('user.show', $user->id) }}"
                                        class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
                                    @endCanDo

                                    @canDo('edit_user')
                                    <a href="{{ route('user.edit', $user->id) }}"
                                        class="bg-green-500 text-white px-2 py-1 rounded-md">Edit</a>
                                    @endCanDo

                                    @canDo('delete_user')
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST"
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
            </div>
            <div class="flex justify-end">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
