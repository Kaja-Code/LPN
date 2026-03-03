<header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 sticky top-0 z-40">
    <div class="flex items-center gap-4">
        <button id="sidebarToggle" class="text-gray-500 hover:text-gray-700 transition-colors focus:outline-none">
            <i class="fa-solid fa-bars-staggered text-xl"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800">Real Estate Admin</h1>
    </div>
    
    <div class="flex items-center gap-6">
        <!-- Profile Dropdown -->
        <div class="relative group">
            <button class="flex items-center gap-3 focus:outline-none py-2">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold admin-initial uppercase shadow-sm">
                    A
                </div>
                <span class="hidden md:block font-semibold text-gray-700 admin-name">Admin</span>
                <i class="fa-solid fa-chevron-down text-xs text-gray-400 group-hover:text-gray-600 transition-colors"></i>
            </button>
            
            <!-- Dropdown Menu -->
            <div class="absolute right-0 mt-0 w-56 bg-white border border-gray-200 rounded-xl shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 transform origin-top-right group-hover:translate-y-1">
                <div class="px-4 py-2 border-b border-gray-100 mb-1">
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Account</p>
                    <p class="text-sm font-bold text-gray-800 admin-name truncate">Admin User</p>
                </div>
                
                <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                    <i class="fa-solid fa-user-gear w-5"></i>
                    <span>Profile Settings</span>
                </a>
                
                <button onclick="openChangePasswordModal()" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition-colors text-left">
                    <i class="fa-solid fa-key w-5"></i>
                    <span>Change Password</span>
                </button>
                
                <div class="border-t border-gray-100 mt-1 pt-1">
                    <button onclick="logout()" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                        <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>
