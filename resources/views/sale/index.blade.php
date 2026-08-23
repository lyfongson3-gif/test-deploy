<x-app-layout>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Sales
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Manage product sales
            </p>
        </div>

        <button
            type="button"
            onclick="document.getElementById('saleModal').classList.remove('hidden')"
            class="px-4 py-2 rounded-lg bg-primary-600
                   hover:bg-primary-700 text-white font-medium"
        >
            + Add Sale
        </button>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Sale CRUD --}}
    <div
        x-data="curdOperation({
            baseUrl: '/sale',
            defaults: {
                id: null,
                product_id: null,
                quantity: '',
                unit_price: '',
                total_amount: '',
                note: '',
                product: {}
            }
        })"
    >

        {{-- Sales Table --}}
        <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">

            <div class="p-6 overflow-x-auto">

                <table class="w-full text-sm text-left text-gray-600">

                    <thead class="text-xs uppercase bg-gray-50 text-gray-700">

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
                                Total
                            </th>

                            <th class="px-6 py-3">
                                Status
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

                        @forelse ($sales as $sale)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $sale->id }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $sale->product->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $sale->quantity }}
                                </td>

                                <td class="px-6 py-4">
                                    ${{ number_format($sale->unit_price, 2) }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900">
                                    ${{ number_format($sale->total_amount, 2) }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($sale->status === 'voided')
                                        <span class="inline-flex px-2.5 py-1
                                                    rounded-full
                                                    bg-red-100 text-red-700
                                                    font-medium">
                                            Voided
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1
                                                    rounded-full
                                                    bg-green-100 text-green-700
                                                    font-medium">
                                            Completed
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    {{ $sale->created_at->format('d M Y H:i') }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4 text-right whitespace-nowrap">

                                    <button
                                        type="button"
                                        x-on:click="
                                            show({{ $sale->id }});
                                            $dispatch('open-modal', 'view-sale');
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
                                    colspan="8"
                                    class="px-6 py-10 text-center text-gray-500"
                                >
                                    No sales found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>


                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $sales->links() }}
                </div>

            </div>

        </div>

        {{-- Modals --}}
        @include('sale.modals.add')
        @include('sale.modals.view')

    </div>

</x-app-layout>