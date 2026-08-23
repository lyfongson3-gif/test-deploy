<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Role Management') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="flex items-center justify-between mb-6">

                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">
                        Role Management
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage user roles and access levels
                    </p>
                </div>

                <button
                    type="button"
                    onclick="openAddRoleModal()"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600
                           border border-transparent rounded-lg font-medium
                           text-sm text-white hover:bg-indigo-700
                           focus:outline-none focus:ring-2
                           focus:ring-indigo-500 focus:ring-offset-2">

                    <svg class="w-5 h-5 me-2"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="2"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 4v16m8-8H4" />
                    </svg>

                    Add Role
                </button>

            </div>


            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 p-4 rounded-lg bg-green-50
                            border border-green-200 text-green-700">

                    {{ session('success') }}

                </div>

            @endif


            {{-- Error Message --}}
            @if (session('error'))

                <div class="mb-6 p-4 rounded-lg bg-red-50
                            border border-red-200 text-red-700">

                    {{ session('error') }}

                </div>

            @endif


            {{-- Validation Errors --}}
            @if ($errors->any())

                <div class="mb-6 p-4 rounded-lg bg-red-50
                            border border-red-200">

                    <ul class="text-sm text-red-700 space-y-1">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Role Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <div class="p-6 border-b border-gray-100">

                    <h2 class="text-lg font-semibold text-gray-900">
                        Roles
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        List of roles available in the system
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="text-left px-6 py-4
                                           font-medium text-gray-500">
                                    #
                                </th>

                                <th class="text-left px-6 py-4
                                           font-medium text-gray-500">
                                    Role
                                </th>

                                <th class="text-left px-6 py-4
                                           font-medium text-gray-500">
                                    Description
                                </th>

                                <th class="text-center px-6 py-4
                                           font-medium text-gray-500">
                                    Status
                                </th>

                                <th class="text-center px-6 py-4
                                           font-medium text-gray-500">
                                    Users
                                </th>

                                <th class="text-right px-6 py-4
                                           font-medium text-gray-500">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-100">

                            @forelse ($roles as $role)

                                <tr class="hover:bg-gray-50">

                                    {{-- Number --}}
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $roles->firstItem() + $loop->index }}
                                    </td>


                                    {{-- Role --}}
                                    <td class="px-6 py-4">

                                        <div class="font-medium text-gray-900">
                                            {{ $role->name }}
                                        </div>

                                    </td>


                                    {{-- Description --}}
                                    <td class="px-6 py-4 text-gray-600">

                                        {{ $role->description ?: 'No description' }}

                                    </td>


                                    {{-- Status --}}
                                    <td class="px-6 py-4 text-center">

                                        @if ($role->active)

                                            <span class="inline-flex px-2.5 py-1
                                                         rounded-full text-xs
                                                         font-medium
                                                         bg-green-100
                                                         text-green-700">
                                                Active
                                            </span>

                                        @else

                                            <span class="inline-flex px-2.5 py-1
                                                         rounded-full text-xs
                                                         font-medium
                                                         bg-gray-100
                                                         text-gray-600">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Users --}}
                                    <td class="px-6 py-4 text-center">

                                        <span class="text-gray-700">
                                            {{ $role->users_count }}
                                        </span>

                                    </td>


                                    {{-- Actions --}}
                                    <td class="px-6 py-4">

                                        <div class="flex justify-end
                                                    items-center gap-2">

                                            {{-- Edit --}}
                                            <button
                                                type="button"
                                                onclick="openEditRoleModal(
                                                    {{ $role->id }},
                                                    @js($role->name),
                                                    @js($role->description),
                                                    {{ $role->active ? 'true' : 'false' }},
                                                    @js($role->permissions->pluck('id')->map(fn ($id) => (int) $id)->values()->toArray())
                                                )"
                                                class="text-indigo-600 hover:text-indigo-800 font-medium mr-3"
                                            >
                                                Edit
                                            </button>


                                            {{-- Delete --}}
                                            <button
                                                type="button"
                                                onclick="openDeleteRoleModal(
                                                    {{ $role->id }},
                                                    @js($role->name),
                                                    {{ $role->users()->count() }}
                                                )"
                                                class="inline-flex items-center
                                                       px-3 py-1.5
                                                       text-sm font-medium
                                                       text-red-600
                                                       hover:text-red-800
                                                       hover:bg-red-50
                                                       rounded-lg">

                                                Delete

                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6"
                                        class="px-6 py-12 text-center">

                                        <p class="text-gray-500">
                                            No roles found.
                                        </p>

                                        <button
                                            type="button"
                                            onclick="openAddRoleModal()"
                                            class="mt-3 text-sm
                                                   font-medium text-indigo-600
                                                   hover:text-indigo-800">

                                            Create your first role

                                        </button>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($roles->hasPages())

                    <div class="p-6 border-t border-gray-100">

                        {{ $roles->links() }}

                    </div>

                @endif

            </div>

        </div>
    </div>


    {{-- Modals --}}
    @include('role.modals.add')
    @include('role.modals.edit')
    @include('role.modals.delete')

</x-app-layout>