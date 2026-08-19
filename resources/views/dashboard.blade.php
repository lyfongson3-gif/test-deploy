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

        <select
            class="border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
            <option>Last 7 Days</option>
            <option>Last 30 Days</option>
            <option>This Month</option>
            <option>Last Month</option>
            <option>This Year</option>
        </select>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        {{-- Total Sales --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Sales</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    $24,580
                </h2>

                <span class="text-sm text-green-600">
                    +12.5%
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Compared with last month
            </p>
        </div>

        {{-- Total Orders --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Orders</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    1,284
                </h2>

                <span class="text-sm text-green-600">
                    +8.2%
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Compared with last month
            </p>
        </div>

        {{-- Total Products --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Products</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    2,450
                </h2>

                <span class="text-sm text-blue-600">
                    +2.4%
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Compared with last month
            </p>
        </div>

        {{-- Total Customers --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Customers</p>

            <div class="flex items-center justify-between mt-2">
                <h2 class="text-2xl font-bold text-gray-900">
                    326
                </h2>

                <span class="text-sm text-green-600">
                    +5.4%
                </span>
            </div>

            <p class="text-xs text-gray-400 mt-2">
                Compared with last month
            </p>
        </div>

    </div>

    {{-- Analytics Area --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Sales Overview --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Sales Overview
                    </h2>

                    <p class="text-sm text-gray-500">
                        Sales performance over time
                    </p>
                </div>
            </div>

            {{-- Chart will go here --}}
            <div class="h-72">
                <canvas id="salesChart"></canvas>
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

            {{-- Chart will go here --}}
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
                        Top Selling Products
                    </h2>

                    <p class="text-sm text-gray-500">
                        Best performing products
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
                            Product
                        </th>

                        <th class="text-right pb-3 font-medium text-gray-500">
                            Sold
                        </th>

                        <th class="text-right pb-3 font-medium text-gray-500">
                            Revenue
                        </th>
                    </tr>
                </thead>

                <tbody>

                    <tr class="border-b border-gray-100">
                        <td class="py-4 font-medium text-gray-900">
                            Gold Ring
                        </td>

                        <td class="py-4 text-right text-gray-600">
                            182
                        </td>

                        <td class="py-4 text-right font-medium text-gray-900">
                            $12,430
                        </td>
                    </tr>

                    <tr class="border-b border-gray-100">
                        <td class="py-4 font-medium text-gray-900">
                            Silver Necklace
                        </td>

                        <td class="py-4 text-right text-gray-600">
                            145
                        </td>

                        <td class="py-4 text-right font-medium text-gray-900">
                            $8,720
                        </td>
                    </tr>

                    <tr class="border-b border-gray-100">
                        <td class="py-4 font-medium text-gray-900">
                            Classic Watch
                        </td>

                        <td class="py-4 text-right text-gray-600">
                            97
                        </td>

                        <td class="py-4 text-right font-medium text-gray-900">
                            $7,340
                        </td>
                    </tr>

                    <tr class="border-b border-gray-100">
                        <td class="py-4 font-medium text-gray-900">
                            Diamond Bracelet
                        </td>

                        <td class="py-4 text-right text-gray-600">
                            82
                        </td>

                        <td class="py-4 text-right font-medium text-gray-900">
                            $6,120
                        </td>
                    </tr>

                    <tr>
                        <td class="pt-4 font-medium text-gray-900">
                            Gold Necklace
                        </td>

                        <td class="pt-4 text-right text-gray-600">
                            74
                        </td>

                        <td class="pt-4 text-right font-medium text-gray-900">
                            $5,890
                        </td>
                    </tr>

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

                <tr class="border-b border-gray-100">

                    <td class="py-4 font-medium text-gray-900">
                        #1024
                    </td>

                    <td class="py-4 text-gray-600">
                        John Doe
                    </td>

                    <td class="py-4 text-right font-medium text-gray-900">
                        $250.00
                    </td>

                    <td class="py-4 text-right">
                        <span class="inline-flex px-2.5 py-1
                                    rounded-full text-xs font-medium
                                    bg-green-100 text-green-700">
                            Paid
                        </span>
                    </td>

                </tr>

                <tr class="border-b border-gray-100">

                    <td class="py-4 font-medium text-gray-900">
                        #1023
                    </td>

                    <td class="py-4 text-gray-600">
                        Alex Smith
                    </td>

                    <td class="py-4 text-right font-medium text-gray-900">
                        $120.00
                    </td>

                    <td class="py-4 text-right">
                        <span class="inline-flex px-2.5 py-1
                                    rounded-full text-xs font-medium
                                    bg-green-100 text-green-700">
                            Paid
                        </span>
                    </td>

                </tr>

                <tr class="border-b border-gray-100">

                    <td class="py-4 font-medium text-gray-900">
                        #1022
                    </td>

                    <td class="py-4 text-gray-600">
                        Kim Lee
                    </td>

                    <td class="py-4 text-right font-medium text-gray-900">
                        $430.00
                    </td>

                    <td class="py-4 text-right">
                        <span class="inline-flex px-2.5 py-1
                                    rounded-full text-xs font-medium
                                    bg-yellow-100 text-yellow-700">
                            Pending
                        </span>
                    </td>

                </tr>

                <tr class="border-b border-gray-100">

                    <td class="py-4 font-medium text-gray-900">
                        #1021
                    </td>

                    <td class="py-4 text-gray-600">
                        Dara Sok
                    </td>

                    <td class="py-4 text-right font-medium text-gray-900">
                        $180.00
                    </td>

                    <td class="py-4 text-right">
                        <span class="inline-flex px-2.5 py-1
                                    rounded-full text-xs font-medium
                                    bg-green-100 text-green-700">
                            Paid
                        </span>
                    </td>

                </tr>

                <tr>

                    <td class="pt-4 font-medium text-gray-900">
                        #1020
                    </td>

                    <td class="pt-4 text-gray-600">
                        Chan Vuth
                    </td>

                    <td class="pt-4 text-right font-medium text-gray-900">
                        $320.00
                    </td>

                    <td class="pt-4 text-right">
                        <span class="inline-flex px-2.5 py-1
                                    rounded-full text-xs font-medium
                                    bg-red-100 text-red-700">
                            Cancelled
                        </span>
                    </td>

                </tr>

            </tbody>

        </table>
    </div>

    </div>

</div>

</x-app-layout>