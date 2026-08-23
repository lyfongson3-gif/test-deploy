{{-- View Product Modal --}}

<div
    id="viewProductModal{{ $product->id }}"
    class="hidden fixed inset-0 z-50 flex items-center justify-center
           bg-black/50 px-4"
>
    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Product Details
                </h3>

                <p class="text-xs text-gray-500">
                    View product information
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('viewProductModal{{ $product->id }}').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-2xl leading-none"
            >
                &times;
            </button>

        </div>


        {{-- Content --}}
        <div class="px-5 py-4 space-y-3">

            {{-- Product Name + SKU --}}
            <div class="grid grid-cols-2 gap-3">

                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        Product Name
                    </label>

                    <div class="w-full rounded-lg border border-gray-300
                                bg-gray-50 px-3 py-2 text-sm text-gray-900">
                        {{ $product->name }}
                    </div>
                </div>

                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        SKU
                    </label>

                    <div class="w-full rounded-lg border border-gray-300
                                bg-gray-50 px-3 py-2 text-sm text-gray-900">
                        {{ $product->sku }}
                    </div>
                </div>

            </div>


            {{-- Category + Price + Stock --}}
            <div class="grid grid-cols-3 gap-3">

                {{-- Category --}}
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        Category
                    </label>

                    <div class="w-full rounded-lg border border-gray-300
                                bg-gray-50 px-3 py-2 text-sm text-gray-900">
                        {{ $product->category?->name ?? 'No Category' }}
                    </div>
                </div>


                {{-- Price --}}
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        Price
                    </label>

                    <div class="w-full rounded-lg border border-gray-300
                                bg-gray-50 px-3 py-2 text-sm text-gray-900">
                        ${{ number_format($product->price, 2) }}
                    </div>
                </div>


                {{-- Stock --}}
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        Stock
                    </label>

                    <div class="w-full rounded-lg border border-gray-300
                                bg-gray-50 px-3 py-2 text-sm">

                        @if ($product->stock > 10)

                            <span class="text-green-600 font-medium">
                                {{ $product->stock }}
                            </span>

                        @elseif ($product->stock > 0)

                            <span class="text-yellow-600 font-medium">
                                {{ $product->stock }}
                            </span>

                        @else

                            <span class="text-red-600 font-medium">
                                Out of stock
                            </span>

                        @endif

                    </div>
                </div>

            </div>


            {{-- Image --}}
            <div>

                <label class="block mb-1 text-xs font-medium text-gray-700">
                    Product Image
                </label>

                @if ($product->image)

                    <div class="flex justify-center">

                        <img
                            src="{{ $product->image }}"
                            alt="{{ $product->name }}"
                            class="w-16 h-16 object-cover rounded-lg border border-gray-200"
                        >

                    </div>

                @else

                    <div class="w-24 h-24 mx-auto flex items-center justify-center
                                rounded-lg bg-gray-100 border border-gray-200">

                        <span class="text-xs text-gray-400">
                            No image
                        </span>

                    </div>

                @endif

            </div>


            {{-- Description --}}
            <div>

                <label class="block mb-1 text-xs font-medium text-gray-700">
                    Description
                </label>

                <div class="w-full min-h-[60px] rounded-lg
                            border border-gray-300 bg-gray-50
                            px-3 py-2 text-sm text-gray-700">
                    {{ $product->description ?: 'No description available.' }}
                </div>

            </div>

        </div>


        {{-- Footer --}}
        <div class="flex justify-end gap-2 px-5 py-3 border-t">

            <button
                type="button"
                onclick="document.getElementById('viewProductModal{{ $product->id }}').classList.add('hidden')"
                class="px-4 py-2 text-sm rounded-lg
                       bg-gray-100 hover:bg-gray-200
                       text-gray-700"
            >
                Close
            </button>

        </div>

    </div>
</div>