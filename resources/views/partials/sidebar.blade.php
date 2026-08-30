<div id="sidebar" class="w-64 bg-gradient-to-b from-purple-800 via-purple-900 to-indigo-950 text-white h-screen fixed md:sticky top-0 z-20 transition-all duration-300 shadow-2xl no-scrollbar flex flex-col hidden md:flex border-r border-purple-700/30">
    <!-- Header Sidebar -->
    <div class="p-6 flex items-center space-x-3 border-b border-purple-700/30">
        <div class="h-11 w-11 rounded-xl bg-gradient-to-tr from-purple-500 to-indigo-400 flex items-center justify-center text-white shadow-lg shadow-purple-500/30 ring-2 ring-white/20">
            <i class="fas fa-child text-xl"></i>
        </div>
        <div>
            <h2 class="text-lg font-extrabold tracking-wide text-white font-heading">
                DayCare <span class="text-purple-300 font-normal text-xs block opacity-90">Management</span>
            </h2>
        </div>
    </div>

    <!-- Sidebar Content -->
    <div class="sidebar-content px-4 py-6 flex-grow overflow-y-auto space-y-1.5">

        <!-- Dashboard Utama -->
        <a href="{{ route('dashboard') }}" class="w-full px-4 py-3 text-left font-medium text-sm rounded-xl flex items-center transition-all duration-200 
        {{ Request::route()->getName() == 'dashboard' ? 'bg-white text-purple-900 shadow-lg shadow-purple-950/20 font-semibold scale-[1.02]' : 'text-purple-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-house mr-3.5 text-base {{ Request::route()->getName() == 'dashboard' ? 'text-purple-700' : 'text-purple-300' }}"></i>
            <span>Dashboard Utama</span>
        </a>

        @if (Auth::user() && Auth::user()->role === 'admin')
            <!-- Section Title -->
            <div class="text-purple-300 uppercase text-[10px] tracking-wider font-bold mt-6 mb-2 px-3 opacity-75">
                Menu Admin
            </div>

            <!-- Dashboard Anak -->
            <a href="{{ route('dashboardanak') }}" class="w-full px-4 py-3 text-left font-medium text-sm rounded-xl flex items-center transition-all duration-200 
            {{ Request::route()->getName() == 'dashboardanak' ? 'bg-white text-purple-900 shadow-lg shadow-purple-950/20 font-semibold scale-[1.02]' : 'text-purple-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-child mr-3.5 text-base {{ Request::route()->getName() == 'dashboardanak' ? 'text-purple-700' : 'text-purple-300' }}"></i>
                <span>Dashboard Anak</span>
            </a>

            <!-- Dashboard User -->
            <a href="{{ route('dashboardadmin') }}" class="w-full px-4 py-3 text-left font-medium text-sm rounded-xl flex items-center transition-all duration-200 
            {{ Request::route()->getName() == 'dashboardadmin' ? 'bg-white text-purple-900 shadow-lg shadow-purple-950/20 font-semibold scale-[1.02]' : 'text-purple-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-users-gear mr-3.5 text-base {{ Request::route()->getName() == 'dashboardadmin' ? 'text-purple-700' : 'text-purple-300' }}"></i>
                <span>Dashboard User</span>
            </a>
        @endif

        <div class="text-purple-300 uppercase text-[10px] tracking-wider font-bold mt-6 mb-2 px-3 opacity-75">
            Akun
        </div>

        <!-- Pengaturan -->
        <a href="{{ route('user.settings') }}" class="w-full px-4 py-3 text-left font-medium text-sm rounded-xl flex items-center transition-all duration-200 
        {{ Request::route()->getName() == 'user.settings' ? 'bg-white text-purple-900 shadow-lg shadow-purple-950/20 font-semibold scale-[1.02]' : 'text-purple-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-gear mr-3.5 text-base {{ Request::route()->getName() == 'user.settings' ? 'text-purple-700' : 'text-purple-300' }}"></i>
            <span>Pengaturan</span>
        </a>
    </div>

    <!-- User Profile & Logout at bottom -->
    <div class="p-4 border-t border-purple-700/30 bg-purple-950/40">
        <div class="flex items-center space-x-3 mb-3 px-2">
            <div class="h-9 w-9 rounded-full bg-purple-500/20 ring-2 ring-purple-400/30 flex items-center justify-center text-purple-200 font-bold text-sm">
                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                <p class="text-[11px] text-purple-300 capitalize truncate">{{ Auth::user()->role ?? 'User' }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full bg-white/10 hover:bg-rose-600/80 text-purple-100 hover:text-white border border-white/10 hover:border-transparent transition-all duration-200 text-xs font-semibold py-2.5 rounded-xl flex items-center justify-center space-x-2">
                <i class="fas fa-right-from-bracket text-sm"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

<!-- Mobile Navbar -->
<div class="md:hidden fixed top-0 left-0 right-0 bg-purple-900/95 backdrop-blur-md shadow-md z-30 border-b border-purple-700/30">
    <div class="flex items-center justify-between px-4 py-3">
        <!-- Toggle Button -->
        <button id="menuToggle" class="text-white p-2 rounded-xl hover:bg-white/10 transition-all focus:outline-none">
            <i id="menuIcon" class="fas fa-bars text-lg transition-transform duration-300"></i>
        </button>

        <!-- Logo/Title -->
        <div class="flex items-center space-x-2">
            <div class="h-8 w-8 rounded-lg bg-gradient-to-tr from-purple-500 to-indigo-400 flex items-center justify-center text-white">
                <i class="fas fa-child text-sm"></i>
            </div>
            <h2 class="text-base font-bold text-white font-heading">
                DayCare
            </h2>
        </div>

        <div class="w-8"></div>
    </div>
</div>

<!-- Mobile Menu (Dropdown) -->
<div id="mobileMenu" class="fixed md:hidden top-14 left-0 right-0 bg-purple-950/95 backdrop-blur-xl shadow-2xl z-20 max-h-0 overflow-hidden transition-all duration-300 border-b border-purple-700/30">
    <div class="p-4 space-y-2 text-sm">
        <a href="{{ route('dashboard') }}" class="w-full px-4 py-3 text-left font-medium rounded-xl flex items-center transition-all 
            {{ Request::route()->getName() == 'dashboard' ? 'bg-white text-purple-900 font-semibold' : 'text-purple-100 hover:bg-white/10' }}">
            <i class="fas fa-house mr-3 {{ Request::route()->getName() == 'dashboard' ? 'text-purple-700' : 'text-purple-300' }}"></i>
            Dashboard Utama
        </a>

        @if (Auth::user() && Auth::user()->role === 'admin')
            <div class="text-purple-400 uppercase text-[10px] tracking-wider font-bold pt-2 px-2">Menu Admin</div>

            <a href="{{ route('dashboardanak') }}" class="w-full px-4 py-3 text-left font-medium rounded-xl flex items-center transition-all 
                {{ Request::route()->getName() == 'dashboardanak' ? 'bg-white text-purple-900 font-semibold' : 'text-purple-100 hover:bg-white/10' }}">
                <i class="fas fa-child mr-3 {{ Request::route()->getName() == 'dashboardanak' ? 'text-purple-700' : 'text-purple-300' }}"></i>
                Dashboard Anak
            </a>

            <a href="{{ route('dashboardadmin') }}" class="w-full px-4 py-3 text-left font-medium rounded-xl flex items-center transition-all 
                {{ Request::route()->getName() == 'dashboardadmin' ? 'bg-white text-purple-900 font-semibold' : 'text-purple-100 hover:bg-white/10' }}">
                <i class="fas fa-users-gear mr-3 {{ Request::route()->getName() == 'dashboardadmin' ? 'text-purple-700' : 'text-purple-300' }}"></i>
                Dashboard User
            </a>
        @endif

        <a href="{{ route('user.settings') }}" class="w-full px-4 py-3 text-left font-medium rounded-xl flex items-center transition-all 
            {{ Request::route()->getName() == 'user.settings' ? 'bg-white text-purple-900 font-semibold' : 'text-purple-100 hover:bg-white/10' }}">
            <i class="fas fa-gear mr-3 {{ Request::route()->getName() == 'user.settings' ? 'text-purple-700' : 'text-purple-300' }}"></i>
            Pengaturan
        </a>

        <form action="{{ route('logout') }}" method="POST" class="pt-2">
            @csrf
            <button type="submit" class="w-full py-2.5 bg-rose-600/80 hover:bg-rose-600 text-white font-semibold rounded-xl flex items-center justify-center space-x-2 transition-all">
                <i class="fas fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

<!-- Overlay -->
<div id="mobileOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-10 hidden md:hidden"></div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const mobileMenu = document.getElementById("mobileMenu");
        const mobileOverlay = document.getElementById("mobileOverlay");
        const toggleBtn = document.getElementById("menuToggle");
        const menuIcon = document.getElementById("menuIcon");
        let isOpen = false;

        function toggleMobileMenu() {
            if (mobileMenu && mobileOverlay) {
                if (mobileMenu.classList.contains("max-h-0")) {
                    mobileMenu.classList.remove("max-h-0");
                    mobileMenu.classList.add("max-h-screen");
                    mobileOverlay.classList.remove("hidden");
                    isOpen = true;
                } else {
                    mobileMenu.classList.add("max-h-0");
                    mobileMenu.classList.remove("max-h-screen");
                    mobileOverlay.classList.add("hidden");
                    isOpen = false;
                }
            }

            if (menuIcon) {
                menuIcon.classList.toggle("fa-bars", !isOpen);
                menuIcon.classList.toggle("fa-xmark", isOpen);
            }
        }

        if (toggleBtn) toggleBtn.addEventListener("click", toggleMobileMenu);
        if (mobileOverlay) mobileOverlay.addEventListener("click", toggleMobileMenu);

        window.addEventListener("resize", function () {
            if (window.innerWidth >= 768) {
                if (mobileMenu) {
                    mobileMenu.classList.add("max-h-0");
                    mobileMenu.classList.remove("max-h-screen");
                }
                if (mobileOverlay) mobileOverlay.classList.add("hidden");
            }
        });
    });
</script>
