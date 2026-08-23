<x-app-layout>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">

        {{-- Search --}}
        <form
            method="GET"
            action="{{ route('stock-adjustment.index') }}"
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
                    placeholder="Search adjustment..."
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


        {{-- Add Adjustment --}}
        <button
            type="button"
            x-data
            x-on:click="$dispatch('open-modal', 'add-stock-adjustment')"
            class="h-11 px-4 text-black bg-primary-400 rounded-lg
                   text-sm font-medium hover:bg-primary-700"
        >
            + Add Adjustment
        </button>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Error Message --}}
    @if (session('error'))

        <div class="mb-6 p-4 rounded-lg bg-red-50 text-red-700">
            {{ session('error') }}
        </div>

    @endif


    {{-- CRUD Scope --}}
    <div
        x-data="curdOperation({
            baseUrl: '/stock-adjustment',
            defaults: {
                id: null,
                product_id: null,
                type: '',
                quantity: '',
                reason: '',
                note: '',
                product: {}
            }
        })"
    >

        {{-- Adjustment Table --}}
        <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">

            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-sm text-gray-700 bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-3">
                            #
                        </th>

                        <th class="px-6 py-3">
                            Product
                        </th>

                        <th class="px-6 py-3">
                            Type
                        </th>

                        <th class="px-6 py-3">
                            Quantity
                        </th>

                        <th class="px-6 py-3">
                            Reason
                        </th>

                        <th class="px-6 py-3">
                            Date
                        </th>

                        <th class="px-6 py-3 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($adjustments as $adjustment)

                        <tr class="border-b hover:bg-gray-50">

                            {{-- ID --}}
                            <td class="px-6 py-4">
                                {{ $adjustment->id }}
                            </td>


                            {{-- Product --}}
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $adjustment->product->name ?? '—' }}
                            </td>


                            {{-- Type --}}
                            <td class="px-6 py-4">

                                @if ($adjustment->type === 'increase')

                                    <span
                                        class="inline-flex items-center px-2.5 py-1
                                               rounded-full text-xs font-medium
                                               bg-green-100 text-green-700"
                                    >
                                        Increase
                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center px-2.5 py-1
                                               rounded-full text-xs font-medium
                                               bg-red-100 text-red-700"
                                    >
                                        Decrease
                                    </span>

                                @endif

                            </td>


                            {{-- Quantity --}}
                            <td class="px-6 py-4">
                                {{ $adjustment->quantity }}
                            </td>


                            {{-- Reason --}}
                            <td class="px-6 py-4">
                                {{ $adjustment->reason }}
                            </td>


                            {{-- Date --}}
                            <td class="px-6 py-4">
                                {{ $adjustment->created_at->format('Y-m-d H:i') }}
                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <button
                                    type="button"
                                    x-on:click="
                                        show({{ $adjustment->id }});
                                        $dispatch(
                                            'open-modal',
                                            'view-stock-adjustment'
                                        );
                                    "
                                    class="font-medium text-blue-600 hover:underline"
                                >
                                    View
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="py-16 text-center"
                            >

                                <div
                                    class="flex flex-col items-center
                                           justify-center text-gray-400"
                                >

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
                                            d="M12 9v4m0 4h.01
                                               M10.29 3.86L1.82 18
                                               a2 2 0 001.71 3h16.94
                                               a2 2 0 001.71-3L13.71 3.86
                                               a2 2 0 00-3.42 0z"
                                        />
                                    </svg>

                                    <p class="text-sm">
                                        No stock adjustments found
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="px-4 py-3">
                {{ $adjustments->links() }}
            </div>

        </div>


        {{-- Modals --}}
        @include('stock-adjustment.modals.add')
        @include('stock-adjustment.modals.view')

    </div>

</x-app-layout>