<x-app-layout>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">

        {{-- Search --}}
        <form
            method="GET"
            action="{{ route('customer.index') }}"
            class="max-w-md w-full"
        >
            <div class="relative">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="block w-full p-3 ps-4 pe-20 bg-white border border-gray-300
                           text-gray-900 text-sm rounded-lg
                           focus:border-primary-500 focus:ring-primary-500"
                    placeholder="Search customer..."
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


        {{-- Add Customer --}}
        <button
            type="button"
            x-data
            x-on:click="$dispatch('open-modal', 'add-customer')"
            class="h-11 px-4 text-black bg-primary-400 rounded-lg
                   text-sm font-medium hover:bg-primary-700"
        >
            + Add Customer
        </button>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Customer CRUD Scope --}}
    <div
        x-data="curdOperation({
            baseUrl: '/customer',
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

        {{-- Customer Table --}}
        <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">

            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-sm text-gray-700 bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-3">
                            #
                        </th>

                        <th class="px-6 py-3">
                            Customer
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

                        <th class="px-6 py-3 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($customers as $customer)

                        <tr class="border-b hover:bg-gray-50">

                            {{-- ID --}}
                            <td class="px-6 py-4">
                                {{ $customer->id }}
                            </td>


                            {{-- Name --}}
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $customer->name }}
                            </td>


                            {{-- Phone --}}
                            <td class="px-6 py-4">
                                {{ $customer->phone ?? '—' }}
                            </td>


                            {{-- Email --}}
                            <td class="px-6 py-4">
                                {{ $customer->email ?? '—' }}
                            </td>


                            {{-- Address --}}
                            <td class="px-6 py-4">
                                {{ $customer->address ?? '—' }}
                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                {{-- View --}}
                                <button
                                    type="button"
                                    x-on:click="
                                        show({{ $customer->id }});
                                        $dispatch('open-modal', 'view-customer');
                                    "
                                    class="font-medium text-blue-600 hover:underline mr-3"
                                >
                                    View
                                </button>


                                {{-- Edit --}}
                                <button
                                    type="button"
                                    x-on:click="
                                        show({{ $customer->id }});
                                        $dispatch('open-modal', 'edit-customer');
                                    "
                                    class="font-medium text-primary-600 hover:underline mr-3"
                                >
                                    Edit
                                </button>


                                {{-- Delete --}}
                                <form
                                    action="{{ route('customer.destroy', $customer->id) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm(
                                        'Are you sure you want to delete this customer?'
                                    )"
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

                            <td
                                colspan="6"
                                class="py-16 text-center"
                            >

                                <div class="flex flex-col items-center justify-center text-gray-400">

                                    <svg
                                        class="w-10 h-10 mb-2"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857
                                               M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
                                               M7 20H2v-2a3 3 0 015.356-1.857
                                               M7 20v-2c0-.656.126-1.283.356-1.857
                                               m0 0a5.002 5.002 0 019.288 0
                                               M15 7a3 3 0 11-6 0 3 3 0 016 0z"
                                        />
                                    </svg>

                                    <p class="text-sm">
                                        No customers found
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="px-4 py-3">
                {{ $customers->links() }}
            </div>

        </div>


        {{-- Modals --}}
        @include('customer.modals.add')
        @include('customer.modals.edit')
        @include('customer.modals.view')

    </div>

</x-app-layout>