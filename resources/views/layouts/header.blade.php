<header class="flex items-center justify-between lg:justify-end bg-white p-6 shadow-lg z-50">
    <button onclick="toggleSidebar()" class="lg:hidden text-black hover:text-blue-400 transition px-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
    <div class="relative group">
        <button id="btn_show_profile"
            class="px-2 py-1 bg-indigo-500 text-white rounded hover:bg-indigo-600 focus:outline-none">
            {{ auth()->user()->name }}
        </button>
        <div class="absolute border border-gray-200 right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 hidden"
            id="profile-dropdown">
            <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
        </div>
    </div>
</header>
