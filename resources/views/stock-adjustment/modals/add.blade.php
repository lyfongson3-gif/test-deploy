<x-modal name="add-stock-adjustment" max-width="md">

    <div class="relative w-full p-4">

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Add Stock Adjustment
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Adjust the current product stock
                </p>
            </div>

            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="text-gray-400 hover:text-gray-600 text-xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            action="{{ route('stock-adjustment.store') }}"
            method="POST"
        >

            @csrf

            <div class="mt-5 space-y-4">

                {{-- Product --}}
                <div>

                    <label
                        for="product_id"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Product
                    </label>

                    <select
                        name="product_id"
                        id="product_id"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                        <option value="">
                            Select product
                        </option>

                        @foreach ($products as $product)

                            <option value="{{ $product->id }}">
                                {{ $product->name }}
                                — Stock: {{ $product->stock }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Adjustment Type --}}
                <div>

                    <label
                        for="type"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Adjustment Type
                    </label>

                    <select
                        name="type"
                        id="type"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                        <option value="">
                            Select adjustment type
                        </option>

                        <option value="increase">
                            Increase Stock
                        </option>

                        <option value="decrease">
                            Decrease Stock
                        </option>

                    </select>

                </div>


                {{-- Quantity --}}
                <div>

                    <label
                        for="quantity"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Quantity
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="1"
                        required
                        placeholder="Enter adjustment quantity"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Reason --}}
                <div>

                    <label
                        for="reason"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Reason
                    </label>

                    <input
                        type="text"
                        name="reason"
                        id="reason"
                        required
                        placeholder="e.g. Damaged, Missing, Stock Count"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Note --}}
                <div>

                    <label
                        for="note"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Note
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <textarea
                        name="note"
                        id="note"
                        rows="3"
                        placeholder="Enter additional information..."
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    ></textarea>

                </div>

            </div>


            {{-- Footer --}}
            <div class="mt-6 flex justify-end gap-3 border-t pt-4">

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-4 py-2 rounded-lg
                           bg-gray-100 hover:bg-gray-200
                           text-gray-700"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg
                           bg-primary-600 hover:bg-primary-700
                           text-white font-medium"
                >
                    Save Adjustment
                </button>

            </div>

        </form>

    </div>

</x-modal>