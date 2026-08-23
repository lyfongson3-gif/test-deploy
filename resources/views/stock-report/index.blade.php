<x-app-layout>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h2 class="text-xl font-semibold text-gray-900">
                Stock Report
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Overview of current inventory stock
            </p>
        </div>

    </div>


    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Total Products --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">

            <p class="text-sm text-gray-500">
                Total Products
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-900">
                {{ $totalProducts }}
            </p>

        </div>


        {{-- Total Stock --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">

            <p class="text-sm text-gray-500">
                Total Stock Units
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-900">
                {{ $totalStock }}
            </p>

        </div>


        {{-- Low Stock --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">

            <p class="text-sm text-gray-500">
                Low Stock
            </p>

            <p class="mt-2 text-2xl font-semibold text-yellow-600">
                {{ $lowStock }}
            </p>

        </div>


        {{-- Out of Stock --}}
        <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">

            <p class="text-sm text-gray-500">
                Out of Stock
            </p>

            <p class="mt-2 text-2xl font-semibold text-red-600">
                {{ $outOfStock }}
            </p>

        </div>

    </div>


    {{-- Search & Filter --}}
    <div class="flex flex-col sm:flex-row gap-3 mb-6">

        {{-- Search --}}
        <form
            method="GET"
            action="{{ route('stock-report.index') }}"
            class="max-w-md w-full"
        >

            <div class="relative">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="block w-full p-3 ps-4 pe-20 bg-white border border-gray-300
                           text-gray-900 text-sm rounded-lg
                           focus:border-primary-500 focus:ring-primary-500"
                    placeholder="Search product or SKU..."
                >

                <button
                    type="submit"
                    class="absolute end-1.5 bottom-1.5
                           text-white bg-primary-600 hover:bg-primary-700
                           font-medium rounded-lg text-xs px-3 py-1.5"
                >
                    Search
                </button>

            </div>

        </form>


        {{-- Status Filter --}}
        <form
            method="GET"
            action="{{ route('stock-report.index') }}"
        >

            <input
                type="hidden"
                name="search"
                value="{{ request('search') }}"
            >

            <select
                name="status"
                onchange="this.form.submit()"
                class="p-3 bg-white border border-gray-300
                       text-gray-700 text-sm rounded-lg
                       focus:border-primary-500 focus:ring-primary-500"
            >

                <option value="">
                    All Stock
                </option>

                <option
                    value="in_stock"
                    {{ request('status') === 'in_stock' ? 'selected' : '' }}
                >
                    In Stock
                </option>

                <option
                    value="low_stock"
                    {{ request('status') === 'low_stock' ? 'selected' : '' }}
                >
                    Low Stock
                </option>

                <option
                    value="out_of_stock"
                    {{ request('status') === 'out_of_stock' ? 'selected' : '' }}
                >
                    Out of Stock
                </option>

            </select>

        </form>

    </div>


    {{-- Stock Table --}}
    <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-sm text-gray-700 bg-gray-50 border-b">

                <tr>

                    <th class="px-6 py-3">
                        #
                    </th>

                    <th class="px-6 py-3">
                        Product
                    </th>

                    <th class="px-6 py-3">
                        SKU
                    </th>

                    <th class="px-6 py-3">
                        Category
                    </th>

                    <th class="px-6 py-3">
                        Price
                    </th>

                    <th class="px-6 py-3">
                        Current Stock
                    </th>

                    <th class="px-6 py-3">
                        Status
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse ($products as $product)

                    <tr class="border-b hover:bg-gray-50">

                        {{-- ID --}}
                        <td class="px-6 py-4">
                            {{ $product->id }}
                        </td>


                        {{-- Product --}}
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $product->name }}
                        </td>


                        {{-- SKU --}}
                        <td class="px-6 py-4">
                            {{ $product->sku }}
                        </td>


                        {{-- Category --}}
                        <td class="px-6 py-4">
                            {{ $product->category->name ?? '—' }}
                        </td>


                        {{-- Price --}}
                        <td class="px-6 py-4">
                            ${{ number_format($product->price, 2) }}
                        </td>


                        {{-- Current Stock --}}
                        <td class="px-6 py-4 font-medium">
                            {{ $product->stock }}
                        </td>


                        {{-- Status --}}
                        <td class="px-6 py-4">

                            @if ($product->stock <= 0)

                                <span
                                    class="inline-flex items-center px-2.5 py-1
                                           rounded-full text-xs font-medium
                                           bg-red-100 text-red-700"
                                >
                                    Out of Stock
                                </span>

                            @elseif ($product->stock <= 5)

                                <span
                                    class="inline-flex items-center px-2.5 py-1
                                           rounded-full text-xs font-medium
                                           bg-yellow-100 text-yellow-700"
                                >
                                    Low Stock
                                </span>

                            @else

                                <span
                                    class="inline-flex items-center px-2.5 py-1
                                           rounded-full text-xs font-medium
                                           bg-green-100 text-green-700"
                                >
                                    In Stock
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="7"
                            class="py-16 text-center"
                        >

                            <div
                                class="flex flex-col items-center
                                       justify-center text-gray-400"
                            >

                                <svg
                                    class="w-10 h-10 mb-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 13h6m-3-3v6
                                           m9 1V7a2 2 0 00-2-2h-4l-2-2H9L7 5H5
                                           a2 2 0 00-2 2v10a2 2 0 002 2h14
                                           a2 2 0 002-2z"
                                    />
                                </svg>

                                <p class="text-sm">
                                    No products found
                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>


        {{-- Pagination --}}
        <div class="px-4 py-3">
            {{ $products->links() }}
        </div>

    </div>

</x-app-layout>