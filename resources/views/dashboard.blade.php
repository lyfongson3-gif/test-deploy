<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    {{-- Dashboard Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Dashboard
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Overview of your business performance
            </p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        {{-- Total Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Products</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ number_format($totalProducts) }}
                </h2>

                <span class="text-sm text-blue-600">
                    Products
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Products in inventory
            </p>
        </div>


        {{-- Categories --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Categories</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ number_format($totalCategories) }}
                </h2>

                <span class="text-sm text-indigo-600">
                    Active
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Active product categories
            </p>
        </div>


        {{-- Total Stock --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Stock</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ number_format($totalStock) }}
                </h2>

                <span class="text-sm text-green-600">
                    Units
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Current inventory quantity
            </p>
        </div>


        {{-- Stock Value --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Stock Value</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    ${{ number_format($stockValue, 2) }}
                </h2>

                <span class="text-sm text-purple-600">
                    Value
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Current inventory value
            </p>
        </div>

    </div>

    {{-- Inventory Alerts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Low Stock --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Low Stock
                    </h2>

                    <p class="text-sm text-gray-500">
                        Products that need restocking
                    </p>
                </div>

                <span class="px-3 py-1 rounded-full text-xs font-medium
                            bg-yellow-100 text-yellow-700">
                    {{ $lowStock }} products
                </span>
            </div>

            <div class="space-y-3">

                @forelse ($lowStockProducts as $product)

                    <div class="flex items-center justify-between
                                py-3 border-b border-gray-100 last:border-0">

                        <div>
                            <p class="font-medium text-gray-900">
                                {{ $product->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                SKU: {{ $product->sku }}
                            </p>
                        </div>

                        <span class="font-semibold text-yellow-600">
                            {{ $product->stock }} left
                        </span>

                    </div>

                @empty

                    <div class="py-8 text-center text-gray-400">
                        <p class="text-sm">
                            No low-stock products
                        </p>
                    </div>

                @endforelse

            </div>

        </div>


        {{-- Out of Stock --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Out of Stock
                    </h2>

                    <p class="text-sm text-gray-500">
                        Products currently unavailable
                    </p>
                </div>

                <span class="px-3 py-1 rounded-full text-xs font-medium
                            bg-red-100 text-red-700">
                    {{ $outOfStock }} products
                </span>
            </div>

            <div class="space-y-3">

                @forelse ($outOfStockProducts as $product)

                    <div class="flex items-center justify-between
                                py-3 border-b border-gray-100 last:border-0">

                        <div>
                            <p class="font-medium text-gray-900">
                                {{ $product->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                SKU: {{ $product->sku }}
                            </p>
                        </div>

                        <span class="font-semibold text-red-600">
                            Out of stock
                        </span>

                    </div>

                @empty

                    <div class="py-8 text-center text-gray-400">
                        <p class="text-sm">
                            No out-of-stock products
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Analytics Area --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Sales Overview --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">

            <div class="flex items-center justify-between mb-5">

                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Sale Overview
                    </h2>

                    <p class="text-sm text-gray-500">
                        Completed sales over the last 7 days
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-xs text-gray-500">
                        Total Sales
                    </p>

                    <p class="text-lg font-semibold text-gray-900">
                        ${{ number_format($totalSales, 2) }}
                    </p>
                </div>

            </div>


            <div class="h-72">
                <canvas id="salesOverviewChart"></canvas>
            </div>

        </div>


        {{-- Order Status --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <h2 class="text-lg font-semibold text-gray-900">
                Order Status
            </h2>

            <p class="text-sm text-gray-500 mb-6">
                Current order distribution
            </p>

            <div class="h-72">
                <canvas id="orderStatusChart"></canvas>
            </div>

        </div>

    </div>

    {{-- Tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Top Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Recent Products
                    </h2>

                    <p class="text-sm text-gray-500">
                        Recently added products
                    </p>
                </div>

                <a href="{{ route('product.index') }}"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        View All
                </a>
            </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left pb-3 font-medium text-gray-500">
                            Product
                        </th>

                        <th class="text-right pb-3 font-medium text-gray-500">
                            Stock
                        </th>

                        <th class="text-right pb-3 font-medium text-gray-500">
                            Price
                        </th>
                    </tr>
                </thead>

                <tbody>

                @forelse ($recentProducts as $product)

                    <tr class="border-b border-gray-100 last:border-0">

                        <td class="py-4 font-medium text-gray-900">
                            {{ $product->name }}
                        </td>

                        <td class="py-4 text-right text-gray-600">
                            {{ number_format($product->stock) }}
                        </td>

                        <td class="py-4 text-right font-medium text-gray-900">
                            ${{ number_format($product->price, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="py-8 text-center text-gray-400">
                            No products found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

            </table>
        </div>
</div>

        {{-- Recent Orders --}}
    <div class="bg-white rounded-xl shadow-sm p-6">

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">
                Recent Orders
            </h2>

            <p class="text-sm text-gray-500">
                Latest transactions
            </p>
        </div>

        <a href="#"
        class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            View All
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">

            <thead>
                <tr class="border-b border-gray-200">

                    <th class="text-left pb-3 font-medium text-gray-500">
                        Order
                    </th>

                    <th class="text-left pb-3 font-medium text-gray-500">
                        Customer
                    </th>

                    <th class="text-right pb-3 font-medium text-gray-500">
                        Amount
                    </th>

                    <th class="text-right pb-3 font-medium text-gray-500">
                        Status
                    </th>

                </tr>
            </thead>

            <tbody>

                @forelse ($recentOrders as $order)

                    <tr class="border-b border-gray-100 last:border-0">

                        <td class="py-4 font-medium text-gray-900">
                            {{ $order->order_number }}
                        </td>

                        <td class="py-4 text-gray-600">
                            {{ $order->product->name ?? '—' }}
                        </td>

                        <td class="py-4 text-right font-medium text-gray-900">
                            ${{ number_format($order->total_amount, 2) }}
                        </td>

                        <td class="py-4 text-right">

                            @if ($order->status === 'completed')

                                <span class="inline-flex px-2.5 py-1
                                            rounded-full text-xs font-medium
                                            bg-green-100 text-green-700">
                                    Completed
                                </span>

                            @elseif ($order->status === 'pending')

                                <span class="inline-flex px-2.5 py-1
                                            rounded-full text-xs font-medium
                                            bg-yellow-100 text-yellow-700">
                                    Pending
                                </span>

                            @elseif ($order->status === 'cancelled')

                                <span class="inline-flex px-2.5 py-1
                                            rounded-full text-xs font-medium
                                            bg-red-100 text-red-700">
                                    Cancelled
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400">
                            No orders found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- Dashboard Charts --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ==========================================
        // Sales Overview Chart
        // ==========================================

        const salesCanvas = document.getElementById('salesOverviewChart');

        if (salesCanvas) {

            const salesLabels = @json($saleChartLabels);
            const salesData = @json($saleChartData);

            new Chart(salesCanvas, {
                type: 'line',

                data: {
                    labels: salesLabels,

                    datasets: [{
                        label: 'Sales',
                        data: salesData,

                        borderWidth: 2,
                        tension: 0.4,

                        fill: true,

                        pointRadius: 4,
                        pointHoverRadius: 4
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    // Prevent visual data transitions
                    animation: false,

                    // Prevent hover animation
                    hover: {
                        animationDuration: 0
                    },

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return '$' +
                                        Number(context.raw).toFixed(2);
                                }
                            }
                        }
                    },

                    scales: {

                        x: {
                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: function (value) {
                                    return '$' + value;
                                }
                            }
                        }
                    }
                }
            });
        }


        // ==========================================
        // Order Status Donut Chart
        // ==========================================

        const orderStatusCanvas =
            document.getElementById('orderStatusChart');

        if (orderStatusCanvas) {

            const orderStatus = @json($orderStatus);

            new Chart(orderStatusCanvas, {

                type: 'doughnut',

                data: {
                    labels: [
                        'Pending',
                        'Completed',
                        'Cancelled'
                    ],

                    datasets: [{
                        data: [
                            Number(orderStatus.pending),
                            Number(orderStatus.completed),
                            Number(orderStatus.cancelled)
                        ],

                        borderWidth: 2,
                        hoverOffset: 0
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    animation: false,

                    hover: {
                        animationDuration: 0
                    },

                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },

                    cutout: '65%'
                }
            });
        }

    });
</script>

</x-app-layout>