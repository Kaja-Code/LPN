<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: '#111827',
                        'dark-lighter': '#1f2937',
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer components {
            .sidebar-transition {
                @apply transition-all duration-300 ease-in-out;
            }
            .sidebar-link {
                @apply flex items-center px-4 py-3 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg mx-2 my-1 sidebar-transition;
            }
            .sidebar-link.active {
                @apply text-white bg-blue-600;
            }
            .sidebar-collapsed-width {
                width: 70px;
            }
            .sidebar-expanded-width {
                width: 250px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans text-gray-900 overflow-x-hidden">

    <!-- Sidebar -->
    @include('admin.layouts.sidebar')

    <!-- Main Content Wrapper -->
    <div id="contentWrapper" class="sidebar-transition flex flex-col min-h-screen ml-[250px]">
        
        <!-- Header -->
        @include('admin.layouts.header')

        <!-- Main Content Area -->
        <main class="flex-grow p-6 pb-20">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('admin.layouts.footer')

    </div>

    <!-- Change Password Modal -->
    <div id="passwordModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeChangePasswordModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 transform transition-all">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Change Password</h3>
                <button onclick="closeChangePasswordModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <form id="changePasswordForm" onsubmit="handlePasswordChange(event)" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="new_password" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>

                <div id="passwordError" class="hidden p-3 bg-red-50 text-red-600 text-sm rounded-lg"></div>
                <div id="passwordSuccess" class="hidden p-3 bg-green-50 text-green-600 text-sm rounded-lg"></div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeChangePasswordModal()" 
                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="submitPasswordBtn"
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                        <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Global Logout Form -->
    <form id="global-logout-form" action="{{ route('admin.logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <script>
        const sidebar = document.getElementById('sidebar');
        const contentWrapper = document.getElementById('contentWrapper');
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebarText = document.querySelectorAll('.sidebar-text');
        const adminFooter = document.getElementById('adminFooter');

        function updateLayout() {
            const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (isCollapsed) {
                sidebar?.classList.remove('w-[250px]');
                sidebar?.classList.add('w-[70px]');
                contentWrapper?.classList.remove('ml-[250px]');
                contentWrapper?.classList.add('ml-[70px]');
                sidebarText.forEach(el => el.classList.add('hidden'));
                if(adminFooter) adminFooter.style.width = 'calc(100% - 70px)';
            } else {
                sidebar?.classList.add('w-[250px]');
                sidebar?.classList.remove('w-[70px]');
                contentWrapper?.classList.add('ml-[250px]');
                contentWrapper?.classList.remove('ml-[70px]');
                sidebarText.forEach(el => el.classList.remove('hidden'));
                if(adminFooter) adminFooter.style.width = 'calc(100% - 250px)';
            }
        }

        // Initialize layout
        updateLayout();

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
                localStorage.setItem('sidebar-collapsed', !isCollapsed);
                updateLayout();
            });
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                document.getElementById('global-logout-form').submit();
            }
        }

        function openChangePasswordModal() {
            document.getElementById('passwordModal').classList.remove('hidden');
            document.getElementById('changePasswordForm').reset();
            hideMessages();
        }

        function closeChangePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
        }

        function hideMessages() {
            document.getElementById('passwordError').classList.add('hidden');
            document.getElementById('passwordSuccess').classList.add('hidden');
        }

        async function handlePasswordChange(e) {
            e.preventDefault();
            hideMessages();
            
            const btn = document.getElementById('submitPasswordBtn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Processing...';

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);

            try {
                const response = await fetch('/api/admin/change-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(data),
                    credentials: 'include'
                });

                const result = await response.json();

                if (response.ok) {
                    document.getElementById('passwordSuccess').innerText = result.message;
                    document.getElementById('passwordSuccess').classList.remove('hidden');
                    setTimeout(closeChangePasswordModal, 2000);
                } else {
                    let errorMsg = result.message || 'Validation failed';
                    if (result.errors) {
                        errorMsg = Object.values(result.errors).flat().join('<br>');
                    }
                    document.getElementById('passwordError').innerHTML = errorMsg;
                    document.getElementById('passwordError').classList.remove('hidden');
                }
            } catch (error) {
                document.getElementById('passwordError').innerText = 'Something went wrong. Please try again.';
                document.getElementById('passwordError').classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        // Fetch Admin Info with cache busting
        fetch("/api/admin/dashboard?cb=" + Date.now(), {
            credentials: 'include',
            headers: {
                'Accept': 'application/json'
            }
        })
            .then(res => {
                if (res.status === 401) window.location = "/admin";
                return res.json();
            })
            .then(data => {
                console.log("Admin Data:", data);
                if (data.admin) {
                    const nameElements = document.querySelectorAll('.admin-name');
                    const initialElements = document.querySelectorAll('.admin-initial');
                    
                    nameElements.forEach(el => {
                        el.innerText = data.admin.name || 'Admin';
                    });
                    
                    initialElements.forEach(el => {
                        const name = data.admin.name || 'A';
                        el.innerText = name.charAt(0).toUpperCase();
                    });
                }
            })
            .catch(err => console.error("Failed to fetch admin info:", err));
    </script>
    @stack('scripts')
</body>
</html>
