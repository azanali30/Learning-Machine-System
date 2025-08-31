<!-- Glass Effect Sidebar -->
<div class="fixed top-0 left-0 h-screen z-40 w-64 glass-effect border-r border-white/20 transform transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col"
     :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }">

    <!-- Header spacer to account for fixed navigation -->
    <div class="h-20 flex-shrink-0"></div>

    <!-- Close button for mobile -->


    <!-- User Profile Section -->
    <div class="px-6 py-6 border-b border-white/10 bg-white/5 flex-shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                <span class="text-white font-semibold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-white/70 truncate">{{ ucfirst(Auth::user()->role) }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white border-r-2 border-blue-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-home w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-blue-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Dashboard</span>
        </a>

        <!-- Classes -->
        <a href="{{ route('classes.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('classes.*') ? 'bg-white/20 text-white border-r-2 border-emerald-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-school w-5 h-5 mr-3 {{ request()->routeIs('classes.*') ? 'text-emerald-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Classes</span>
        </a>

        <!-- Teachers -->
        <a href="{{ route('teachers.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('teachers.*') ? 'bg-white/20 text-white border-r-2 border-purple-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-chalkboard-teacher w-5 h-5 mr-3 {{ request()->routeIs('teachers.*') ? 'text-purple-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Teachers</span>
        </a>

        <!-- Students -->
        <a href="{{ route('students.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('students.*') ? 'bg-white/20 text-white border-r-2 border-orange-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-user-graduate w-5 h-5 mr-3 {{ request()->routeIs('students.*') ? 'text-orange-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Students</span>
        </a>

        <!-- Divider -->
        <div class="border-t border-white/10 my-4"></div>

        <!-- Assignments -->
        <a href="{{ route('assignments.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 text-white/80 hover:text-white hover:bg-white/10">
            <i class="fas fa-tasks w-5 h-5 mr-3 text-white/70 group-hover:text-white"></i>
            <span>Assignments</span>
            <span class="ml-auto px-2 py-1 text-xs bg-blue-500/80 text-white rounded-full font-medium">Soon</span>
        </a>

        <!-- Results -->
        <a href="{{ route('results.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 text-white/80 hover:text-white hover:bg-white/10">
            <i class="fas fa-chart-bar w-5 h-5 mr-3 text-white/70 group-hover:text-white"></i>
            <span>Results</span>
            <span class="ml-auto px-2 py-1 text-xs bg-green-500/80 text-white rounded-full font-medium">New</span>
        </a>

        <!-- Events -->
        <a href="{{ route('events.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 text-white/80 hover:text-white hover:bg-white/10">
            <i class="fas fa-calendar-star w-5 h-5 mr-3 text-white/70 group-hover:text-white"></i>
            <span>Events</span>
        </a>

        <!-- Divider -->
        <div class="border-t border-white/10 my-4"></div>

        <!-- Attendance -->
        <a href="{{ route('attendance.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('attendance.*') ? 'bg-white/20 text-white border-r-2 border-indigo-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-calendar-check w-5 h-5 mr-3 {{ request()->routeIs('attendance.*') ? 'text-indigo-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Attendance</span>
        </a>

        <!-- Schedules -->
        <a href="{{ route('schedules.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('schedules.*') ? 'bg-white/20 text-white border-r-2 border-cyan-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-calendar-alt w-5 h-5 mr-3 {{ request()->routeIs('schedules.*') ? 'text-cyan-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Schedules</span>
        </a>

        <!-- Activities -->
        <a href="{{ route('activities.index') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('activities.*') ? 'bg-white/20 text-white border-r-2 border-pink-400' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
            <i class="fas fa-chart-line w-5 h-5 mr-3 {{ request()->routeIs('activities.*') ? 'text-pink-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Activities</span>
        </a>
    </nav>

    <!-- Sidebar Footer -->
    <div class="px-3 py-4 border-t border-white/10 flex-shrink-0">
        <!-- Profile -->
        <a href="{{ route('profile.edit') }}"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 {{ request()->routeIs('profile.*') ? 'bg-white/20 text-white border-r-2 border-gray-400' : 'text-white/80 hover:text-white hover:bg-white/10' }} mb-2">
            <i class="fas fa-user w-5 h-5 mr-3 {{ request()->routeIs('profile.*') ? 'text-gray-400' : 'text-white/70 group-hover:text-white' }}"></i>
            <span>Profile</span>
        </a>

        <!-- Settings -->
        <a href="#"
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 text-white/80 hover:text-white hover:bg-white/10 mb-3">
            <i class="fas fa-cog w-5 h-5 mr-3 text-white/70 group-hover:text-white"></i>
            <span>Settings</span>
        </a>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-150 text-red-300 hover:text-white hover:bg-red-500/20 border border-red-500/30 hover:border-red-500/50">
                <i class="fas fa-sign-out-alt w-5 h-5 mr-3"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

<!-- Mobile sidebar overlay -->
<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-30 bg-black bg-opacity-50 lg:hidden"
     @click="sidebarOpen = false"></div>


