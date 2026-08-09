<!DOCTYPE html>
<html>

<head>

    <!-- RESPONSIVE -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel')</title>

    <!-- TAILWIND -->

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- INTER FONT -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP ICON -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- STYLE -->

    <style>
    body {

        font-family:
            'Inter',
            sans-serif;

        background:
            linear-gradient(135deg,
                #f8fafc,
                #f1f5f9);
    }

    /* ================= SIDEBAR ================= */

    .glass-sidebar {

        background:
            linear-gradient(180deg,
                #0f172a 0%,
                #111827 45%,
                #020617 100%);

        border-right:
            1px solid rgba(255, 255, 255, .06);

        backdrop-filter:
            blur(20px);
    }

    /* ================= LOGO ================= */

    .logo-box {

        width: 56px;
        height: 56px;

        border-radius: 20px;

        background:
            linear-gradient(135deg,
                #ec4899,
                #8b5cf6);

        display: flex;
        align-items: center;
        justify-content: center;

        color: white;

        font-size: 1.3rem;

        font-weight: 700;

        box-shadow:
            0 15px 35px rgba(236, 72, 153, .35);
    }

    /* ================= MENU ================= */

    .menu-item {

        position: relative;

        display: flex;
        align-items: center;
        gap: 14px;

        padding: 14px 16px;

        border-radius: 18px;

        font-weight: 500;

        transition:
            .3s ease;

        color:
            #cbd5e1;
    }

    .menu-item:hover {

        background:
            rgba(255, 255, 255, .06);

        transform:
            translateX(5px);

        color:
            white;
    }

    /* ACTIVE */

    .active-menu {

        background:
            linear-gradient(135deg,
                #ec4899,
                #8b5cf6);

        color:
            white;

        box-shadow:
            0 12px 30px rgba(236, 72, 153, .35);
    }

    /* ================= NAVBAR ================= */

    .glass-nav {

        background:
            rgba(255, 255, 255, .72);

        backdrop-filter:
            blur(18px);

        border-bottom:
            1px solid rgba(255, 255, 255, .25);
    }

    /* ================= NAV BUTTON ================= */

    .nav-btn {

        padding:
            10px 18px;

        border-radius:
            16px;

        background:
            rgba(255, 255, 255, .9);

        border:
            1px solid rgba(226, 232, 240, 1);

        transition:
            .3s ease;

        font-size:
            .9rem;

        font-weight:
            500;
    }

    .nav-btn:hover {

        transform:
            translateY(-2px);

        box-shadow:
            0 10px 25px rgba(0, 0, 0, .08);
    }

    /* ================= CONTENT CARD ================= */

    .content-card {

        background:
            rgba(255, 255, 255, .85);

        backdrop-filter:
            blur(18px);

        border:
            1px solid rgba(255, 255, 255, .4);

        box-shadow:
            0 10px 40px rgba(15, 23, 42, .06);
    }

    /* ================= SCROLLBAR ================= */

    ::-webkit-scrollbar {

        width: 6px;
    }

    ::-webkit-scrollbar-thumb {

        background:
            #475569;

        border-radius:
            999px;
    }

    /* ================= ANIMATION ================= */

    .fade-in {

        animation:
            fadeIn .4s ease;
    }

    @keyframes fadeIn {

        from {

            opacity: 0;
            transform: translateY(10px);
        }

        to {

            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>

</head>

<body class="text-gray-800 overflow-x-hidden">

    <!-- ================= MOBILE OVERLAY ================= -->

    <div id="overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-30 hidden md:hidden"
        onclick="toggleSidebar()">
    </div>

    <!-- ================= SIDEBAR ================= -->

    <aside id="sidebar" class="glass-sidebar fixed top-0 left-0 h-screen w-72
        text-gray-300 p-6 shadow-2xl z-40
        -translate-x-full md:translate-x-0
        transition-transform duration-300 overflow-y-auto">

        <!-- LOGO -->

        <div class="flex items-center gap-4 mb-10">

            <!-- ICON -->

            <div class="logo-box">

                M

            </div>

            <!-- TEXT -->

            <div>

                <h1 class="text-white font-bold text-lg">

                    Makeup Admin

                </h1>

                <p class="text-xs text-gray-400 mt-1">

                    Beauty Dashboard

                </p>

            </div>

        </div>

        <!-- MENU -->

        <nav class="space-y-2 text-sm">

            <!-- DASHBOARD -->

            <a href="/admin" class="menu-item
                {{ request()->is('admin') ? 'active-menu' : '' }}">

                <i class="bi bi-grid-fill text-lg"></i>

                <span>Dashboard</span>

            </a>

            @if(
            Auth::user()->hasPermission('view_reservation') ||
            Auth::user()->hasPermission('create_reservation') ||
            Auth::user()->hasPermission('update_reservation') ||
            Auth::user()->hasPermission('delete_reservation')
            )
            <a href="/admin/reservation"
                class="menu-item {{ request()->is('admin/reservation*') ? 'active-menu' : '' }}">

                <i class="bi bi-calendar-check-fill text-lg"></i>
                <span>Reservasi</span>

            </a>
            @endif


            {{-- ========================= --}}
            {{-- SERVICE --}}
            {{-- ========================= --}}
            @if(
            Auth::user()->hasPermission('view_service') ||
            Auth::user()->hasPermission('create_service') ||
            Auth::user()->hasPermission('update_service') ||
            Auth::user()->hasPermission('delete_service')
            )
            <a href="/admin/service" class="menu-item {{ request()->is('admin/service*') ? 'active-menu' : '' }}">

                <i class="bi bi-stars text-lg"></i>
                <span>Service</span>

            </a>
            @endif

            @if(
            Auth::user()->hasPermission('view_category') ||
            Auth::user()->hasPermission('create_category') ||
            Auth::user()->hasPermission('update_category') ||
            Auth::user()->hasPermission('delete_category')
            )
            <a href="/admin/category" class="menu-item {{ request()->is('admin/category*') ? 'active-menu' : '' }}">

                <i class="bi bi-folder-fill text-lg"></i>
                <span>Category</span>

            </a>
            @endif

            <div class="border-t border-white/10 my-5"></div>

            @if(
            Auth::user()->hasPermission('view_user') ||
            Auth::user()->hasPermission('create_user') ||
            Auth::user()->hasPermission('update_user') ||
            Auth::user()->hasPermission('delete_user')
            )
            <a href="/admin/user" class="menu-item {{ request()->is('admin/user*') ? 'active-menu' : '' }}">

                <i class="bi bi-people-fill text-lg"></i>
                <span>User</span>

            </a>
            @endif

            @if(
            Auth::user()->hasPermission('view_role') ||
            Auth::user()->hasPermission('create_role') ||
            Auth::user()->hasPermission('update_role') ||
            Auth::user()->hasPermission('delete_role')
            )
            <a href="/admin/role" class="menu-item {{ request()->is('admin/role*') ? 'active-menu' : '' }}">

                <i class="bi bi-shield-lock-fill text-lg"></i>
                <span>Role</span>

            </a>
            @endif

            @if(
            Auth::user()->hasPermission('view_permission') ||
            Auth::user()->hasPermission('create_permission') ||
            Auth::user()->hasPermission('update_permission') ||
            Auth::user()->hasPermission('delete_permission')
            )
            <a href="/admin/permission" class="menu-item {{ request()->is('admin/permission*') ? 'active-menu' : '' }}">

                <i class="bi bi-key-fill text-lg"></i>
                <span>Permission</span>

            </a>
            @endif

            @if(
            Auth::user()->hasPermission('view_report') ||
            Auth::user()->hasPermission('export_report')
            )
            <a href="/admin/report" class="menu-item {{ request()->is('admin/report*') ? 'active-menu' : '' }}">

                <i class="bi bi-bar-chart-fill text-lg"></i>
                <span>Laporan</span>

            </a>
            @endif

            <div class="border-t border-white/10 my-5"></div>

            <!-- LOGOUT -->

            <a href="/logout" class="flex items-center justify-center gap-2
                bg-white text-gray-900
                py-3 rounded-2xl
                font-semibold hover:bg-gray-100
                transition">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </a>

        </nav>

    </aside>

    <!-- ================= MAIN ================= -->

    <div class="md:ml-72 fade-in">

        <!-- ================= NAVBAR ================= -->

        <nav class="glass-nav fixed top-0 md:left-72 left-0 right-0
            px-5 md:px-8 py-4
            flex justify-between items-center
            z-30">

            <!-- LEFT -->

            <div class="flex items-center gap-4">

                <!-- MOBILE BUTTON -->

                <button onclick="toggleSidebar()" class="md:hidden text-2xl">

                    <i class="bi bi-list"></i>

                </button>

                <!-- TITLE -->

                <div>

                    <h2 class="font-bold text-gray-800 text-lg">

                        @yield('title')

                    </h2>

                    <p class="text-xs text-gray-500">

                        Welcome back 👋

                    </p>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="flex items-center gap-3">

                <!-- PROFILE -->

                <div class="hidden md:flex items-center gap-3">

                    <div class="text-right">

                        <p class="font-semibold text-sm">

                            {{ Auth::user()->name }}

                        </p>

                        <p class="text-xs text-gray-500">

                            Administrator

                        </p>

                    </div>

                    <div class="w-11 h-11 rounded-full
                        bg-gradient-to-br from-pink-500 to-purple-600
                        flex items-center justify-center
                        text-white font-bold shadow-lg">

                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                    </div>

                </div>

                <!-- HOME -->

                <a href="#" class="nav-btn">

                    Home

                </a>

            </div>

        </nav>

        <!-- ================= CONTENT ================= -->

        <main class="pt-32 md:pt-24 p-4 md:p-6">

            <div class="content-card rounded-3xl p-4 md:p-6 overflow-x-auto">

                @yield('content')

            </div>

        </main>

    </div>

    <!-- ================= SCRIPT ================= -->

    <script>
    function toggleSidebar() {

        const sidebar =
            document.getElementById('sidebar');

        const overlay =
            document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');

        overlay.classList.toggle('hidden');
    }
    </script>

</body>

</html>