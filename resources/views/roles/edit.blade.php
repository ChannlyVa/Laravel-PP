@extends('layouts.master')

@section('title', 'Role Edit')

@section('content')
    <div class="shadow-lg bg-white p-5 rounded-lg">
        <h2 class="text-3xl font-bold mb-4">Edit Role</h2>
        <form action="{{ route('role.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Role Name --}}
            <div class="mb-4">
                <label for="role_name" class="block text-sm font-medium text-gray-700">Role Name</label>
                <input type="text" name="role_name" id="role_name" value="{{ old('role_name', $role->role_name) }}"
                    class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('role_name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Permissions --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 py-2">Permissions</label>
                <div class="mb-2 flex items-center">
                    <input type="checkbox" id="check-all-permissions"
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="check-all-permissions" class="ml-2 block text-sm text-gray-800">Check All
                        Permissions</label>
                </div>
                <div class="grid md:grid-cols-3 sm:grid-cols-1 gap-3 bg-gray-100 h-auto">
                    @foreach ($permissions as $groupName => $groupedPermissions)
                        <div class="w-full">
                            <div
                                class="permission-group-header flex items-center justify-between cursor-pointer py-2 px-3 bg-gray-200 rounded-md mb-1">
                                <div class="flex items-center space-x-2">
                                    <input type="checkbox" class="group-checkbox" id="group-{{ \Str::slug($groupName) }}" />
                                    <label for="group-{{ \Str::slug($groupName) }}"
                                        class="font-semibold text-gray-900 cursor-pointer">
                                        {{ $groupName }}
                                    </label>
                                </div>
                                <span
                                    class="toggle-icon text-gray-600 transform transition-transform duration-300 rotate-180 cursor-pointer">▼</span>
                            </div>

                            <div class="permission-group-content ml-4 space-y-1">
                                @foreach ($groupedPermissions as $permission)
                                    <div class="flex items-center py-1">
                                        <input type="checkbox" name="permissions[]" id="permission-{{ $permission->id }}"
                                            value="{{ $permission->id }}"
                                            {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        <label for="permission-{{ $permission->id }}"
                                            class="ml-2 block text-sm text-gray-800">
                                            {{ $permission->permission_name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('role.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">Back</a>
                <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-md">Update</button>
            </div>
        </form>
    </div>
@endsection
