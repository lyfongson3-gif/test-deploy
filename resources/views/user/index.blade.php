<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="flex items-center justify-between mb-6">

                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">
                        Users
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage system users
                    </p>
                </div>

                <button
                    type="button"
                    onclick="document.getElementById('addUserModal').classList.remove('hidden')"
                    class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium"
                >
                    + Add User
                </button>

            </div>


            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif


            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- User Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <div class="p-6 border-b border-gray-200">

                    <h2 class="text-lg font-semibold text-gray-900">
                        User List
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        All registered users
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-gray-50 border-b border-gray-200">

                            <tr>

                                <th class="text-left px-6 py-4 font-medium text-gray-500">
                                    #
                                </th>

                                <th class="text-left px-6 py-4 font-medium text-gray-500">
                                    Name
                                </th>

                                <th class="text-left px-6 py-4 font-medium text-gray-500">
                                    Email
                                </th>
                                
                                <th class="text-left px-6 py-4 font-medium text-gray-500">
                                    Role
                                </th>

                                <th class="text-left px-6 py-4 font-medium text-gray-500">
                                    Created
                                </th>

                                <th class="text-right px-6 py-4 font-medium text-gray-500">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($users as $user)

                                <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50">

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $users->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center">
                                                <span class="text-sm font-semibold text-indigo-600">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            </div>

                                            <span class="font-medium text-gray-900">
                                                {{ $user->name }}
                                            </span>

                                        </div>

                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($user->role)
                                            <span class="px-2.5 py-1 text-xs font-medium
                                                        rounded-full bg-indigo-100 text-indigo-700">
                                                {{ $user->role->name }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">
                                                No role
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $user->created_at?->format('M d, Y') }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex justify-end gap-2">

                                            {{-- Edit --}}
                                            <button
                                                type="button"
                                                onclick="openEditUserModal(
                                                    {{ $user->id }},
                                                    @js($user->name),
                                                    @js($user->email),
                                                    {{ $user->role_id ?? 'null' }}
                                                )"
                                                class="text-indigo-600 hover:text-indigo-800 font-medium mr-3">
                                                Edit
                                            </button>


                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('user.destroy', $user) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this user?')"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-sm font-medium"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="5"
                                        class="px-6 py-12 text-center text-gray-400"
                                    >
                                        No users found.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($users->hasPages())

                    <div class="p-6 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>


    {{-- Add User Modal --}}
    @include('user.modals.add')


    {{-- Edit User Modal --}}
    @include('user.modals.edit')


</x-app-layout>