<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title','Owner Panel')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- ICON -->

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
    * {
        font-family: 'Inter', sans-serif;
    }

    body {

        background:
            radial-gradient(circle at top left,
                rgba(59, 130, 246, .12),
                transparent 30%),

            radial-gradient(circle at bottom right,
                rgba(99, 102, 241, .12),
                transparent 30%),

            linear-gradient(to bottom right,
                #f8fafc,
                #eef2ff);

        overflow-x: hidden;
    }

    /* ================= FLOATING NAVBAR ================= */

    .navbar {

        height: 72px;

        background:
            rgba(255, 255, 255, .72);

        backdrop-filter:
            blur(18px);

        border:
            1px solid rgba(255, 255, 255, .35);

        box-shadow:
            0 10px 40px rgba(15, 23, 42, .08);
    }

    /* ================= SIDEBAR ================= */

    .sidebar {

        width: 290px;

        background:
            linear-gradient(180deg,
                rgba(15, 23, 42, .98) 0%,
                rgba(17, 24, 39, .98) 45%,
                rgba(30, 41, 59, .98) 100%);

        backdrop-filter:
            blur(18px);
    }

    /* ================= MENU ================= */

    .menu-item {

        position: relative;

        overflow: hidden;

        transition:
            all .25s ease;
    }

    .menu-item:hover {

        transform:
            translateX(4px);

        background:
            rgba(255, 255, 255, .08);
    }

    .menu-item::before {

        content: '';

        position: absolute;

        inset: 0;

        background:
            linear-gradient(90deg,
                rgba(59, 130, 246, .15),
                transparent);

        opacity: 0;

        transition: .25s ease;
    }

    .menu-item:hover::before {

        opacity: 1;
    }

    .active-menu {

        background:
            linear-gradient(90deg,
                rgba(59, 130, 246, .22),
                rgba(59, 130, 246, .05));

        border-left:
            4px solid #60a5fa;

        box-shadow:
            inset 0 0 18px rgba(59, 130, 246, .18);
    }

    /* ================= MOBILE DROPDOWN ================= */

    .mobile-dropdown {

        background:
            rgba(15, 23, 42, .88);

        backdrop-filter:
            blur(20px);

        border:
            1px solid rgba(255, 255, 255, .08);

        animation:
            dropdown .2s ease;
    }

    @keyframes dropdown {

        from {

            opacity: 0;

            transform:
                translateY(-10px) scale(.96);
        }

        to {

            opacity: 1;

            transform:
                translateY(0) scale(1);
        }
    }

    /* ================= FLOATING EFFECT ================= */

    .floating {

        animation:
            floating 4s ease-in-out infinite;
    }

    @keyframes floating {

        0%,
        100% {

            transform:
                translateY(0);
        }

        50% {

            transform:
                translateY(-4px);
        }
    }

    /* ================= SCROLLBAR ================= */

    ::-webkit-scrollbar {

        width: 6px;
    }

    ::-webkit-scrollbar-thumb {

        background:
            #94a3b8;

        border-radius:
            999px;
    }

    /* ================= GLOW ================= */

    .glow {

        box-shadow:
            0 0 30px rgba(59, 130, 246, .18);
    }
    </style>

</head>

<body>

    <div class="min-h-screen flex">

        <!-- ================= SIDEBAR ================= -->

        <aside class="sidebar hidden lg:flex
            flex-col
            h-screen
            sticky top-0
            text-white
            p-6
            shadow-2xl">

            <!-- LOGO -->

            <div class="mb-10">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14
                        rounded-3xl
                        bg-gradient-to-br
                        from-blue-500 to-indigo-600
                        flex items-center justify-center
                        text-white
                        shadow-xl glow">

                        <i data-lucide="briefcase"></i>

                    </div>

                    <div>

                        <h1 class="text-3xl
                            font-extrabold">

                            Owner Panel

                        </h1>

                        <p class="text-gray-400 text-sm">

                            Premium Dashboard

                        </p>

                    </div>

                </div>

            </div>

            <!-- MENU -->

            <nav class="space-y-3 flex-1 text-sm font-medium">

                {{-- ================= DASHBOARD ================= --}}

                <a href="/owner" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl
        {{ request()->is('owner') ? 'active-menu' : '' }}">

                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

                    Dashboard

                </a>

                {{-- ====================================================== --}}
                {{-- ================= OWNER PERMISSION =================== --}}
                {{-- ====================================================== --}}

                @if(Auth::user()->hasPermission('view_report'))

                <a href="/owner/report" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl
        {{ request()->is('owner/report') ? 'active-menu' : '' }}">

                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>

                    Laporan

                </a>

                @endif

                @if(Auth::user()->hasPermission('view_service'))

                <a href="/owner/service" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl
        {{ request()->is('owner/service') ? 'active-menu' : '' }}">

                    <i data-lucide="sparkles" class="w-5 h-5"></i>

                    Service Owner

                </a>

                @endif

                @if(Auth::user()->hasPermission('view_category'))

                <a href="/owner/category" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl
        {{ request()->is('owner/category') ? 'active-menu' : '' }}">

                    <i data-lucide="folder" class="w-5 h-5"></i>

                    Category Owner

                </a>

                @endif

                {{-- ====================================================== --}}
                {{-- ================= ADMIN PERMISSION =================== --}}
                {{-- ====================================================== --}}

                @if(Auth::user()->hasPermission('manage_user'))

                <a href="/admin/user" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="users" class="w-5 h-5"></i>

                    User Admin

                </a>

                @endif

                @if(Auth::user()->hasPermission('manage_role'))

                <a href="/admin/role" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="shield-check" class="w-5 h-5"></i>

                    Role Admin

                </a>

                @endif

                @if(Auth::user()->hasPermission('manage_permission'))

                <a href="/admin/permission" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="key-round" class="w-5 h-5"></i>

                    Permission Admin

                </a>

                @endif

                @if(Auth::user()->hasPermission('manage_service'))

                <a href="/admin/service" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="briefcase-business" class="w-5 h-5"></i>

                    Service Admin

                </a>

                @endif

                @if(Auth::user()->hasPermission('manage_category'))

                <a href="/admin/category" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="folders" class="w-5 h-5"></i>

                    Category Admin

                </a>

                @endif

                @if(Auth::user()->hasPermission('view_reservation'))

                <a href="/admin/reservation" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="calendar-check-2" class="w-5 h-5"></i>

                    Reservation Admin

                </a>

                @endif

                {{-- ====================================================== --}}
                {{-- ================= PELANGGAN ========================== --}}
                {{-- ====================================================== --}}

                @if(Auth::user()->hasPermission('create_reservation'))

                <a href="/dashboard" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="calendar-plus" class="w-5 h-5"></i>

                    Reservation Pelanggan

                </a>

                @endif

                @if(Auth::user()->hasPermission('create_review'))

                <a href="/dashboard" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="star" class="w-5 h-5"></i>

                    Review Pelanggan

                </a>

                @endif

                @if(Auth::user()->hasPermission('add_favorite'))

                <a href="/dashboard" class="menu-item flex items-center gap-3 px-4 py-3 rounded-2xl">

                    <i data-lucide="heart" class="w-5 h-5"></i>

                    Favorite Pelanggan

                </a>

                @endif

            </nav>

            <!-- FOOTER -->

            <div class="pt-6 border-t border-white/10">

                <a href="/logout" class="flex items-center justify-center gap-2
                    bg-white text-gray-900
                    py-3 rounded-2xl
                    font-semibold
                    hover:scale-[1.02]
                    transition-all duration-300">

                    <i data-lucide="log-out" class="w-5 h-5"></i>

                    Logout

                </a>

            </div>

        </aside>

        <!-- ================= MAIN ================= -->

        <div class="flex-1 min-h-screen">

            <!-- ================= NAVBAR ================= -->

            <header class="fixed top-4 left-4 right-4
                lg:left-[314px]
                z-40">

                <div class="navbar
                    rounded-3xl
                    px-4 lg:px-8
                    flex items-center justify-between">

                    <!-- LEFT -->

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11
                            rounded-2xl
                            bg-gradient-to-br
                            from-blue-500 to-indigo-600
                            text-white
                            flex items-center justify-center
                            shadow-lg glow">

                            <i data-lucide="briefcase"></i>

                        </div>

                        <div>

                            <h2 class="font-bold
                                text-slate-800">

                                Owner Panel

                            </h2>

                            <p class="text-xs
                                text-slate-500">

                                Premium Dashboard

                            </p>

                        </div>

                    </div>

                    <!-- RIGHT -->

                    <div class="flex items-center gap-3">

                        <!-- DESKTOP TITLE -->

                        <div class="hidden lg:block text-right">

                            <h2 class="font-bold
                                text-slate-800
                                text-lg">

                                @yield('title')

                            </h2>

                            <p class="text-xs
                                text-slate-500">

                                Welcome back 👋

                            </p>

                        </div>

                        <!-- MOBILE BUTTON -->

                        <button onclick="toggleMenu()" class="lg:hidden
                            w-11 h-11
                            rounded-2xl
                            bg-white
                            shadow-lg
                            flex items-center justify-center
                            hover:scale-105
                            transition-all duration-300">

                            <i data-lucide="more-vertical"></i>

                        </button>

                    </div>

                </div>

            </header>

            <!-- ================= MOBILE MENU ================= -->

            <div id="mobileMenu" class="hidden
                fixed
                top-[92px]
                right-4
                w-[230px]
                mobile-dropdown
                rounded-3xl
                p-3
                text-white
                shadow-2xl
                z-50
                lg:hidden">

                <div class="space-y-1 text-sm">

                    <a href="/owner" class="flex items-center gap-3
                        px-4 py-3 rounded-2xl
                        hover:bg-white/10">

                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

                        Dashboard

                    </a>

                    <a href="/owner/report" class="flex items-center gap-3
                        px-4 py-3 rounded-2xl
                        hover:bg-white/10">

                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>

                        Laporan

                    </a>

                    <a href="/owner/service" class="flex items-center gap-3
                        px-4 py-3 rounded-2xl
                        hover:bg-white/10">

                        <i data-lucide="sparkles" class="w-5 h-5"></i>

                        Service

                    </a>

                    <a href="/owner/category" class="flex items-center gap-3
                        px-4 py-3 rounded-2xl
                        hover:bg-white/10">

                        <i data-lucide="folder" class="w-5 h-5"></i>

                        Category

                    </a>

                    <div class="border-t border-white/10 my-2"></div>

                    <a href="/logout" class="flex items-center gap-3
                        px-4 py-3 rounded-2xl
                        bg-red-500/10
                        text-red-300
                        hover:bg-red-500/20">

                        <i data-lucide="log-out" class="w-5 h-5"></i>

                        Logout

                    </a>

                </div>

            </div>

            <!-- ================= CONTENT ================= -->

            <main class="pt-[105px]
                px-4 lg:px-8
                pb-8">

                @yield('content')

            </main>

        </div>

    </div>

    <!-- ================= SCRIPT ================= -->

    <script>
    lucide.createIcons();

    function toggleMenu() {

        document
            .getElementById('mobileMenu')
            .classList
            .toggle('hidden');
    }

    document.addEventListener('click', function(e) {

        const menu = document.getElementById('mobileMenu');

        const button = e.target.closest('button');

        if (!menu.contains(e.target) && !button) {

            menu.classList.add('hidden');
        }
    });
    </script>

</body>

</html>