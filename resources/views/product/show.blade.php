<x-app-layout>

<x-slot name="header">
    <div class="flex items-center justify-between">

        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Product Details
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                View product information
            </p>
        </div>

        <a
            href="{{ route('product.edit', $product->id) }}"
            class="px-4 py-2 rounded-lg bg-primary-600
                   hover:bg-primary-700 text-white font-medium"
        >
            Edit Product
        </a>

    </div>
</x-slot>


<div class="py-6">

    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-sm sm:rounded-lg">

            <div class="p-6">

                {{-- Product Header --}}
                <div class="flex items-center gap-4 pb-6
                            border-b border-gray-200">

                    <div class="flex items-center justify-center
                                w-16 h-16 rounded-xl
                                bg-primary-100">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-8 h-8 text-primary-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m-8-4l8 4m0 0v10"
                            />
                        </svg>

                    </div>

                    <div>

                        <h1 class="text-2xl font-bold text-gray-900">
                            {{ $product->name }}
                        </h1>

                        <p class="text-gray-500">
                            SKU: {{ $product->sku }}
                        </p>

                    </div>

                </div>


                {{-- Product Information --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                    {{-- Category --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Category
                        </p>

                        <p class="mt-1 font-medium text-gray-900">

                            @if ($product->category)

                                {{ $product->category->name }}

                            @else

                                <span class="text-gray-400">
                                    No Category
                                </span>

                            @endif

                        </p>

                    </div>


                    {{-- Price --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Price
                        </p>

                        <p class="mt-1 text-xl font-semibold text-gray-900">
                            ${{ number_format($product->price, 2) }}
                        </p>

                    </div>


                    {{-- Stock --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Current Stock
                        </p>

                        <p class="mt-1 text-xl font-semibold">

                            @if ($product->stock > 10)

                                <span class="text-green-600">
                                    {{ $product->stock }}
                                </span>

                            @elseif ($product->stock > 0)

                                <span class="text-yellow-600">
                                    {{ $product->stock }}
                                </span>

                            @else

                                <span class="text-red-600">
                                    Out of stock
                                </span>

                            @endif

                        </p>

                    </div>


                    {{-- Status --}}
                    <div>

                        <p class="text-sm text-gray-500">
                            Stock Status
                        </p>

                        <p class="mt-1">

                            @if ($product->stock > 10)

                                <span class="inline-flex px-3 py-1
                                             rounded-full text-sm
                                             bg-green-100 text-green-700">
                                    In Stock
                                </span>

                            @elseif ($product->stock > 0)

                                <span class="inline-flex px-3 py-1
                                             rounded-full text-sm
                                             bg-yellow-100 text-yellow-700">
                                    Low Stock
                                </span>

                            @else

                                <span class="inline-flex px-3 py-1
                                             rounded-full text-sm
                                             bg-red-100 text-red-700">
                                    Out of Stock
                                </span>

                            @endif

                        </p>

                    </div>

                </div>


                {{-- Description --}}
                <div class="mt-8 pt-6 border-t border-gray-200">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Description
                    </h3>

                    <p class="mt-2 text-gray-600">

                        @if ($product->description)

                            {{ $product->description }}

                        @else

                            No description available.

                        @endif

                    </p>

                </div>


                {{-- Actions --}}
                <div class="flex justify-between items-center
                            mt-8 pt-6 border-t border-gray-200">

                    <a
                        href="{{ route('product.index') }}"
                        class="px-4 py-2 rounded-lg
                               bg-gray-100 text-gray-700
                               hover:bg-gray-200"
                    >
                        ← Back to Products
                    </a>

                    <form
                        action="{{ route('product.destroy', $product->id) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this product?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg
                                   bg-red-600 hover:bg-red-700
                                   text-white font-medium"
                        >
                            Delete Product
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>