<nav x-data="{ open: false }" class="bg-[#FFF8F0] border-b border-[#E8DCC8] sticky top-0 z-50 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-xl flex items-center justify-center text-white group-hover:scale-105 transition shadow-md">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-2xl font-display font-bold text-[#8B6F47] leading-none">CLOUDY</h1>
                            <p class="text-xs text-[#A0826D] -mt-0.5">Coffee Shop</p>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex sm:items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                        {{ request()->routeIs('dashboard')
                            ? 'border-[#8B6F47] text-[#8B6F47] bg-[#F5EDE0] rounded-t-lg'
                            : 'border-transparent text-[#A0826D] hover:text-[#8B6F47] hover:bg-[#F5EDE0] hover:border-[#8B6F47] rounded-t-lg' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <a href="{{ route('menu') }}" class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('menu*') ? 'border-[#8B6F47] text-[#8B6F47] bg-[#F5EDE0] rounded-t-lg' : 'border-transparent text-[#A0826D] hover:text-[#8B6F47] hover:bg-[#F5EDE0] hover:border-[#8B6F47] rounded-t-lg' }}">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                        </svg>
                        {{ __('Menu') }}
                    </a>

                    <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('orders*') ? 'border-[#8B6F47] text-[#8B6F47] bg-[#F5EDE0] rounded-t-lg' : 'border-transparent text-[#A0826D] hover:text-[#8B6F47] hover:bg-[#F5EDE0] hover:border-[#8B6F47] rounded-t-lg' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        {{ __('My Orders') }}
                    </a>

                    <!-- Admin Links -->
                    @if(Auth::user()->role === 'admin')
                        <div class="border-l border-[#E8DCC8] pl-2 ml-2 flex items-center gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('admin.dashboard') ? 'border-[#8B6F47] text-[#8B6F47] bg-[#F5EDE0] rounded-t-lg' : 'border-transparent text-[#A0826D] hover:text-[#8B6F47] hover:bg-[#F5EDE0] hover:border-[#8B6F47] rounded-t-lg' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ __('Admin') }}
                            </a>
                            <a href="{{ route('admin.orders') }}" class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('admin.orders') ? 'border-[#8B6F47] text-[#8B6F47] bg-[#F5EDE0] rounded-t-lg' : 'border-transparent text-[#A0826D] hover:text-[#8B6F47] hover:bg-[#F5EDE0] hover:border-[#8B6F47] rounded-t-lg' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                {{ __('Orders') }}
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('admin.products*') ? 'border-[#8B6F47] text-[#8B6F47] bg-[#F5EDE0] rounded-t-lg' : 'border-transparent text-[#A0826D] hover:text-[#8B6F47] hover:bg-[#F5EDE0] hover:border-[#8B6F47] rounded-t-lg' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                {{ __('Products') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Side: Cart & User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:gap-3">
                <!-- Cart Button -->
                <a href="{{ route('cart.index') }}" class="relative p-2 text-[#8B6F47] hover:text-[#6B5437] hover:bg-[#F5EDE0] rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    @php
                        $cartCount = 0;
                        if (Auth::check()) {
                            $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity');
                        } else {
                            $sessionId = Session::get('cart_session_id', Session::getId());
                            $cartCount = \App\Models\Cart::where('session_id', $sessionId)->sum('quantity');
                        }
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-[20px] h-5 px-1 text-xs font-bold text-white bg-[#8B6F47] rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 px-4 py-2 border border-[#E8DCC8] text-sm font-medium rounded-xl text-[#6B5437] bg-white hover:bg-[#F5EDE0] hover:border-[#8B6F47] focus:outline-none transition ease-in-out duration-150">
                            <!-- Avatar -->
                            <div class="w-8 h-8 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-lg flex items-center justify-center text-white font-semibold text-sm shadow">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="text-left">
                                <div class="font-semibold text-[#6B5437]">{{ Str::limit(Auth::user()->name, 15) }}</div>
                                <div class="text-xs text-[#A0826D]">{{ ucfirst(Auth::user()->role) }}</div>
                            </div>

                            <svg class="fill-current h-4 w-4 text-[#A0826D]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 bg-[#F5EDE0]">
                            <p class="text-sm font-semibold text-[#6B5437]">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-[#A0826D] truncate">{{ Auth::user()->email }}</p>
                            <div class="mt-2">
                                <span class="px-2 py-1 bg-[#8B6F47] text-white rounded-md text-xs font-medium">{{ ucfirst(Auth::user()->role) }}</span>
                            </div>
                        </div>

                        <div class="border-t border-[#E8DCC8]"></div>

                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 text-[#6B5437] hover:bg-[#F5EDE0] hover:text-[#8B6F47]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ __('My Profile') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('orders.index')" class="flex items-center gap-2 text-[#6B5437] hover:bg-[#F5EDE0] hover:text-[#8B6F47]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            {{ __('Order History') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('cart.index')" class="flex items-center gap-2 text-[#6B5437] hover:bg-[#F5EDE0] hover:text-[#8B6F47]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            {{ __('My Cart') }}
                            @if($cartCount > 0)
                                <span class="ml-auto px-2 py-0.5 bg-[#8B6F47] text-white rounded-full text-xs font-semibold">{{ $cartCount }}</span>
                            @endif
                        </x-dropdown-link>

                        <div class="border-t border-[#E8DCC8]"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="flex items-center gap-2 text-red-600 hover:bg-red-50 hover:text-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-[#8B6F47] hover:text-[#6B5437] hover:bg-[#F5EDE0] focus:outline-none focus:bg-[#F5EDE0] transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[#E8DCC8] bg-white">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="flex items-center gap-2 {{ request()->routeIs('dashboard') ? 'bg-[#F5EDE0] border-l-4 border-[#8B6F47] text-[#8B6F47]' : 'text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <a href="{{ route('menu') }}" class="flex items-center gap-2 px-4 py-2 text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47] transition {{ request()->routeIs('menu*') ? 'bg-[#F5EDE0] border-l-4 border-[#8B6F47] text-[#8B6F47]' : '' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                </svg>
                {{ __('Menu') }}
            </a>

            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47] transition {{ request()->routeIs('orders*') ? 'bg-[#F5EDE0] border-l-4 border-[#8B6F47] text-[#8B6F47]' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                {{ __('My Orders') }}
            </a>

            <a href="{{ route('cart.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47] transition {{ request()->routeIs('cart*') ? 'bg-[#F5EDE0] border-l-4 border-[#8B6F47] text-[#8B6F47]' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                {{ __('Cart') }}
                @if($cartCount > 0)
                    <span class="ml-auto px-2 py-0.5 bg-[#8B6F47] text-white rounded-full text-xs font-semibold">{{ $cartCount }}</span>
                @endif
            </a>

            @if(Auth::user()->role === 'admin')
                <div class="border-t border-[#E8DCC8] my-2"></div>
                <div class="px-4 py-2 text-xs font-semibold text-[#A0826D] uppercase">Admin Menu</div>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ __('Admin Dashboard') }}
                </a>

                <a href="{{ route('admin.orders') }}" class="flex items-center gap-2 px-4 py-2 text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    {{ __('Manage Orders') }}
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2 px-4 py-2 text-[#A0826D] hover:bg-[#F5EDE0] hover:text-[#8B6F47] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    {{ __('Manage Products') }}
                </a>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-[#E8DCC8] bg-[#F5EDE0]">
            <div class="px-4 flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-lg flex items-center justify-center text-white font-bold text-lg shadow">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-semibold text-base text-[#6B5437]">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-[#A0826D]">{{ Auth::user()->email }}</div>
                    <div class="mt-1">
                        <span class="px-2 py-0.5 bg-[#8B6F47] text-white rounded text-xs font-medium">{{ ucfirst(Auth::user()->role) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center gap-2 text-[#6B5437] hover:bg-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="flex items-center gap-2 text-red-600 hover:bg-red-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
