```blade
{{-- Add Sale Modal --}}
<div
    id="saleModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">

        {{-- =========================
            Header
        ========================== --}}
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


        {{-- =========================
            Validation Errors
        ========================== --}}
        @if ($errors->any())

            <div class="mx-5 mt-4 p-4 rounded-lg bg-red-50 text-red-700">

                <ul class="list-disc list-inside text-sm">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- =========================
            Form
        ========================== --}}
        <form
            action="{{ route('sale.store') }}"
            method="POST"
        >

            @csrf

            <div class="p-5 space-y-5">

                {{-- =========================
                    Product
                ========================== --}}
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
                                {{ old('product_id') == $product->id ? 'selected' : '' }}
                            >
                                {{ $product->name }}
                                — Stock: {{ $product->stock }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- =========================
                    Product Information
                ========================== --}}
                <div
                    id="saleProductInfo"
                    class="hidden rounded-lg bg-gray-50
                           border border-gray-200 p-4"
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


                {{-- =========================
                    Quantity
                ========================== --}}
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
                        value="{{ old('quantity') }}"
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


                {{-- =========================
                    Sale Summary
                ========================== --}}
                <div
                    class="rounded-lg border border-gray-200
                           bg-gray-50 p-4"
                >

                    {{-- Unit Price --}}
                    <div class="flex justify-between">

                        <span class="text-sm text-gray-500">
                            Unit Price
                        </span>

                        <span
                            id="saleSummaryPrice"
                            class="font-medium text-gray-900"
                        >
                            $0.00
                        </span>

                    </div>


                    {{-- Quantity --}}
                    <div class="flex justify-between mt-2">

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


                    {{-- Total --}}
                    <div
                        class="border-t border-gray-200
                               mt-3 pt-3
                               flex justify-between"
                    >

                        <span class="font-semibold text-gray-900">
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


                {{-- =========================
                    Note
                ========================== --}}
                <div>

                    <label
                        for="sale_note"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Note

                        <span class="text-gray-400">
                            (Optional)
                        </span>
                    </label>

                    <textarea
                        name="note"
                        id="sale_note"
                        rows="3"
                        placeholder="Enter a note..."
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >{{ old('note') }}</textarea>

                </div>

            </div>


            {{-- =========================
                Footer
            ========================== --}}
            <div
                class="flex justify-end gap-3
                       p-4 border-t"
            >

                {{-- Cancel --}}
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


                {{-- Add Sale --}}
                <button
                    type="submit"
                    id="createSaleButton"
                    disabled
                    class="px-5 py-2 rounded-lg
                           bg-indigo-600
                           hover:bg-indigo-700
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


{{-- =========================
    Sale Price & Quantity Calculation
========================== --}}
<script>

    document.addEventListener('DOMContentLoaded', function () {

        // =========================
        // Elements
        // =========================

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

        const summaryPrice =
            document.getElementById('saleSummaryPrice');

        const summaryQuantity =
            document.getElementById('saleSummaryQuantity');

        const summaryTotal =
            document.getElementById('saleSummaryTotal');

        const stockMessage =
            document.getElementById('saleStockMessage');

        const createSaleButton =
            document.getElementById('createSaleButton');


        // =========================
        // Update Sale Summary
        // =========================

        function updateSaleSummary() {

            const selectedOption =
                productSelect.options[
                    productSelect.selectedIndex
                ];


            // =========================
            // No Product Selected
            // =========================

            if (
                !selectedOption ||
                !selectedOption.value
            ) {

                productInfo.classList.add('hidden');

                displayUnitPrice.textContent =
                    '$0.00';

                displayStock.textContent =
                    '0';

                summaryPrice.textContent =
                    '$0.00';

                summaryQuantity.textContent =
                    '0';

                summaryTotal.textContent =
                    '$0.00';

                stockMessage.textContent =
                    '';

                createSaleButton.disabled =
                    true;

                return;
            }


            // =========================
            // Product Information
            // =========================

            const price =
                parseFloat(
                    selectedOption.dataset.price
                ) || 0;

            const stock =
                parseInt(
                    selectedOption.dataset.stock
                ) || 0;

            const quantity =
                parseInt(
                    quantityInput.value
                ) || 0;


            // =========================
            // Display Product Info
            // =========================

            productInfo.classList.remove(
                'hidden'
            );

            displayUnitPrice.textContent =
                '$' + price.toFixed(2);

            displayStock.textContent =
                stock;


            // =========================
            // Update Summary
            // =========================

            summaryPrice.textContent =
                '$' + price.toFixed(2);

            summaryQuantity.textContent =
                quantity;


            // =========================
            // Calculate Total
            // =========================

            const total =
                price * quantity;

            summaryTotal.textContent =
                '$' + total.toFixed(2);


            // =========================
            // Quantity Not Entered
            // =========================

            if (quantity <= 0) {

                stockMessage.textContent =
                    `Available stock: ${stock}`;

                stockMessage.className =
                    'mt-1 text-xs text-gray-500';

                createSaleButton.disabled =
                    true;

                return;
            }


            // =========================
            // Quantity Exceeds Stock
            // =========================

            if (quantity > stock) {

                stockMessage.textContent =
                    `Only ${stock} unit${stock === 1 ? '' : 's'} available.`;

                stockMessage.className =
                    'mt-1 text-xs text-red-600';

                createSaleButton.disabled =
                    true;

                return;
            }


            // =========================
            // Valid Quantity
            // =========================

            const remaining =
                stock - quantity;

            stockMessage.textContent =
                `${remaining} unit${remaining === 1 ? '' : 's'} remaining after this sale.`;

            stockMessage.className =
                'mt-1 text-xs text-green-600';

            createSaleButton.disabled =
                false;
        }


        // =========================
        // Product Changed
        // =========================

        productSelect.addEventListener(
            'change',
            updateSaleSummary
        );


        // =========================
        // Quantity Changed
        // =========================

        quantityInput.addEventListener(
            'input',
            updateSaleSummary
        );


        // =========================
        // Initial Calculation
        // =========================

        updateSaleSummary();

    });

</script>