<x-app-layout>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">

        {{-- Search --}}
        <form method="GET" action="{{ route('supplier.index') }}" class="max-w-md w-full">
            <div class="relative">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="block w-full p-3 ps-4 pe-20 bg-white border border-gray-300
                           text-gray-900 text-sm rounded-lg
                           focus:border-primary-500 focus:ring-primary-500"
                    placeholder="Search supplier..."
                >

                <button
                    type="submit"
                    class="absolute end-1.5 bottom-1.5
                           text-white bg-primary-600 hover:bg-primary-700
                           font-medium rounded-lg text-xs px-3 py-1.5"
                >
                    Search
                </button>

            </div>
        </form>

        {{-- Add Supplier --}}
        <button
            type="button"
            x-data
            x-on:click="$dispatch('open-modal', 'add-supplier')"
            class="h-11 px-4 text-black bg-primary-400 rounded-lg
                   text-sm font-medium hover:bg-primary-700"
        >
            + Add Supplier
        </button>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>

    @endif

    <div
        x-data="curdOperation({
            baseUrl: '/supplier',
            defaults: {
                id: null,
                name: '',
                phone: '',
                email: '',
                address: '',
                note: ''
            }
        })"
    >
        {{-- Supplier Table --}}
        <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">

            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-sm text-gray-700 bg-gray-50 border-b">
                    <tr>

                        <th class="px-6 py-3">
                            #
                        </th>

                        <th class="px-6 py-3">
                            Supplier
                        </th>

                        <th class="px-6 py-3">
                            Phone
                        </th>

                        <th class="px-6 py-3">
                            Email
                        </th>

                        <th class="px-6 py-3">
                            Address
                        </th>

                        <th class="px-6 py-3">
                            Description
                        </th>

                        <th class="px-6 py-3 text-right">
                            Actions
                        </th>

                    </tr>
                </thead>


                <tbody>

                    @forelse ($suppliers as $supplier)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="px-6 py-4">
                                {{ $supplier->id }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $supplier->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $supplier->phone ?? '—' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $supplier->email ?? '—' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $supplier->address ?? '—' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $supplier->note ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                {{-- View --}}
                                <button
                                    type="button"
                                    x-on:click="
                                        show({{ $supplier->id }});
                                        $dispatch('open-modal', 'view-supplier');
                                    "
                                    class="font-medium text-blue-600 hover:underline mr-3"
                                >
                                    View
                                </button>

                                {{-- Edit --}}
                                <button
                                    type="button"
                                    x-on:click="
                                        show({{ $supplier->id }});
                                        $dispatch('open-modal', 'edit-supplier');
                                    "
                                    class="font-medium text-primary-600 hover:underline mr-3"
                                >
                                    Edit
                                </button>

                                {{-- Delete --}}
                                <form
                                    action="{{ route('supplier.destroy', $supplier->id) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this supplier?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="font-medium text-red-600 hover:underline"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="py-16 text-center">

                                <div class="flex flex-col items-center justify-center text-gray-400">

                                    <svg
                                        class="w-10 h-10 mb-2"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z"
                                        />
                                    </svg>

                                    <p class="text-sm">
                                        No suppliers found
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="px-4 py-3">
                {{ $suppliers->links() }}
            </div>

        </div>

    {{-- Modals --}}
    @include('supplier.modals.add')
    @include('supplier.modals.edit')
    @include('supplier.modals.view')
    
    </div>

</x-app-layout>