<x-app-layout>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Orders
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Manage customer orders
            </p>
        </div>

        {{-- Add Order --}}
        <button
            type="button"
            x-data
            x-on:click="$dispatch('open-modal', 'add-order')"
            class="h-11 px-4 text-black bg-primary-400 rounded-lg
                   text-sm font-medium hover:bg-primary-700"
        >
            + Add Order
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
            baseUrl: '/order',
            defaults: {
                id: null,
                order_number: '',
                product_id: null,
                quantity: '',
                unit_price: '',
                total_amount: '',
                status: 'pending',
                note: '',
                product: {}
            }
        })"
    >

        {{-- Order Table --}}
        <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">

            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-sm text-gray-700 bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-3">
                            #
                        </th>

                        <th class="px-6 py-3">
                            Order No.
                        </th>

                        <th class="px-6 py-3">
                            Product
                        </th>

                        <th class="px-6 py-3">
                            Quantity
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
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($orders as $order)

                        <tr class="border-b hover:bg-gray-50">

                            {{-- ID --}}
                            <td class="px-6 py-4">
                                {{ $order->id }}
                            </td>


                            {{-- Order Number --}}
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $order->order_number }}
                            </td>


                            {{-- Product --}}
                            <td class="px-6 py-4">
                                {{ $order->product->name ?? '—' }}
                            </td>


                            {{-- Quantity --}}
                            <td class="px-6 py-4">
                                {{ $order->quantity }}
                            </td>


                            {{-- Total --}}
                            <td class="px-6 py-4">
                                ${{ number_format($order->total_amount, 2) }}
                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                @if ($order->status === 'completed')

                                    <span class="inline-flex px-2.5 py-1
                                                rounded-full
                                                bg-green-100 text-green-700
                                                font-medium">
                                        Completed
                                    </span>

                                @elseif ($order->status === 'cancelled')

                                    <span class="inline-flex px-2.5 py-1
                                                rounded-full
                                                bg-red-100 text-red-700
                                                font-medium">
                                        Cancelled
                                    </span>

                                @else

                                    <span class="inline-flex px-2.5 py-1
                                                rounded-full
                                                bg-yellow-100 text-yellow-700
                                                font-medium">
                                        Pending
                                    </span>

                                @endif

                            </td>


                            {{-- Date --}}
                            <td class="px-6 py-4">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </td>


                            {{-- Action --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <button
                                    type="button"
                                    x-on:click="
                                        show({{ $order->id }});
                                        $dispatch('open-modal', 'view-order');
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
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M3 7h18M3 12h18M3 17h18"
                                        />
                                    </svg>

                                    <p class="text-sm">
                                        No orders found
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- Pagination --}}
            <div class="px-4 py-3">
                {{ $orders->links() }}
            </div>

        </div>

        {{-- Modals --}}
        @include('order.modals.add')
        @include('order.modals.view')

    </div>

</x-app-layout>