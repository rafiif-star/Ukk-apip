<nav x-data="{ open: false }" class="bg-blue-600 border-b border-blue-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white bg-opacity-10 hover:bg-opacity-20 transition">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 2a1 1 0 00-1 1v2h14V3a1 1 0 00-1-1H6z"/>
                            <path d="M4 6a1 1 0 011-1h14a1 1 0 011 1v2H4V6z"/>
                            <path d="M4 9h16v9a2 2 0 01-2 2H6a2 2 0 01-2-2V9z"/>
                            <path d="M9 12a1 1 0 100 2 1 1 0 000-2zm6 0a1 1 0 100 2 1 1 0 000-2z"/>
                        </svg>
                        <span class="text-lg font-bold text-white">Inventory</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <!-- Master Data Menu -->
                    <x-nav-link :href="route('alat.index')" :active="request()->routeIs('alat.*')">
                        {{ __('Alat') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*')">
                        {{ __('Kategori') }}
                    </x-nav-link>
                    
                    <!-- Transaction Menu -->
                    <x-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')">
                        {{ __('Peminjaman') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('pengembalian.index')" :active="request()->routeIs('pengembalian.*')">
                        {{ __('Pengembalian') }}
                    </x-nav-link>
                    
                    <!-- Reports Menu -->
                    <x-nav-link :href="route('reports.my-loans')" :active="request()->routeIs('reports.my-loans')">
                        {{ __('Pinjaman Saya') }}
                    </x-nav-link>
                    
                    <!-- Admin Menu -->
                    @auth
                        @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                            <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                                {{ __('Users') }}
                            </x-nav-link>
                            
                            <x-nav-link :href="route('reports.aktifitas')" :active="request()->routeIs('reports.aktifitas')">
                                {{ __('Activity Log') }}
                            </x-nav-link>
                            
                            <x-nav-link :href="route('reports.peminjaman')" :active="request()->routeIs('reports.peminjaman')">
                                {{ __('Report') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-500 hover:bg-blue-400 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name ?? 'Guest' }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-blue-100 hover:text-white hover:bg-blue-500 focus:outline-none focus:bg-blue-500 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('alat.index')" :active="request()->routeIs('alat.*')">
                {{ __('Alat') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*')">
                {{ __('Kategori') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')">
                {{ __('Peminjaman') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('pengembalian.index')" :active="request()->routeIs('pengembalian.*')">
                {{ __('Pengembalian') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('reports.my-loans')" :active="request()->routeIs('reports.my-loans')">
                {{ __('Pinjaman Saya') }}
            </x-responsive-nav-link>
            
            @auth
                    @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                    <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        {{ __('Users') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('reports.aktifitas')" :active="request()->routeIs('reports.aktifitas')">
                        {{ __('Activity Log') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('reports.peminjaman')" :active="request()->routeIs('reports.peminjaman')">
                        {{ __('Report') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name ?? 'Guest' }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email ?? '' }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
