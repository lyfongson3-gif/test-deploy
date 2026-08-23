{{-- Add Sale Modal --}}
<div
    id="saleModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Add Sale
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Record a new sale
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('saleModal').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-2xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            action="{{ route('sale.store') }}"
            method="POST"
        >

            @csrf

            <div class="p-5 space-y-4">

                {{-- Product --}}
                <div>

                    <label
                        for="sale_product_id"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Product
                    </label>

                    <select
                        name="product_id"
                        id="sale_product_id"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                        <option value="">
                            Select Product
                        </option>

                        @foreach ($products as $product)

                            <option
                                value="{{ $product->id }}"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock }}"
                            >
                                {{ $product->name }}
                                — Stock: {{ $product->stock }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Product Information --}}
                <div
                    id="saleProductInfo"
                    class="hidden rounded-lg bg-gray-50 border border-gray-200 p-4"
                >

                    <div class="grid grid-cols-2 gap-4">

                        {{-- Unit Price --}}
                        <div>

                            <p class="text-xs text-gray-500">
                                Unit Price
                            </p>

                            <p
                                id="saleDisplayUnitPrice"
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                $0.00
                            </p>

                        </div>


                        {{-- Available Stock --}}
                        <div>

                            <p class="text-xs text-gray-500">
                                Available Stock
                            </p>

                            <p
                                id="saleDisplayStock"
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                0
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Quantity --}}
                <div>

                    <label
                        for="sale_quantity"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Quantity
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        id="sale_quantity"
                        min="1"
                        required
                        placeholder="Enter quantity"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                    <p
                        id="saleStockMessage"
                        class="mt-1 text-xs"
                    ></p>

                </div>


                {{-- Sale Summary --}}
                <div class="rounded-lg border border-gray-200 bg-white p-4">

                    <div class="flex items-center justify-between">

                        <span class="text-sm text-gray-500">
                            Unit Price
                        </span>

                        <span
                            id="saleSummaryUnitPrice"
                            class="font-medium text-gray-900"
                        >
                            $0.00
                        </span>

                    </div>


                    <div class="flex items-center justify-between mt-2">

                        <span class="text-sm text-gray-500">
                            Quantity
                        </span>

                        <span
                            id="saleSummaryQuantity"
                            class="font-medium text-gray-900"
                        >
                            0
                        </span>

                    </div>


                    <div
                        class="border-t border-gray-200 mt-3 pt-3
                               flex items-center justify-between"
                    >

                        <span class="text-base font-semibold text-gray-900">
                            Total
                        </span>

                        <span
                            id="saleSummaryTotal"
                            class="text-xl font-bold text-indigo-600"
                        >
                            $0.00
                        </span>

                    </div>

                </div>


                {{-- Note --}}
                <div>

                    <label
                        for="sale_note"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Note
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <textarea
                        name="note"
                        id="sale_note"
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
                    onclick="document.getElementById('saleModal').classList.add('hidden')"
                    class="px-4 py-2 rounded-lg
                           bg-gray-100
                           hover:bg-gray-200
                           text-gray-700"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    id="createSaleButton"
                    disabled
                    class="px-5 py-2 rounded-lg
                           bg-primary-600
                           hover:bg-primary-700
                           text-white font-medium
                           disabled:opacity-50
                           disabled:cursor-not-allowed"
                >
                    Add Sale
                </button>

            </div>

        </form>

    </div>

</div>


{{-- Sale Price & Quantity Calculation --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const productSelect =
            document.getElementById('sale_product_id');

        const quantityInput =
            document.getElementById('sale_quantity');

        const productInfo =
            document.getElementById('saleProductInfo');

        const displayUnitPrice =
            document.getElementById('saleDisplayUnitPrice');

        const displayStock =
            document.getElementById('saleDisplayStock');

        const summaryUnitPrice =
            document.getElementById('saleSummaryUnitPrice');

        const summaryQuantity =
            document.getElementById('saleSummaryQuantity');

        const summaryTotal =
            document.getElementById('saleSummaryTotal');

        const stockMessage =
            document.getElementById('saleStockMessage');

        const createSaleButton =
            document.getElementById('createSaleButton');


        function updateSaleSummary() {

            const selectedOption =
                productSelect.options[
                    productSelect.selectedIndex
                ];


            // No product selected
            if (!selectedOption || !selectedOption.value) {

                productInfo.classList.add('hidden');

                displayUnitPrice.textContent = '$0.00';
                displayStock.textContent = '0';

                summaryUnitPrice.textContent = '$0.00';
                summaryQuantity.textContent = '0';
                summaryTotal.textContent = '$0.00';

                stockMessage.textContent = '';

                createSaleButton.disabled = true;

                return;
            }


            // Product information
            const price =
                parseFloat(selectedOption.dataset.price) || 0;

            const stock =
                parseInt(selectedOption.dataset.stock) || 0;

            const quantity =
                parseInt(quantityInput.value) || 0;


            // Show product information
            productInfo.classList.remove('hidden');

            displayUnitPrice.textContent =
                '$' + price.toFixed(2);

            displayStock.textContent =
                stock;


            // Summary
            summaryUnitPrice.textContent =
                '$' + price.toFixed(2);

            summaryQuantity.textContent =
                quantity;


            // Calculate total
            const total =
                price * quantity;

            summaryTotal.textContent =
                '$' + total.toFixed(2);


            // Quantity not entered
            if (quantity <= 0) {

                stockMessage.textContent =
                    `Available stock: ${stock}`;

                stockMessage.className =
                    'mt-1 text-xs text-gray-500';

                createSaleButton.disabled = true;

                return;
            }


            // Quantity exceeds stock
            if (quantity > stock) {

                stockMessage.textContent =
                    `Only ${stock} unit${stock === 1 ? '' : 's'} available.`;

                stockMessage.className =
                    'mt-1 text-xs text-red-600';

                createSaleButton.disabled = true;

                return;
            }


            // Valid quantity
            const remaining =
                stock - quantity;

            stockMessage.textContent =
                `${remaining} unit${remaining === 1 ? '' : 's'} remaining after this sale.`;

            stockMessage.className =
                'mt-1 text-xs text-green-600';

            createSaleButton.disabled = false;
        }


        productSelect.addEventListener(
            'change',
            updateSaleSummary
        );

        quantityInput.addEventListener(
            'input',
            updateSaleSummary
        );


        // Initial calculation
        updateSaleSummary();

    });
</script>