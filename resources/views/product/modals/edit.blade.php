{{-- Edit Product Modal --}}

<div
    id="editProductModal{{ $product->id }}"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
>
    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Edit Product
                </h3>

                <p class="text-xs text-gray-500">
                    Update product information
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('editProductModal{{ $product->id }}').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-2xl leading-none"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            action="{{ route('product.update', $product->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="px-5 py-4 space-y-3">

                {{-- Name + SKU --}}
                <div class="grid grid-cols-2 gap-3">

                    {{-- Product Name --}}
                    <div>

                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ $product->name }}"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >

                    </div>


                    {{-- SKU --}}
                    <div>

                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            SKU
                        </label>

                        <input
                            type="text"
                            name="sku"
                            value="{{ $product->sku }}"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >

                    </div>

                </div>


                {{-- Category + Price + Stock --}}
                <div class="grid grid-cols-3 gap-3">

                    {{-- Category --}}
                    <div>

                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Category
                        </label>

                        <select
                            name="category_id"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >

                            <option value="">
                                Select
                            </option>

                            @foreach ($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Price --}}
                    <div>

                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Price
                        </label>

                        <input
                            type="number"
                            name="price"
                            value="{{ $product->price }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >

                    </div>


                    {{-- Stock --}}
                    <div>

                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            value="{{ $product->stock }}"
                            min="0"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >

                    </div>

                </div>


                {{-- Image --}}
                <div>

                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        Image
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <input
                        type="text"
                        name="image"
                        value="{{ $product->image }}"
                        placeholder="Image URL or path"
                        class="w-full rounded-lg border-gray-300 text-sm
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Description --}}
                <div>

                    <label class="block mb-1 text-xs font-medium text-gray-700">
                        Description
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <textarea
                        name="description"
                        rows="2"
                        placeholder="Product description..."
                        class="w-full rounded-lg border-gray-300 text-sm
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >{{ $product->description }}</textarea>

                </div>

            </div>


            {{-- Footer --}}
            <div class="flex justify-end gap-2 px-5 py-3 border-t">

                {{-- Cancel --}}
                <button
                    type="button"
                    onclick="document.getElementById('editProductModal{{ $product->id }}').classList.add('hidden')"
                    class="px-4 py-2 text-sm rounded-lg
                           bg-gray-100 hover:bg-gray-200
                           text-gray-700"
                >
                    Cancel
                </button>


                {{-- Update --}}
                <button
                    type="submit"
                    class="px-4 py-2 text-sm rounded-lg
                           bg-primary-600 hover:bg-primary-700
                           text-white font-medium"
                >
                    Update Product
                </button>

            </div>

        </form>

    </div>
</div>