<aside id="sidebar" class="fixed top-0 left-0 h-screen bg-slate-900 text-white sidebar-transition z-50 overflow-hidden w-[250px]">
    <div class="flex items-center justify-center h-16 border-b border-slate-800 mb-6">
        <i class="fa-solid fa-house-chimney text-blue-500 text-2xl"></i>
    </div>
    
    <nav class="space-y-1">
        <a href="/admin/dashboard" class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-chart-line"></i>
            </span>
            <span class="sidebar-text font-medium">Dashboard</span>
        </a>
        
        <a href="/admin/properties" class="sidebar-link {{ request()->is('admin/properties*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-building"></i>
            </span>
            <span class="sidebar-text font-medium">Sales Properties</span>
        </a>
        
        <a href="/admin/lands" class="sidebar-link {{ request()->is('admin/lands*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-map"></i>
            </span>
            <span class="sidebar-text font-medium">Sales Lands</span>
        </a>

        <a href="/admin/sales-construction" class="sidebar-link {{ request()->is('admin/sales-construction*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-helmet-safety"></i>
            </span>
            <span class="sidebar-text font-medium"> Construction</span>
        </a>
        
        <a href="/admin/rental-properties" class="sidebar-link {{ request()->is('admin/rental-properties*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-key"></i>
            </span>
            <span class="sidebar-text font-medium">Rental Properties</span>
        </a>
        
        <a href="/admin/rental-lands" class="sidebar-link {{ request()->is('admin/rental-lands*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-map-location-dot"></i>
            </span>
            <span class="sidebar-text font-medium">Rental Lands</span>
        </a>

        <!-- <a href="/admin/rental-construction" class="sidebar-link {{ request()->is('admin/rental-construction*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-helmet-safety"></i>
            </span>
            <span class="sidebar-text font-medium">Rental Construction</span>
        </a> -->

        <a href="/admin/blogs" class="sidebar-link {{ request()->is('admin/blogs*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-blog"></i>
            </span>
            <span class="sidebar-text font-medium">Blogs</span>
        </a>
    </nav>

    <div class="absolute bottom-4 left-0 w-full px-4 border-t border-slate-800 pt-4">
        <a href="/admin/contacts" class="sidebar-link {{ request()->is('admin/contacts*') ? 'active' : '' }}">
            <span class="w-10 flex justify-center text-xl">
                <i class="fa-solid fa-envelope"></i>
            </span>
            <span class="sidebar-text font-medium">Contacts</span>
        </a>
    </div>
</aside>
