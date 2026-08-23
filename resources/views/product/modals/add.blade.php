{{-- Add Product Modal --}}
<div
    id="productModal"
    class="{{ $errors->any() ? '' : 'hidden' }}
           fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>
    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Add Product
                </h3>

                <p class="text-xs text-gray-500">
                    Add a new product
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('productModal').classList.remove('hidden'); document.getElementById('productModal').classList.add('flex')"
                class="text-gray-400 hover:text-gray-600 text-2xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form action="{{ route('product.store') }}" method="POST">

            @csrf

            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700
                            px-4 py-3 rounded-lg text-sm">

                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <div class="px-5 py-4 space-y-3">

                {{-- Name + SKU --}}
                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Product name"
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            SKU
                        </label>

                        <input
                            type="text"
                            name="sku"
                            value="{{ old('sku') }}"
                            required
                            placeholder="SKU"
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >
                    </div>

                </div>


                {{-- Category + Price + Stock --}}
                <div class="grid grid-cols-3 gap-3">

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
                            <option value="">Select</option>

                            @foreach ($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>
                    </div>


                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Price
                        </label>

                        <input
                            type="number"
                            name="price"
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            required
                            placeholder="0.00"
                            class="w-full rounded-lg border-gray-300 text-sm
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >
                    </div>


                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700">
                            Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            required
                            placeholder="0"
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
                        value="{{ old('image') }}"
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
                    >{{ old('description') }}</textarea>

                </div>

            </div>


            {{-- Footer --}}
            <div class="flex justify-end gap-2 px-5 py-3 border-t">

                <button
                    type="button"
                    onclick="document.getElementById('productModal').classList.add('hidden')"
                    class="px-4 py-2 text-sm rounded-lg
                           bg-gray-100 hover:bg-gray-200 text-gray-700"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 text-sm rounded-lg
                           bg-primary-600 hover:bg-primary-700
                           text-white font-medium"
                >
                    Add Product
                </button>

            </div>

        </form>

    </div>
</div>