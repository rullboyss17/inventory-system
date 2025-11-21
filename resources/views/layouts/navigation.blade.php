<nav x-data="{ open: false }" class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-200 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-blue-600" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @php
                        $user = Auth::user();
                    @endphp

                    @if($user && $user->isAdmin())
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                            {{ request()->routeIs('dashboard') ? 'border-blue-600 text-blue-700 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300' }}">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('product-movements.index')" :active="request()->routeIs('product-movements.*')"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                            {{ request()->routeIs('product-movements.*') ? 'border-blue-600 text-blue-700 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300' }}">
                            Pergerakan Produk
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                            {{ request()->routeIs('dashboard') ? 'border-blue-600 text-blue-700 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300' }}">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                            {{ request()->routeIs('products.*') ? 'border-blue-600 text-blue-700 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300' }}">
                            Produk
                        </x-nav-link>
                        <x-nav-link :href="route('stock-ins.index')" :active="request()->routeIs('stock-ins.*')"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                            {{ request()->routeIs('stock-ins.*') ? 'border-blue-600 text-blue-700 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300' }}">
                            Pergerakan Stok
                        </x-nav-link>
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                            {{ request()->routeIs('reports.*') ? 'border-blue-600 text-blue-700 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:border-blue-300' }}">
                            Laporan
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-blue-200 text-sm leading-4 font-medium rounded-lg text-gray-700 bg-white hover:bg-blue-50 hover:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1 transition ease-in-out duration-150 shadow-sm">
                            <div class="font-semibold">{{ Auth::user()->name }}</div>

                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')"
                            class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-blue-50 hover:text-blue-700 focus:outline-none focus:bg-blue-50 transition duration-150 ease-in-out">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-red-50 hover:text-red-700 focus:outline-none focus:bg-red-50 transition duration-150 ease-in-out">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-100 focus:outline-none focus:bg-blue-100 focus:text-blue-600 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-blue-200">
        <div class="pt-2 pb-3 space-y-1">
            @php
                $user = Auth::user();
            @endphp

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out
                {{ request()->routeIs('dashboard') ? 'border-blue-600 text-blue-700 bg-blue-50 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300' }}">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if($user && $user->isAdmin())
                <x-responsive-nav-link :href="route('product-movements.index')" :active="request()->routeIs('product-movements.*')"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out
                    {{ request()->routeIs('product-movements.*') ? 'border-blue-600 text-blue-700 bg-blue-50 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300' }}">
                    Pergerakan Produk
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out
                    {{ request()->routeIs('products.*') ? 'border-blue-600 text-blue-700 bg-blue-50 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300' }}">
                    Produk
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('stock-ins.index')" :active="request()->routeIs('stock-ins.*')"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out
                    {{ request()->routeIs('stock-ins.*') ? 'border-blue-600 text-blue-700 bg-blue-50 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300' }}">
                    Pergerakan Stok
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out
                    {{ request()->routeIs('reports.*') ? 'border-blue-600 text-blue-700 bg-blue-50 font-semibold' : 'border-transparent text-gray-700 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300' }}">
                    Laporan
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-blue-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="px-4">
                <div class="font-semibold text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-600">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')"
                    class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300 transition duration-150 ease-in-out">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-700 hover:text-red-600 hover:bg-red-50 hover:border-red-300 transition duration-150 ease-in-out">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>