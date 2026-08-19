<aside id="top-bar-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0"
        aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-neutral-primary-soft border-e border-default">
            <a href="/" class="flex items-center ps-2.5 mb-5">
                <div class="flex items-center justify-center w-8 h-8 bg-indigo-600 rounded-lg me-2"
                    data-fg-cete6="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:53:15:1770:163:e:div:e"
                    data-fgid-cete6=":r5g:">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="w-5 h-5 text-white lucide lucide-package"
                        data-fg-cete7="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:54:17:1870:42:e:Package::::::BczM"
                        data-fgid-cete7=":r5h:">
                        <path
                            d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z">
                        </path>
                        <path d="M12 22V12"></path>
                        <polyline points="3.29 7 12 12 20.71 7"></polyline>
                        <path d="m7.5 4.27 9 5.15"></path>
                    </svg>
                </div>
                <span class="self-center text-lg font-semibold text-heading whitespace-nowrap">Inventory</span>
            </a>
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700'}} flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                        </svg>
                        <span class="ms-3">{{ __('Dashboard') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('product.index') }}"
                        class="{{ request()->routeIs('product.*') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700' }} flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-primary-100 hover:text-primary-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-package"
                            data-fg-cete15="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:81:17:2839:42:e:Icon"
                            data-fgid-cete15=":r1k3:">
                            <path
                                d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z">
                            </path>
                            <path d="M12 22V12"></path>
                            <polyline points="3.29 7 12 12 20.71 7"></polyline>
                            <path d="m7.5 4.27 9 5.15"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Product') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('category.index') }}"
                        class="{{ request()->routeIs('category.index') ? 'bg-primary-600 text-white' : 'bg-white text-gray-700'}} flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-folder-tree"
                            data-fg-cete15="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:81:17:2839:42:e:Icon"
                            data-fgid-cete15=":r1k6:">
                            <path
                                d="M20 10a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-2.5a1 1 0 0 1-.8-.4l-.9-1.2A1 1 0 0 0 15 3h-2a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z">
                            </path>
                            <path
                                d="M20 21a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-2.9a1 1 0 0 1-.88-.55l-.42-.85a1 1 0 0 0-.92-.6H13a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z">
                            </path>
                            <path d="M3 5a2 2 0 0 0 2 2h3"></path>
                            <path d="M3 3v13a2 2 0 0 0 2 2h3"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Category') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-primary-100 hover:text-primary-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-truck"
                            data-fg-cete15="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:81:17:2839:42:e:Icon"
                            data-fgid-cete15=":r1k9:">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"></path>
                            <path d="M15 18H9"></path>
                            <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14">
                            </path>
                            <circle cx="17" cy="18" r="2"></circle>
                            <circle cx="7" cy="18" r="2"></circle>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Supplier') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-arrow-down-to-line"
                            data-fg-cete15="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:81:17:2839:42:e:Icon"
                            data-fgid-cete15=":r1kc:">
                            <path d="M12 17V3"></path>
                            <path d="m6 11 6 6 6-6"></path>
                            <path d="M19 21H5"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Stock In') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-arrow-up-from-line"
                            data-fg-cete15="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:81:17:2839:42:e:Icon"
                            data-fgid-cete15=":r1kf:">
                            <path d="m18 9-6-6-6 6"></path>
                            <path d="M12 3v14"></path>
                            <path d="M5 21h14"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Stock Out') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-refresh-cw"
                            data-fg-cete15="1.46:1.4066:/src/app/components/layouts/UserLayout.tsx:81:17:2839:42:e:Icon"
                            data-fgid-cete15=":r1ki:">
                            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                            <path d="M21 3v5h-5"></path>
                            <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                            <path d="M8 16H3v5"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Stock Adjustment') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-chart-column"
                            data-fg-6vy15="1.43:1.3755:/src/app/components/layouts/AdminLayout.tsx:77:17:2643:42:e:Icon"
                            data-fgid-6vy15=":r1rt:">
                            <path d="M3 3v16a2 2 0 0 0 2 2h16"></path>
                            <path d="M18 17V9"></path>
                            <path d="M13 17V5"></path>
                            <path d="M8 17v-3"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Stock Report') }}</span>
                    </a>
                </li>
            </ul>
            <ul class="pt-4 mt-4 space-y-2 font-medium border-t border-default">
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-2 text-gray-700 transition duration-200 rounded-lg hover:bg-blue-100 hover:text-blue-700 group">
                        <svg class="w-5 h-5 transition duration-75 shrink-0 group-hover:text-fg-brand"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('User') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-shield"
                            data-fg-6vy15="1.43:1.3755:/src/app/components/layouts/AdminLayout.tsx:77:17:2643:42:e:Icon"
                            data-fgid-6vy15=":r1rk:">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z">
                            </path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Role') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-lock"
                            data-fg-6vy15="1.43:1.3755:/src/app/components/layouts/AdminLayout.tsx:77:17:2643:42:e:Icon"
                            data-fgid-6vy15=":r1rn:">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Permission') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="flex-shrink-0 w-5 h-5 lucide lucide-settings"
                            data-fg-6vy15="1.43:1.3755:/src/app/components/layouts/AdminLayout.tsx:77:17:2643:42:e:Icon"
                            data-fgid-6vy15=":r1rq:">
                            <path
                                d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z">
                            </path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">{{ __('Product Settings') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>