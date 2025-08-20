<div id="sidebar"
    class="h-full fixed lg:sticky top-0 left-0 z-50 w-64 bg-gradient-to-br from-slate-900
    via-purple-900 to-slate-900 min-h-screen text-white transition-transform duration-300 transform -translate-x-full
    lg:translate-x-0">
    <div class="p-6 h-full">
        <div class="mb-8">
            <h1 class="text-2xl text-center font-bold text-white">Admin</h1>
        </div>

        <nav class="space-y-2 h-full">
            @if (Auth::user()->hasPermission('view_dashboard'))
                <a href="{{ route('dashboard') }}"
                    class="flex items-center space-x-3 p-3 rounded-lg transition-all
            {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            @endif
            @if (Auth::user()->hasPermission('view_user'))
                <a href="{{ route('user.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-lg transition-all
            {{ request()->routeIs('user.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Users</span>
                </a>
            @endif
            @if (Auth::user()->hasPermission('view_permission'))
                <a href="{{ route('permission.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-lg transition-all
                {{ request()->routeIs('permission.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Permission</span>
                </a>
            @endif

            @if (Auth::user()->hasPermission('view_role'))
                <a href="{{ route('role.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-lg transition-all
                {{ request()->routeIs('role.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h-4v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2H0V16a8 8 0 018-8h8a8 8 0 018 8v4z" />
                    </svg>
                    <span>Roles</span>
                </a>
            @endif

            @if (Auth::user()->hasPermission('view_category'))
                <a href="{{ route('category.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-lg transition-all
                {{ request()->routeIs('category.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Categories</span>
                </a>
            @endif

            @if (Auth::user()->hasPermission('view_article'))
                <a href="{{ route('article.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-lg transition-all
                {{ request()->routeIs('article.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Articles</span>
                </a>
            @endif
            <a href="{{ route('profile.edit') }}"
                class="flex items-center space-x-3 p-3 rounded-lg transition-all
                {{ request()->routeIs('profile.edit') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>Profile</span>
            </a>


        </nav>
    </div>
</div>
