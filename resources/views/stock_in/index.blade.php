<x-app-layout>

    <div class="py-6">

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Stock In
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Manage incoming inventory
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('stockInModal').classList.remove('hidden')"
                class="px-4 py-2 rounded-lg
                    bg-primary-600
                    hover:bg-primary-700
                    text-white font-medium"
            >
                    + Add Stock
            </button>

        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 p-4 rounded-lg
                            bg-green-50 text-green-700">

                    {{ session('success') }}

                </div>

            @endif


            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                <div class="p-6">

                    <div class="overflow-x-auto">

                        <table class="w-full text-sm text-left text-gray-600">

                            <thead class="text-xs text-gray-700
                                          uppercase bg-gray-50">

                                <tr>

                                    <th class="px-6 py-3">
                                        #
                                    </th>

                                    <th class="px-6 py-3">
                                        Product
                                    </th>

                                    <th class="px-6 py-3">
                                        Quantity
                                    </th>

                                    <th class="px-6 py-3">
                                        Unit Cost
                                    </th>

                                    <th class="px-6 py-3">
                                        Note
                                    </th>

                                    <th class="px-6 py-3">
                                        Date
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($stockIns as $stockIn)

                                    <tr class="border-b hover:bg-gray-50">

                                        <td class="px-6 py-4">
                                            {{ $stockIn->id }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">

                                            {{ $stockIn->product->name }}

                                        </td>

                                        <td class="px-6 py-4">

                                            <span class="inline-flex px-2.5 py-1
                                                         rounded-full
                                                         bg-green-100
                                                         text-green-700
                                                         font-medium">

                                                +{{ $stockIn->quantity }}

                                            </span>

                                        </td>

                                        <td class="px-6 py-4">

                                            @if ($stockIn->unit_cost !== null)

                                                ${{ number_format($stockIn->unit_cost, 2) }}

                                            @else

                                                —

                                            @endif

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $stockIn->note ?? '—' }}

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $stockIn->created_at->format('d M Y H:i') }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="px-6 py-10 text-center
                                                   text-gray-500"
                                        >

                                            No stock-in records found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- Pagination --}}
                    <div class="mt-6">

                        {{ $stockIns->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Add Stock Modal --}}
    @include('stock_in.add', [
    'products' => $products
])

</x-app-layout>