<nav class="w-64 bg-white border-r border-gray-100 min-h-screen hidden md:block shadow-sm">
    <div class="pt-6 px-4">
        <!-- Main Menu Section -->
        <div class="mb-8">
            <h6 class="px-4 mb-3 text-xs font-bold text-gray-400 uppercase tracking-wider">
                Menu Utama
            </h6>
            <ul class="space-y-1">
                <li>
                    <a href="/dashboard" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ Request::is('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 mr-3 {{ Request::is('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                        @if(Request::is('dashboard'))
                        <svg class="w-4 h-4 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="/dashboard/posts" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ Request::is('dashboard/posts*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 mr-3 {{ Request::is('dashboard/posts*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Postingan Saya
                        @if(Request::is('dashboard/posts*'))
                        <svg class="w-4 h-4 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </a>
                </li>
            </ul>
        </div>

        @can('admin')
        <!-- Admin Menu Section -->
        <div class="border-t border-gray-100 pt-6">
            <h6 class="px-4 mb-3 text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Administrator
            </h6>
            <ul class="space-y-1">
                <li>
                    <a href="/dashboard/categories" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ Request::is('dashboard/categories*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 mr-3 {{ Request::is('dashboard/categories*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Kategori Post
                        @if(Request::is('dashboard/categories*'))
                        <svg class="w-4 h-4 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
        @endcan
    </div>
</nav>