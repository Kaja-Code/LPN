<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --sidebar-width: 240px;
            --sidebar-collapsed-width: 70px;
            --header-height: 60px;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            transition: all 0.3s ease;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: #1f2937;
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #cbd5e1;
            padding: 12px 0;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: #374151;
            color: white;
        }

        .sidebar a .icon {
            min-width: var(--sidebar-collapsed-width);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .sidebar a span.text {
            margin-left: 0;
            transition: opacity 0.3s ease;
            opacity: 1;
        }

        .sidebar.collapsed a span.text {
            opacity: 0;
            pointer-events: none;
            width: 0;
        }

        .content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .content-wrapper.full-width {
            margin-left: var(--sidebar-collapsed-width);
        }

        .header {
            background: #111827;
            color: white;
            padding: 0 20px;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-icon {
            width: 32px;
            height: 32px;
            background: #374151;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .toggle-btn {
            cursor: pointer;
            font-size: 20px;
            color: white;
            background: none;
            border: none;
            padding: 5px;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        footer {
            background: white;
            padding: 15px 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 0.875rem;
        }
    </style>
    @stack('styles')
</head>

<body>

@include('admin.layouts.sidebar')

<div class="content-wrapper" id="contentWrapper">

    @include('admin.layouts.header')

    <div class="main-content">
        @yield('content')
    </div>

    @include('admin.layouts.footer')

</div>

<form id="global-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script>
// Sidebar Toggle logic
const sidebar = document.getElementById('sidebar');
const contentWrapper = document.getElementById('contentWrapper');
const toggleBtn = document.getElementById('sidebarToggle');

// Check local storage for preference
if (localStorage.getItem('sidebar-collapsed') === 'true') {
    sidebar.classList.add('collapsed');
    contentWrapper.classList.add('full-width');
}

if(toggleBtn) {
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        contentWrapper.classList.toggle('full-width');
        localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
    });
}

function logout() {
    if(confirm('Are you sure you want to logout?')) {
        document.getElementById('global-logout-form').submit();
    }
}

// load admin info
fetch("/api/admin/dashboard")
.then(res => {
    if(res.status === 401){
        window.location = "/admin";
    }
    return res.json();
})
.then(data => {
    if(data.admin){
        const adminNameEl = document.getElementById("adminName");
        if(adminNameEl){
            adminNameEl.innerText = data.admin.name;
        }
        const adminInitialEl = document.getElementById("adminInitial");
        if(adminInitialEl){
            adminInitialEl.innerText = data.admin.name.charAt(0).toUpperCase();
        }
    }
});
</script>
@stack('scripts')

</body>
</html>
