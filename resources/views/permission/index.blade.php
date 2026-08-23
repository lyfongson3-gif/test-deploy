<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permission') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">

                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">
                        Permissions
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage system permissions
                    </p>
                </div>

                <button
                    type="button"
                    onclick="openAddPermissionModal()"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm
                           font-medium rounded-lg hover:bg-indigo-700
                           transition">
                    + Add Permission
                </button>

            </div>


            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Permission Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-gray-50 border-b border-gray-200">

                            <tr>

                                <th class="px-6 py-4 text-left font-medium text-gray-500">
                                    #
                                </th>

                                <th class="px-6 py-4 text-left font-medium text-gray-500">
                                    Name
                                </th>

                                <th class="px-6 py-4 text-left font-medium text-gray-500">
                                    Description
                                </th>

                                <th class="px-6 py-4 text-right font-medium text-gray-500">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($permissions as $permission)

                                <tr class="border-b border-gray-100 last:border-0">

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $permissions->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">

                                        <span class="font-medium text-gray-900">
                                            {{ $permission->name }}
                                        </span>

                                    </td>

                                    <td class="px-6 py-4 text-gray-600">

                                        {{ $permission->description ?? '—' }}

                                    </td>

                                    <td class="px-6 py-4 text-right">

                                        <button
                                            type="button"
                                            class="edit-permission-btn text-indigo-600 hover:text-indigo-800 font-medium mr-3"
                                            data-id="{{ $permission->id }}"
                                            data-name="{{ $permission->name }}"
                                            data-description="{{ $permission->description ?? '' }}">
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            onclick="openDeletePermissionModal(
                                                {{ $permission->id }},
                                                @js($permission->name)
                                            )"
                                            class="text-red-600 hover:text-red-800
                                                   font-medium">
                                            Delete
                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="px-6 py-12 text-center text-gray-400">

                                        No permissions found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($permissions->hasPages())

                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $permissions->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>


    {{-- Modals --}}
    @include('permission.modals.add')
    @include('permission.modals.edit')
    @include('permission.modals.delete')


</x-app-layout>