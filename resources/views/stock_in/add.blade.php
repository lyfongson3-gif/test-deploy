{{-- Stock In Modal --}}

<div
    id="stockInModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Add Stock
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Add new inventory stock
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('stockInModal').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-2xl"
            >
                &times;
            </button>
        </div>

        {{-- Form --}}
        <form action="{{ route('stock-in.store') }}" method="POST">
            @csrf

            <div class="p-5 space-y-4">

                {{-- Product --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Product
                    </label>

                    <select
                        name="product_id"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >
                        <option value="">Select Product</option>

                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }}
                                — Stock: {{ $product->stock }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Quantity
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        min="1"
                        required
                        placeholder="Enter quantity"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >
                </div>

                {{-- Unit Cost --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Unit Cost
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <input
                        type="number"
                        name="unit_cost"
                        min="0"
                        step="0.01"
                        placeholder="0.00"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >
                </div>

                {{-- Note --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Note
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <textarea
                        name="note"
                        rows="2"
                        placeholder="Enter a note..."
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    ></textarea>
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 p-4 border-t">

                <button
                    type="button"
                    onclick="document.getElementById('stockInModal').classList.add('hidden')"
                    class="px-4 py-2 rounded-lg bg-gray-100
                           hover:bg-gray-200 text-gray-700"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-primary-600
                           hover:bg-primary-700 text-white font-medium"
                >
                    Add Stock
                </button>

            </div>

        </form>
    </div>
</div>