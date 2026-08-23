<x-app-layout>

<div class="py-6">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Products
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Manage your products
            </p>
        </div>

        <button
            type="button"
            onclick="document.getElementById('productModal').classList.remove('hidden')"
            class="px-4 py-2 rounded-lg
                bg-primary-600
                hover:bg-primary-700
                text-white font-medium"
        >
            + Add Product
        </button>

    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Success message --}}
        @if (session('success'))

            <div class="mb-6 bg-green-100 border border-green-200
                        text-green-700 px-4 py-3 rounded-lg">

                {{ session('success') }}

            </div>

        @endif

        {{-- Search and Filters --}}

    <div class="bg-white shadow-sm sm:rounded-lg mb-6">

        <div class="p-6">

            <form
                method="GET"
                action="{{ route('product.index') }}"
                class="grid grid-cols-1 md:grid-cols-4 gap-4"
            >

                {{-- Search --}}
                <div class="md:col-span-2">

                    <label
                        for="search"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Search
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search product name or SKU..."
                        class="w-full rounded-lg border-gray-300
                            focus:border-primary-500
                            focus:ring-primary-500"
                    >

                </div>


                {{-- Category --}}
                <div>

                    <label
                        for="category_id"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Category
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        class="w-full rounded-lg border-gray-300
                            focus:border-primary-500
                            focus:ring-primary-500"
                    >

                        <option value="">
                            All Categories
                        </option>

                        @foreach ($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Stock Status --}}
                <div>

                    <label
                        for="stock_status"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Stock Status
                    </label>

                    <select
                        id="stock_status"
                        name="stock_status"
                        class="w-full rounded-lg border-gray-300
                            focus:border-primary-500
                            focus:ring-primary-500"
                    >

                        <option value="">
                            All Stock
                        </option>

                        <option
                            value="in"
                            {{ request('stock_status') === 'in' ? 'selected' : '' }}
                        >
                            In Stock
                        </option>

                        <option
                            value="low"
                            {{ request('stock_status') === 'low' ? 'selected' : '' }}
                        >
                            Low Stock
                        </option>

                        <option
                            value="out"
                            {{ request('stock_status') === 'out' ? 'selected' : '' }}
                        >
                            Out of Stock
                        </option>

                    </select>

                </div>


                {{-- Buttons --}}
                <div class="md:col-span-4 flex gap-3">

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg
                            bg-primary-600
                            hover:bg-primary-700
                            text-white font-medium"
                    >
                        Search
                    </button>

                    <a
                        href="{{ route('product.index') }}"
                        class="px-4 py-2 rounded-lg
                            bg-gray-100
                            hover:bg-gray-200
                            text-gray-700"
                    >
                        Clear
                    </a>

                </div>

            </form>

    </div>


        {{-- Products table --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

            <div class="p-6">

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead>

                            <tr class="border-b border-gray-200">

                                <th class="px-4 py-3 font-semibold text-gray-600">
                                    Product
                                </th>

                                <th class="px-4 py-3 font-semibold text-gray-600">
                                    SKU
                                </th>

                                <th class="px-4 py-3 font-semibold text-gray-600">
                                    Category
                                </th>

                                <th class="px-4 py-3 font-semibold text-gray-600">
                                    Price
                                </th>

                                <th class="px-4 py-3 font-semibold text-gray-600">
                                    Stock
                                </th>

                                <th class="px-4 py-3 font-semibold text-gray-600 text-right">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($products as $product)

                                <tr class="border-b border-gray-100 hover:bg-gray-50">

                                    {{-- Product name --}}
                                    <td class="px-4 py-4">

                                        <div class="font-medium text-gray-900">
                                            {{ $product->name }}
                                        </div>

                                        @if ($product->description)

                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ Str::limit($product->description, 50) }}
                                            </div>

                                        @endif

                                    </td>


                                    {{-- SKU --}}
                                    <td class="px-4 py-4 text-gray-600">
                                        {{ $product->sku }}
                                    </td>


                                    {{-- Category --}}
                                    <td class="px-4 py-4">

                                        @if ($product->category)

                                            <span class="px-2.5 py-1 rounded-full
                                                         text-xs font-medium
                                                         bg-indigo-100 text-indigo-700">

                                                {{ $product->category->name }}

                                            </span>

                                        @else

                                            <span class="text-gray-400">
                                                No Category
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Price --}}
                                    <td class="px-4 py-4 font-medium text-gray-900">

                                        ${{ number_format($product->price, 2) }}

                                    </td>


                                    {{-- Stock --}}
                                    <td class="px-4 py-4">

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

                                    </td>


                                    {{-- Actions --}}
                                    <td class="px-4 py-4">

                                        <div class="flex justify-end items-center gap-3">

                                            {{-- View --}}
                                            <button
                                                type="button"
                                                onclick="document.getElementById('viewProductModal{{ $product->id }}').classList.remove('hidden')"
                                                class="text-gray-600 hover:text-gray-900"
                                            >
                                                View
                                            </button>


                                            {{-- Edit --}}
                                            <button
                                                type="button"
                                                onclick="openEditProduct({{ $product->id }})"
                                                class="text-indigo-600 hover:text-indigo-800"
                                            >
                                                Edit
                                            </button>


                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('product.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this product?');"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-red-600 hover:text-red-800"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="6"
                                        class="px-4 py-12 text-center"
                                    >

                                        <div class="text-gray-400 text-lg">
                                            No products found
                                        </div>

                                        <p class="text-gray-500 text-sm mt-2">
                                            Start by adding your first product.
                                        </p>

                                        <a
                                            href="{{ route('product.create') }}"
                                            class="inline-block mt-4
                                                   bg-indigo-600
                                                   hover:bg-indigo-700
                                                   text-white
                                                   px-4 py-2
                                                   rounded-lg
                                                   text-sm"
                                        >
                                            Add Product
                                        </a>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if ($products->hasPages())

                    <div class="mt-6">

                        {{ $products->links() }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

{{-- ====================================================== --}}
{{-- MODALS                                                 --}}
{{-- ====================================================== --}}

{{-- Add Product --}}
@include('product.modals.add', [
    'categories' => $categories
])


{{-- View Product Modals --}}
@foreach ($products as $product)

    @include('product.modals.view', [
        'product' => $product
    ])

@endforeach

{{-- Edit Product Modals --}}
@foreach ($products as $product)

    @include('product.modals.edit', [
        'product' => $product,
        'categories' => $categories
    ])

@endforeach

<script>

    function openViewProduct(id) {

        const modal = document.getElementById(
            'viewProductModal' + id
        );

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    function closeViewProduct(id) {
        document
            .getElementById('viewProductModal' + id)
            .classList.add('hidden');
    }


    function openEditProduct(id) {

        const modal = document.getElementById(
            'editProductModal' + id
        );

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    function closeEditProduct(id) {

        const modal = document.getElementById(
            'editProductModal' + id
        );

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }


    function closeProductModal() {

        const modal = document.getElementById('productModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

</script>

</x-app-layout> 