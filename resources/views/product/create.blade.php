<x-app-layout>

<x-slot name="header">
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Product
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Create a new product
        </p>
    </div>
</x-slot>

<div class="py-6">

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm sm:rounded-lg">

            <div class="p-6">

                {{-- Validation errors --}}
                @if ($errors->any())

                    <div class="mb-6 bg-red-100 border border-red-200
                                text-red-700 px-4 py-3 rounded-lg">

                        <ul class="list-disc list-inside">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif


                <form
                    action="{{ route('product.store') }}"
                    method="POST"
                >

                    @csrf


                    {{-- Product Name --}}
                    <div class="mb-5">

                        <label
                            for="name"
                            class="block mb-2 text-sm font-medium text-gray-700"
                        >
                            Product Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            class="w-full rounded-lg border-gray-300
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                            placeholder="Enter product name"
                        >

                    </div>


                    {{-- SKU --}}
                    <div class="mb-5">

                        <label
                            for="sku"
                            class="block mb-2 text-sm font-medium text-gray-700"
                        >
                            SKU
                        </label>

                        <input
                            type="text"
                            id="sku"
                            name="sku"
                            value="{{ old('sku') }}"
                            required
                            class="w-full rounded-lg border-gray-300
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                            placeholder="e.g. PROD-001"
                        >

                    </div>


                    {{-- Category --}}
                    <div class="mb-5">

                        <label
                            for="category_id"
                            class="block mb-2 text-sm font-medium text-gray-700"
                        >
                            Category
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            required
                            class="w-full rounded-lg border-gray-300
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                        >

                            <option value="">
                                Select Category
                            </option>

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


                    {{-- Price + Stock --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                        <div>

                            <label
                                for="price"
                                class="block mb-2 text-sm font-medium text-gray-700"
                            >
                                Price
                            </label>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                value="{{ old('price') }}"
                                step="0.01"
                                min="0"
                                required
                                class="w-full rounded-lg border-gray-300
                                       focus:border-primary-500
                                       focus:ring-primary-500"
                                placeholder="0.00"
                            >

                        </div>


                        <div>

                            <label
                                for="stock"
                                class="block mb-2 text-sm font-medium text-gray-700"
                            >
                                Stock
                            </label>

                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                value="{{ old('stock', 0) }}"
                                min="0"
                                required
                                class="w-full rounded-lg border-gray-300
                                       focus:border-primary-500
                                       focus:ring-primary-500"
                                placeholder="0"
                            >

                        </div>

                    </div>


                    {{-- Description --}}
                    <div class="mb-6">

                        <label
                            for="description"
                            class="block mb-2 text-sm font-medium text-gray-700"
                        >
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="w-full rounded-lg border-gray-300
                                   focus:border-primary-500
                                   focus:ring-primary-500"
                            placeholder="Enter product description"
                        >{{ old('description') }}</textarea>

                    </div>


                    {{-- Buttons --}}
                    <div class="flex items-center justify-end gap-3">

                        <a
                            href="{{ route('product.index') }}"
                            class="px-4 py-2 rounded-lg
                                   text-gray-700 bg-gray-100
                                   hover:bg-gray-200"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg
                                   bg-primary-600
                                   hover:bg-primary-700
                                   text-white font-medium"
                        >
                            Add Product
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
</x-app-layout>
