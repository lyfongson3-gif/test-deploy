<x-modal name="view-stock-adjustment" max-width="sm">

    <div class="relative w-full p-4">

        <x-form-loading show="loading"></x-form-loading>

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Stock Adjustment Details
                </h3>
            </div>

            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="text-gray-400 hover:text-gray-600 text-xl"
            >
                &times;
            </button>

        </div>


        {{-- Details --}}
        <div class="mt-5 space-y-4">

            {{-- Product --}}
            <div>
                <p class="text-sm text-gray-500">
                    Product
                </p>

                <p class="font-medium text-gray-900">
                    <span x-text="data.product?.name ?? '—'"></span>
                </p>
            </div>


            {{-- Adjustment Type --}}
            <div>
                <p class="text-sm text-gray-500">
                    Adjustment Type
                </p>

                <span
                    x-show="data.type === 'increase'"
                    class="inline-flex items-center px-2.5 py-1 mt-1
                           rounded-full text-xs font-medium
                           bg-green-100 text-green-700"
                >
                    Increase
                </span>

                <span
                    x-show="data.type === 'decrease'"
                    class="inline-flex items-center px-2.5 py-1 mt-1
                           rounded-full text-xs font-medium
                           bg-red-100 text-red-700"
                >
                    Decrease
                </span>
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


            {{-- Reason --}}
            <div>
                <p class="text-sm text-gray-500">
                    Reason
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.reason ?? '—'"
                ></p>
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
        <div class="mt-6 flex justify-end border-t pt-4">

            <x-secondary-button
                x-on:click="$dispatch('close')"
            >
                Close
            </x-secondary-button>

        </div>

    </div>

</x-modal>