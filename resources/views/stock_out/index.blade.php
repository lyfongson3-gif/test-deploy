<x-app-layout>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="flex items-center justify-between mb-6">

                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Stock Out
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage outgoing inventory
                    </p>
                </div>

                {{-- Add Stock Out Button --}}
                <button
                    type="button"
                    onclick="document.getElementById('stockOutModal').classList.remove('hidden')"
                    class="px-4 py-2 rounded-lg
                           bg-primary-600
                           hover:bg-primary-700
                           text-white font-medium"
                >
                    + Stock Out
                </button>

            </div>


            {{-- Success Message --}}
            @if (session('success'))

                <div class="mb-6 p-4 rounded-lg
                            bg-green-50 text-green-700">

                    {{ session('success') }}

                </div>

            @endif


            {{-- Validation Errors --}}
            @if ($errors->any())

                <div class="mb-6 p-4 rounded-lg
                            bg-red-50 text-red-700">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Stock Out Table --}}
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
                                        Unit Price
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

                                @forelse ($stockOuts as $stockOut)

                                    <tr class="border-b hover:bg-gray-50">

                                        {{-- ID --}}
                                        <td class="px-6 py-4">
                                            {{ $stockOut->id }}
                                        </td>


                                        {{-- Product --}}
                                        <td class="px-6 py-4
                                                   font-medium text-gray-900">

                                            {{ $stockOut->product->name }}

                                        </td>


                                        {{-- Quantity --}}
                                        <td class="px-6 py-4">

                                            <span class="inline-flex px-2.5 py-1
                                                         rounded-full
                                                         bg-red-100
                                                         text-red-700
                                                         font-medium">

                                                -{{ $stockOut->quantity }}

                                            </span>

                                        </td>


                                        {{-- Unit Price --}}
                                        <td class="px-6 py-4">

                                            @if ($stockOut->unit_price !== null)

                                                ${{ number_format($stockOut->unit_price, 2) }}

                                            @else

                                                —

                                            @endif

                                        </td>


                                        {{-- Note --}}
                                        <td class="px-6 py-4">

                                            {{ $stockOut->note ?? '—' }}

                                        </td>


                                        {{-- Date --}}
                                        <td class="px-6 py-4">

                                            {{ $stockOut->created_at->format('d M Y H:i') }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="px-6 py-10 text-center
                                                   text-gray-500"
                                        >

                                            No stock-out records found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- Pagination --}}
                    <div class="mt-6">

                        {{ $stockOuts->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
    {{-- Add Stock Modal --}}
    @include('stock_out.add', [
    'products' => $products
])

</x-app-layout>