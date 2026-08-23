<x-modal name="view-order" max-width="sm">

    <div class="relative w-full max-w-md p-4">

        <x-form-loading show="loading"></x-form-loading>

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Order Details
                </h3>
            </div>

            <button
                x-on:click="$dispatch('close')"
                type="button"
                class="text-gray-400 hover:text-gray-600 text-xl"
            >
                &times;
            </button>

        </div>


        {{-- Order Details --}}
        <div class="mt-5 space-y-4">

            {{-- Order Number --}}
            <div>
                <p class="text-sm text-gray-500">
                    Order Number
                </p>

                <p
                    class="font-medium text-gray-900"
                    x-text="data.order_number ?? '—'"
                ></p>
            </div>


            {{-- Product --}}
            <div>
                <p class="text-sm text-gray-500">
                    Product
                </p>

                <p
                    class="font-medium text-gray-900"
                    x-text="data.product?.name ?? '—'"
                ></p>
            </div>


            {{-- Quantity --}}
            <div>
                <p class="text-sm text-gray-500">
                    Quantity
                </p>

                <p
                    class="font-medium text-gray-900"
                    x-text="data.quantity ?? '—'"
                ></p>
            </div>


            {{-- Unit Price --}}
            <div>
                <p class="text-sm text-gray-500">
                    Unit Price
                </p>

                <p class="font-medium text-gray-900">
                    $<span
                        x-text="Number(data.unit_price ?? 0).toFixed(2)"
                    ></span>
                </p>
            </div>


            {{-- Total --}}
            <div>
                <p class="text-sm text-gray-500">
                    Total Amount
                </p>

                <p class="font-medium text-gray-900">
                    $<span
                        x-text="Number(data.total_amount ?? 0).toFixed(2)"
                    ></span>
                </p>
            </div>


            {{-- Status --}}
            <div>

                <p class="text-sm text-gray-500">
                    Status
                </p>

                <span
                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium"
                    :class="{
                        'bg-yellow-100 text-yellow-700':
                            data.status === 'pending',

                        'bg-green-100 text-green-700':
                            data.status === 'completed',

                        'bg-red-100 text-red-700':
                            data.status === 'cancelled'
                    }"
                    x-text="
                        data.status === 'pending'
                            ? 'Pending'
                            : data.status === 'completed'
                                ? 'Completed'
                                : 'Cancelled'
                    "
                ></span>

            </div>


            {{-- Note --}}
            <div>

                <p class="text-sm text-gray-500">
                    Note
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.note ?? '—'"
                ></p>

            </div>


            {{-- Date --}}
            <div>

                <p class="text-sm text-gray-500">
                    Date
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.created_at ?? '—'"
                ></p>

            </div>

        </div>


        {{-- Footer --}}
        <div class="mt-6 flex justify-end gap-3 border-t pt-4">

            {{-- Cancel Order --}}
            <form
                x-show="data.status === 'pending'"
                :action="`/order/${data.id}/cancel`"
                method="POST"
                onsubmit="return confirm(
                    'Are you sure you want to cancel this order?'
                )"
            >

                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg
                           bg-red-600 hover:bg-red-700
                           text-white font-medium"
                >
                    Cancel Order
                </button>

            </form>


            {{-- Complete Order --}}
            <form
                x-show="data.status === 'pending'"
                :action="`/order/${data.id}/complete`"
                method="POST"
                onsubmit="return confirm(
                    'Complete this order? The product stock will be reduced.'
                )"
            >

                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg
                           bg-primary-600 hover:bg-primary-700
                           text-white font-medium"
                >
                    Complete Order
                </button>

            </form>


            {{-- Close --}}
            <x-secondary-button
                x-on:click="$dispatch('close')"
            >
                Close
            </x-secondary-button>

        </div>

    </div>

</x-modal>