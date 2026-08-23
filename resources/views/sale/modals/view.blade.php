<x-modal name="view-sale" max-width="sm">

    <div class="relative w-full max-w-md max-h-full p-4">

        <x-form-loading show="loading"></x-form-loading>

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Sale Details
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


        {{-- Details --}}
        <div class="mt-5 space-y-4">

            <div>
                <p class="text-sm text-gray-500">
                    Product
                </p>

                <p class="font-medium text-gray-900">
                    <span x-text="data.product?.name ?? '—'"></span>
                </p>
            </div>


            <div>
                <p class="text-sm text-gray-500">
                    Quantity
                </p>

                <p class="font-medium text-gray-900">
                    <span x-text="data.quantity ?? '—'"></span>
                </p>
            </div>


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
                    :class="data.status === 'voided'
                        ? 'bg-red-100 text-red-700'
                        : 'bg-green-100 text-green-700'"
                    x-text="data.status === 'voided'
                        ? 'Voided'
                        : 'Completed'"
                ></span>
            </div>


            <div>
                <p class="text-sm text-gray-500">
                    Note
                </p>

                <p class="text-gray-900">
                    <span x-text="data.note ?? '—'"></span>
                </p>
            </div>


            <div>
                <p class="text-sm text-gray-500">
                    Date
                </p>

                <p class="text-gray-900">
                    <span x-text="data.created_at ?? '—'"></span>
                </p>
            </div>

        </div>


        {{-- Footer --}}
        <div class="mt-6 flex justify-end gap-3 border-t pt-4">

            {{-- Void Sale --}}
            <form
                x-show="data.status !== 'voided'"
                :action="`/sale/${data.id}/void`"
                method="POST"
                onsubmit="return confirm(
                    'Are you sure you want to void this sale? The sold quantity will be returned to stock.'
                )"
            >

                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg
                           bg-red-600 hover:bg-red-700
                           text-white font-medium"
                >
                    Void Sale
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