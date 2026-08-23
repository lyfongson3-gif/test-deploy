{{-- Top Navigation --}}
<nav class="fixed top-0 z-50 w-full border-b bg-neutral-primary-soft border-default">

    <div class="px-3 py-3 lg:px-5 lg:pl-3">

        <div class="flex items-center justify-between">

            {{-- Left Side --}}
            <div class="flex items-center justify-start rtl:justify-end">

                {{-- Mobile Sidebar Button --}}
                <button
                    data-drawer-target="top-bar-sidebar"
                    data-drawer-toggle="top-bar-sidebar"
                    aria-controls="top-bar-sidebar"
                    type="button"
                    class="box-border p-2 text-sm font-medium leading-5
                           bg-transparent border border-transparent
                           sm:hidden text-heading
                           hover:bg-neutral-secondary-medium
                           focus:ring-4 focus:ring-neutral-tertiary
                           rounded-base focus:outline-none"
                >

                    <span class="sr-only">
                        Open sidebar
                    </span>

                    <svg
                        class="w-6 h-6"
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M4 6h16"></path>
                        <path d="M4 12h16"></path>
                        <path d="M4 18h16"></path>
                    </svg>

                </button>

            </div>


            {{-- Right Side --}}
            <div class="flex items-center ms-auto">


                {{-- Language Switcher --}}
                <div class="flex items-center bg-gray-100 rounded-lg p-1 me-4">

                    {{-- English --}}
                    <a
                        href="{{ route('language.switch', 'en') }}"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition
                        {{ app()->getLocale() === 'en'
                            ? 'bg-white text-indigo-600 shadow-sm'
                            : 'text-gray-500 hover:text-gray-700' }}"
                    >
                        EN
                    </a>


                    {{-- Khmer --}}
                    <a
                        href="{{ route('language.switch', 'km') }}"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition
                        {{ app()->getLocale() === 'km'
                            ? 'bg-white text-indigo-600 shadow-sm'
                            : 'text-gray-500 hover:text-gray-700' }}"
                    >
                        ខ្មែរ
                    </a>

                </div>


                {{-- User Menu --}}
                <div class="flex items-center ms-3">

                    <div>

                        {{-- User Button --}}
                        <button
                            type="button"
                            class="flex text-sm bg-indigo-800 rounded-full
                                   focus:ring-4 focus:ring-indigo-300
                                   dark:focus:ring-indigo-600"
                            aria-expanded="false"
                            data-dropdown-toggle="dropdown-user"
                        >

                            <span class="sr-only">
                                Open user menu
                            </span>


                            <div class="flex items-center justify-center w-8 h-8">

                                <svg
                                    class="w-5 h-5 text-white"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2">
                                    </path>

                                    <circle
                                        cx="12"
                                        cy="7"
                                        r="4"
                                    >
                                    </circle>

                                </svg>

                            </div>

                        </button>

                    </div>


                    {{-- Dropdown --}}
                    <div
                        class="z-50 hidden border rounded-lg shadow-lg
                               bg-white border-gray-200 w-56"
                        id="dropdown-user"
                    >

                        {{-- User Information --}}
                        <div
                            class="px-4 py-3 border-b border-gray-200"
                            role="none"
                        >

                            <p
                                class="text-sm font-medium text-gray-900"
                                role="none"
                            >
                                {{ Auth::user()->name }}
                            </p>

                            <p
                                class="text-sm truncate text-gray-500"
                                role="none"
                            >
                                {{ Auth::user()->email }}
                            </p>

                        </div>


                        {{-- Menu Items --}}
                        <ul
                            class="p-2 text-sm font-medium text-gray-700"
                            role="none"
                        >

                            {{-- User Management --}}
                            <li>

                                <a
                                    href="{{ route('user.index') }}"
                                    class="inline-flex items-center w-full p-2
                                           rounded hover:bg-blue-100
                                           hover:text-blue-700"
                                    role="menuitem"
                                >
                                    User Management
                                </a>

                            </li>


                            {{-- Settings --}}
                            <li>

                                <a
                                    href="#"
                                    class="inline-flex items-center w-full p-2
                                           rounded hover:bg-blue-100
                                           hover:text-blue-700"
                                    role="menuitem"
                                >
                                    Settings
                                </a>

                            </li>


                            {{-- Logout --}}
                            <li>

                                <form
                                    method="POST"
                                    action="{{ route('logout') }}"
                                >

                                    @csrf

                                    <a
                                        href="{{ route('logout') }}"
                                        onclick="
                                            event.preventDefault();
                                            this.closest('form').submit();
                                        "
                                        class="inline-flex items-center w-full p-2
                                               text-red-700 rounded
                                               hover:bg-red-100"
                                        role="menuitem"
                                    >
                                        Sign out
                                    </a>

                                </form>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</nav>