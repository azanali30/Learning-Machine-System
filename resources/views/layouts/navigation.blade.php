<nav x-data="{ open: false }" class="glass-effect fixed top-0 left-0 right-0 z-50 border-b border-white/20">
    <!-- Primary Navigation Menu -->
    <div class="max-w-full mx-auto px-6 sm:px-8 lg:px-12">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Mobile menu button -->


                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-105">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">EduManage Pro</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:ml-12 sm:flex">
                    @php
                        $user = Auth::user();
                        $role = $user->role ?? 'student';
                    @endphp

                    <!-- Dashboard Link -->
                    <a href="{{ route('dashboard') }}"
                       class="group {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white border-white/30' : 'text-white/80 hover:text-white hover:bg-white/10' }} flex items-center gap-2 px-4 py-2.5 rounded-xl border border-transparent transition-all duration-300">
                        <i class="fas fa-home {{ request()->routeIs('dashboard') ? 'text-white' : 'text-white/70 group-hover:text-white' }} transition-colors duration-300"></i>
                        <span class="font-medium transition-colors duration-300">{{ __('Dashboard') }}</span>
                    </a>

                    @if($role === 'admin' || $role === 'teacher')
                        <!-- Students Dropdown -->
                        <div x-data="{ sOpen: false }" class="relative">
                            <button @click="sOpen = !sOpen"
                           class="group {{ request()->routeIs('students.*') ? 'bg-white/20 text-white border-white/30' : 'text-white/80 hover:text-white hover:bg-white/10' }} flex items-center gap-2 px-4 py-2.5 rounded-xl border border-transparent transition-all duration-300">
                            <i class="fas fa-users {{ request()->routeIs('students.*') ? 'text-white' : 'text-white/70 group-hover:text-white' }} transition-colors duration-300"></i>
                            <span class="font-medium transition-colors duration-300">{{ __('Students') }}</span>
                                <i class="fas fa-chevron-down text-sm ml-1 transition-all duration-300" :class="sOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="sOpen"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                                 @click.outside="sOpen = false"
                                 class="absolute left-0 mt-2 w-56 glass-effect rounded-2xl border border-white/20 py-2 z-50 shadow-2xl">
                                <a href="{{ route('students.index') }}"
                                   class="block px-4 py-3 text-sm text-white/90 hover:text-white hover:bg-white/10 flex items-center space-x-3 transition-all duration-200 rounded-lg mx-2">
                                    <i class="fas fa-list text-blue-300 w-4"></i>
                                    <span>{{ __('All Students') }}</span>
                                </a>
                                <a href="{{ route('students.create') }}"
                                   class="block px-4 py-3 text-sm text-white/90 hover:text-white hover:bg-white/10 flex items-center space-x-3 transition-all duration-200 rounded-lg mx-2">
                                    <i class="fas fa-user-plus text-green-300 w-4"></i>
                                    <span>{{ __('Add Student') }}</span>
                                </a>
                            </div>
                        </div>

                        <!-- Teachers Management (Admin only) -->
                        @if($role === 'admin')
                            <!-- Schedules Dropdown -->
                            <div x-data="{ schedOpen: false }" class="relative">
                                <button @click="schedOpen = !schedOpen" 
                                        class="group {{ request()->routeIs('schedules.*') ? 'navbar-link-active' : 'navbar-link-inactive' }} flex items-center gap-2 px-4 py-2.5 rounded-xl border border-transparent hover:border-slate-200 hover:bg-slate-50">
                                    <i class="fas fa-clock text-slate-500 group-hover:text-indigo-600"></i>
                                    <span class="font-medium text-slate-800 group-hover:text-indigo-700">{{ __('Schedules') }}</span>
                                    <i class="fas fa-chevron-down text-sm ml-1 text-slate-400 group-hover:text-indigo-600"></i>
                                </button>

                                <div x-show="schedOpen" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     @click.outside="schedOpen = false"
                                     class="absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-medium border border-gray-100 py-1 z-50">
                                    <a href="{{ route('schedules.index') }}" 
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                                        <i class="fas fa-list text-primary-500"></i>
                                        <span>{{ __('All Schedules') }}</span>
                                    </a>
                                    <a href="{{ route('schedules.create') }}" 
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                                        <i class="fas fa-plus-circle text-success-500"></i>
                                        <span>{{ __('Add Schedule') }}</span>
                                    </a>
                                </div>
                            </div>
                            <!-- Teachers Dropdown -->
                            <div x-data="{ tOpen: false }" class="relative">
                                <button @click="tOpen = !tOpen" 
                               class="group {{ request()->routeIs('teachers.*') ? 'navbar-link-active' : 'navbar-link-inactive' }} flex items-center gap-2 px-4 py-2.5 rounded-xl border border-transparent hover:border-slate-200 hover:bg-slate-50">
                                <i class="fas fa-chalkboard-teacher text-slate-500 group-hover:text-indigo-600"></i>
                                <span class="font-medium text-slate-800 group-hover:text-indigo-700">{{ __('Teachers') }}</span>   
                                    <i class="fas fa-chevron-down text-sm ml-1 text-slate-400 group-hover:text-indigo-600"></i>
                                </button>

                                <div x-show="tOpen" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     @click.outside="tOpen = false"
                                     class="absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-medium border border-gray-100 py-1 z-50">
                                    <a href="{{ route('teachers.index') }}" 
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                                        <i class="fas fa-list text-primary-500"></i>
                                        <span>{{ __('All Teachers') }}</span>
                                    </a>
                                    <a href="{{ route('teachers.create') }}" 
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                                        <i class="fas fa-user-plus text-success-500"></i>
                                        <span>{{ __('Add Teacher') }}</span>
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Attendance -->
                        <div x-data="{ dropdownOpen: false }" class="relative">
                            <button @click="dropdownOpen = !dropdownOpen" 
                                    class="group {{ request()->routeIs('attendance.*') ? 'navbar-link-active' : 'navbar-link-inactive' }} flex items-center gap-2 px-4 py-2.5 rounded-xl border border-transparent hover:border-slate-200 hover:bg-slate-50">
                                <i class="fas fa-calendar-check text-slate-500 group-hover:text-indigo-600"></i>
                                <span class="font-medium text-slate-800 group-hover:text-indigo-700">{{ __('Attendance') }}</span>
                                <i class="fas fa-chevron-down text-sm ml-1 text-slate-400 group-hover:text-indigo-600"></i>
                            </button>
                            
                            <div x-show="dropdownOpen" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 @click.outside="dropdownOpen = false"
                                 class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-medium border border-gray-100 py-1 z-50">
                                <a href="{{ route('attendance.index') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                                    <i class="fas fa-plus-circle text-success-500"></i>
                                    <span>{{ __('Take Attendance') }}</span>
                                </a>
                                <a href="{{ route('attendance.records') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                                    <i class="fas fa-history text-primary-500"></i>
                                    <span>{{ __('View Records') }}</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($role === 'student')
                        <!-- Student-specific links -->
                        <a href="{{ route('attendance.records') }}" 
                           class="{{ request()->routeIs('attendance.records') ? 'navbar-link-active' : 'navbar-link-inactive' }} flex items-center space-x-3 px-4 py-3">
                            <i class="fas fa-calendar-alt text-lg"></i>
                            <span class="font-medium">{{ __('My Attendance') }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-8 space-x-6">
               

                <!-- User Dropdown -->
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="group flex items-center gap-3 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm hover:bg-indigo-50 hover:border-indigo-200 hover:shadow transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-200/60">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center shadow-sm">
                                <span class="text-white text-base font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-slate-500 capitalize">{{ $role }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-slate-400 text-sm group-hover:text-indigo-500 transition-colors"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-slate-100 bg-white">
                            <p class="text-sm font-medium text-slate-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                        </div>
                        
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:text-indigo-600 transition-colors">
                            <i class="fas fa-user-edit w-4 h-4"></i>
                            <span>{{ __('Profile Settings') }}</span>
                        </x-dropdown-link>

                        <div class="border-t border-slate-100">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center gap-2 px-4 py-2.5 text-sm text-rose-600 hover:text-rose-700 transition-colors">
                                    <i class="fas fa-sign-out-alt w-4 h-4"></i>
                                    <span>{{ __('Log Out') }}</span>
                            </x-dropdown-link>
                        </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile menu button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center space-x-2">
                <i class="fas fa-home"></i>
                <span>{{ __('Dashboard') }}</span>
            </x-responsive-nav-link>
            
            @if($role === 'admin' || $role === 'teacher')
          <div x-data="{ studentDropdown: false }" class="relative">
    <button @click="studentDropdown = !studentDropdown" 
            class="{{ request()->routeIs('students.*') ? 'navbar-link-active' : 'navbar-link-inactive' }} flex items-center space-x-3 px-4 py-3">
        <i class="fas fa-users text-lg"></i>
        <span class="font-medium">{{ __('Students') }}</span>
        <i class="fas fa-chevron-down text-sm ml-2"></i>
    </button>
    
    <div x-show="studentDropdown" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.outside="studentDropdown = false"
         class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-medium border border-gray-100 py-1 z-50">
         
        <!-- All Students -->
        <a href="{{ route('students.index') }}" 
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
            <i class="fas fa-list text-primary-500"></i>
            <span>{{ __('All Students') }}</span>
        </a>

        <!-- Add Student -->
        <a href="{{ route('students.create') }}" 
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
            <i class="fas fa-user-plus text-success-500"></i>
            <span>{{ __('Add Student') }}</span>
        </a>
    </div>
</div>
                
                @if($role === 'admin')
                    <x-responsive-nav-link :href="route('teachers.index')" :active="request()->routeIs('teachers.*')" class="flex items-center space-x-2">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>{{ __('Teachers') }}</span>
                    </x-responsive-nav-link>
                @endif
                
                <x-responsive-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.index')" class="flex items-center space-x-2">
                    <i class="fas fa-plus-circle"></i>
                    <span>{{ __('Take Attendance') }}</span>
                </x-responsive-nav-link>
            @endif
            
            <x-responsive-nav-link :href="route('attendance.records')" :active="request()->routeIs('attendance.records')" class="flex items-center space-x-2">
                <i class="fas fa-history"></i>
                <span>{{ __('Attendance Records') }}</span>
            </x-responsive-nav-link>
        </div>

        <!-- Mobile Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-primary rounded-full flex items-center justify-center">
                    <span class="text-white font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center space-x-2">
                    <i class="fas fa-user-edit"></i>
                    <span>{{ __('Profile') }}</span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="flex items-center space-x-2 text-red-600">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>{{ __('Log Out') }}</span>    
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
