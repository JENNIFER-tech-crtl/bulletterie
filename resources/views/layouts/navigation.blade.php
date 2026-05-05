<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <span class="text-xl font-black text-indigo-600 tracking-tighter">EVENT<span class="text-gray-900">HUB</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(Auth::user()->role === 'Admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Global Dashboard') }}
                        </x-nav-link>
                        <x-nav-link href="#">
                            {{ __('Modération') }}
                        </x-nav-link>
                    @elseif(Auth::user()->role === 'Organisateur')
                        <x-nav-link :href="route('organisateur.dashboard')" :active="request()->routeIs('organisateur.dashboard')">
                            {{ __('Mes Événements') }}
                        </x-nav-link>
                        <x-nav-link :href="route('organisateur.collaborators.index')" :active="request()->routeIs('organisateur.collaborators.*')">
                            {{ __('Mes Collaborateurs') }}
                        </x-nav-link>
                        <x-nav-link href="#">
                            {{ __('Ventes') }}
                        </x-nav-link>
                        <x-nav-link href="#">
                            {{ __('Scanner') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Mes Tickets') }}
                        </x-nav-link>
                        <x-nav-link href="/">
                            {{ __('Acheter') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Notifications Bell -->
                <div class="mr-4 relative">
                    <a href="{{ route('notifications.index') }}" class="text-gray-500 hover:text-gray-700 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C2.1 4.55 0 6.565 0 9.05v.7c0 2.227-1.137 4.195-2.811 5.372a23.848 23.848 0 005.454 1.31M14.857 17.082a23.848 23.848 0 005.454-1.31" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31M9 17.082c.165.02.33.033.495.038a22.501 22.501 0 0110.01 0c.165-.005.33-.018.495-.038a23.848 23.848 0 005.454-1.31M9 17.082c-.533 0-1.011-.194-1.378-.514C6.155 15.347 5 13.9 5 12V9c0-3.866 3.134-7 7-7s7 3.134 7 7v3c0 1.9-.155 3.347-2.622 4.568C10.011 16.888 9.533 17.082 9 17.082z" stroke="none" />
                            <path d="M14.857 17.082a23.848 23.848 0 005.454-1.31M9 17.082c-.533 0-1.011-.194-1.378-.514M9 17.082c.533 0 1.011-.194 1.378-.514M12 22a2 2 0 11-4 0h4z" stroke="none" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31M9 17.082c.165.02.33.033.495.038a22.501 22.501 0 0110.01 0c.165-.005.33-.018.495-.038a23.848 23.848 0 005.454-1.31M9 17.082c-.533 0-1.011-.194-1.378-.514C6.155 15.347 5 13.9 5 12V9c0-3.866 3.134-7 7-7s7 3.134 7 7v3c0 1.9-.155 3.347-2.622 4.568" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.082c-.533 0-1.011-.194-1.378-.514M12 22a2 2 0 11-4 0h4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31M9 17.082c.165.02.33.033.495.038a22.501 22.501 0 0110.01 0c.165-.005.33-.018.495-.038a23.848 23.848 0 005.454-1.31M9 17.082c-.533 0-1.011-.194-1.378-.514C6.155 15.347 5 13.9 5 12V9c0-3.866 3.134-7 7-7s7 3.134 7 7v3c0 1.9-.155 3.347-2.622 4.568M12 22a2 2 0 11-4 0" />
                        </svg>
                        @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <span class="mr-3 px-2 py-1 text-xs font-bold uppercase rounded bg-gray-100 text-gray-500">{{ Auth::user()->role }}</span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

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
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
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
            @if(Auth::user()->role === 'Admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Global Dashboard') }}
                </x-responsive-nav-link>
            @elseif(Auth::user()->role === 'Organisateur')
                <x-responsive-nav-link :href="route('organisateur.dashboard')" :active="request()->routeIs('organisateur.dashboard')">
                    {{ __('Mes Événements') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('organisateur.collaborators.index')" :active="request()->routeIs('organisateur.collaborators.*')">
                    {{ __('Mes Collaborateurs') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Mes Tickets') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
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
