<aside id="top-bar-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">

    <div class="h-full px-3 py-4 overflow-y-auto bg-neutral-primary-soft border-e border-default">

        {{-- Logo --}}
        <a href="/" class="flex items-center ps-2.5 mb-6">
            <div class="flex items-center justify-center w-8 h-8 bg-indigo-600 rounded-lg me-2">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="w-5 h-5 text-white">

                    <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/>
                    <path d="M12 22V12"/>
                    <polyline points="3.29 7 12 12 20.71 7"/>
                    <path d="m7.5 4.27 9 5.15"/>
                </svg>
            </div>

            <span class="self-center text-lg font-semibold text-heading whitespace-nowrap">
                Inventory
            </span>
        </a>


        {{-- Overview --}}
        <div class="px-2 mb-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                Overview
            </p>
        </div>

        <ul class="space-y-2 font-medium">

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="w-5 h-5"
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        fill="none"
                        viewBox="0 0 24 24">

                        <path
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />

                        <path
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Dashboard') }}
                    </span>

                </a>
            </li>

        </ul>


        {{-- Inventory --}}
        <div class="px-2 mt-6 mb-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                Inventory
            </p>
        </div>

        <ul class="space-y-2 font-medium">

            {{-- Product --}}
            <li>
                <a href="{{ route('product.index') }}"
                    class="{{ request()->routeIs('product.*')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0L4 6.27A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4Z" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 22V12M3.29 7 12 12l8.71-5M7.5 4.27l9 5.15" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Product') }}
                    </span>

                </a>
            </li>

            {{-- Category --}}
            <li>
                <a href="{{ route('category.index') }}"
                    class="{{ request()->routeIs('category.index')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20 10a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-2.5a1 1 0 0 1-.8-.4l-.9-1.2A1 1 0 0 0 15 3h-2a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20 21a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-2.9a1 1 0 0 1-.88-.55l-.42-.85a1 1 0 0 0-.92-.6H13a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 5a2 2 0 0 0 2 2h3M3 3v13a2 2 0 0 0 2 2h3" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Category') }}
                    </span>

                </a>
            </li>

            {{-- Supplier --}}
            <li>
                <a href="{{ route('supplier.index') }}"
                    class="{{ request()->routeIs('supplier.index')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2M15 18H9M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />

                        <circle cx="17" cy="18" r="2" />
                        <circle cx="7" cy="18" r="2" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Supplier') }}
                    </span>

                </a>
            </li>

            {{-- Stock In --}}
            <li>
                <a href="{{ route('stock-in.index') }}"
                    class="{{ request()->routeIs('stock-in.index')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path d="M12 3v12" />
                        <path d="m7 10 5 5 5-5" />
                        <path d="M5 21h14" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Stock In') }}
                    </span>

                </a>
            </li>

            {{-- Stock Out --}}
            <li>
                <a href="{{ route('stock-out.index') }}"
                    class="{{ request()->routeIs('stock-out.index')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path d="m18 9-6-6-6 6" />
                        <path d="M12 3v14" />
                        <path d="M5 21h14" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Stock Out') }}
                    </span>

                </a>
            </li>

            {{-- Stock Adjustment --}}
            <li>
                <a href="{{ route('stock-adjustment.index') }}"
                    class="{{ request()->routeIs('stock-adjustment.index')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                        <path d="M21 3v5h-5" />
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                        <path d="M8 16H3v5" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Stock Adjustment') }}
                    </span>

                </a>
            </li>

            {{-- Stock Report --}}
            <li>
                <a href="{{ route('stock-report.index') }}"
                    class="{{ request()->routeIs('stock-report.index')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="flex-shrink-0 w-5 h-5"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                        <path d="M18 17V9" />
                        <path d="M13 17V5" />
                        <path d="M8 17v-3" />

                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Stock Report') }}
                    </span>

                </a>
            </li>

        </ul>


        {{-- ========================================================= --}}
        {{-- SALES & ORDERS --}}
        {{-- ========================================================= --}}

        <div class="px-2 mt-6 mb-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                Sales & Orders
            </p>
        </div>

        <ul class="space-y-2 font-medium">

            {{-- Sale --}}
            <li>
                <a href="{{ route('sale.index') }}"
                    class="{{ request()->routeIs('sale.*') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200 rounded-lg
                    hover:bg-blue-100 hover:text-blue-700 group">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="flex-shrink-0 w-5 h-5">

                        <circle cx="8" cy="8" r="6"/>
                        <path d="M18.5 13.5 22 17l-5 5-3.5-3.5"/>
                        <path d="M13 13a6 6 0 0 0-8.5 0"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Sale') }}
                    </span>
                </a>
            </li>


            {{-- Order --}}
            <li>
                <a href="{{ route('order.index') }}"
                    class="{{ request()->routeIs('order.*') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200 rounded-lg
                    hover:bg-blue-100 hover:text-blue-700 group">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="flex-shrink-0 w-5 h-5">

                        <path d="M6 2h12v20H6z"/>
                        <path d="M9 6h6"/>
                        <path d="M9 10h6"/>
                        <path d="M9 14h4"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Order') }}
                    </span>
                </a>
            </li>


            {{-- Customer --}}
            <li>
                <a href="{{ route('customer.index') }}"
                    class="{{ request()->routeIs('customer.*') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200 rounded-lg
                    hover:bg-blue-100 hover:text-blue-700 group">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="flex-shrink-0 w-5 h-5">

                        <path d="M20 21a8 8 0 0 0-16 0"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Customer') }}
                    </span>
                </a>
            </li>

        </ul>


        {{-- ========================================================= --}}
        {{-- ADMINISTRATION --}}
        {{-- ========================================================= --}}

        <div class="px-2 mt-6 mb-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                Administration
            </p>
        </div>

        <ul class="space-y-2 font-medium">

            {{-- User --}}
            <li>
                <a href="{{ route('user.index') }}"
                    class="{{ request()->routeIs('user.*')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                    flex items-center px-2 py-2 transition duration-200
                    rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg class="w-5 h-5 shrink-0"
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24">

                        <path stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="2"
                            d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('User') }}
                    </span>
                </a>
            </li>


            {{-- Role --}}
            <li>
                <a href="{{ route('role.index') }}"
                    class="{{ request()->routeIs('role.*')
                        ? 'bg-primary-600 text-white'
                        : 'bg-white text-gray-700' }}
                        flex items-center px-2 py-2 transition duration-200
                        rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="flex-shrink-0 w-5 h-5">

                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Role') }}
                    </span>
                </a>
            </li>


            {{-- Permission --}}
            <li>
                <a href="#"
                    class="flex items-center px-2 py-2 text-gray-700 bg-white
                    transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="flex-shrink-0 w-5 h-5">

                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Permission') }}
                    </span>
                </a>
            </li>


            {{-- Product Settings --}}
            <li>
                <a href="#"
                    class="flex items-center px-2 py-2 text-gray-700 bg-white
                    transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="flex-shrink-0 w-5 h-5">

                        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <span class="flex-1 ms-3 whitespace-nowrap">
                        {{ __('Product Settings') }}
                    </span>
                </a>
            </li>

        </ul>

    </div>
</aside>