<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <title>@yield('title', 'ផ្ទាំងគ្រប់គ្រង') - Vattaman</title>

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- Google Fonts: Kantumruy Pro & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles (Precompiled Vite Tailwind CSS v4) & Alpine.js -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Keep sidebar & header pinned smoothly during page navigation */
        @view-transition {
            navigation: auto;
        }

        .admin-sidebar {
            view-transition-name: admin-sidebar;
        }

        .admin-header {
            view-transition-name: admin-header;
        }

        ::view-transition-old(admin-sidebar),
        ::view-transition-new(admin-sidebar),
        ::view-transition-old(admin-header),
        ::view-transition-new(admin-header) {
            animation: none;
        }

        ::view-transition-old(root) {
            animation: 120ms ease-out both vt-fade-out;
        }

        ::view-transition-new(root) {
            animation: 180ms cubic-bezier(0.22, 1, 0.36, 1) both vt-fade-in;
        }

        @keyframes vt-fade-out {
            from { opacity: 1; }
            to { opacity: 0.92; }
        }

        @keyframes vt-fade-in {
            from { opacity: 0.85; transform: translateY(3px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Slim top progress bar for instant navigation feedback */
        #nav-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 2.5px;
            width: 0;
            background: linear-gradient(90deg, #2563eb, #10b981);
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: width 280ms cubic-bezier(0.22, 1, 0.36, 1), opacity 150ms ease;
        }

        #nav-progress.is-loading {
            opacity: 1;
            width: 78%;
        }

        /* Smooth Grid-Row Accordion Collapse (no abrupt jump or Alpine plugin needed) */
        .tree-collapse {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 240ms cubic-bezier(0.22, 1, 0.36, 1), visibility 240ms;
            visibility: hidden;
        }

        .tree-collapse.is-open {
            grid-template-rows: 1fr;
            visibility: visible;
        }

        .tree-collapse-inner {
            overflow: hidden;
            /* Keep left trunk border safely inside clipping box */
            padding-left: 21px;
            padding-right: 2px;
            opacity: 0;
            transform: translateY(-4px);
            transition: opacity 180ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .tree-collapse.is-open > .tree-collapse-inner {
            opacity: 1;
            transform: translateY(0);
        }

        /* Sidebar Tree Connector Lines */
        .sidebar-tree {
            position: relative;
            padding-top: 4px;
            padding-bottom: 2px;
        }

        .sidebar-tree > li {
            position: relative;
            padding-left: 18px;
            padding-bottom: 4px;
        }

        .sidebar-tree > li:last-child {
            padding-bottom: 0;
        }

        /* Vertical trunk line connecting sibling items */
        .sidebar-tree > li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 1.5px;
            background-color: #e2e8f0;
            pointer-events: none;
        }

        /* Extend trunk up to meet the parent icon on the first item */
        .sidebar-tree > li:first-child::before {
            top: -4px;
        }

        /* Hide trunk line below the last child so it ends in a clean curve */
        .sidebar-tree > li:last-child::before {
            display: none;
        }

        /* Curved L-shaped branch connector pointing to each item */
        .sidebar-tree > li::after {
            content: '';
            position: absolute;
            left: 0;
            top: -4px;
            width: 14px;
            height: 20px;
            border-left: 1.5px solid #e2e8f0;
            border-bottom: 1.5px solid #e2e8f0;
            border-bottom-left-radius: 10px;
            transition: border-color 180ms ease;
            pointer-events: none;
        }

        /* Active branch highlight */
        .sidebar-tree > li.is-active::after {
            border-color: #3b82f6;
            z-index: 2;
        }

        /* Hover branch feedback */
        .sidebar-tree > li:not(.is-active):hover::after {
            border-color: #94a3b8;
            z-index: 1;
        }

        /* Emerald hover accent for QR Kiosk */
        .sidebar-tree > li.is-kiosk:hover::after {
            border-color: #10b981;
            z-index: 1;
        }

        @media (prefers-reduced-motion: reduce) {
            .tree-collapse,
            .tree-collapse-inner,
            #nav-progress,
            ::view-transition-old(root),
            ::view-transition-new(root) {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
@php
    $pendingLeaveBadge = $pendingLeaveBadge ?? 0;
    $isAttendanceGroup = request()->routeIs('admin.dashboard', 'admin.attendance.*', 'admin.leaves.*', 'admin.qr.*', 'admin.analytics.*');
    $isReportsGroup    = request()->routeIs('admin.attendance.*', 'admin.reports.*');
    $isOrgGroup        = request()->routeIs('admin.staff.*', 'admin.departments.*', 'admin.schedules.*', 'admin.tasks.*', 'admin.holidays.*');
    $isSystemGroup     = request()->routeIs('admin.audit-logs.*', 'admin.settings.*');
@endphp
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex"
    x-data="{
        sidebarOpen: false,
        groups: {
            attendance: {{ $isAttendanceGroup ? 'true' : 'false' }},
            org: {{ $isOrgGroup ? 'true' : 'false' }},
            system: {{ $isSystemGroup ? 'true' : 'false' }}
        },
        init() {
            window.addEventListener('pageshow', () => {
                const bar = document.getElementById('nav-progress');
                if (bar) {
                    bar.classList.remove('is-loading');
                    bar.style.width = '0';
                }
            });

            try {
                const saved = JSON.parse(sessionStorage.getItem('vattaman_sidebar_groups') || '{}');
                if (typeof saved.attendance === 'boolean' && !{{ $isAttendanceGroup ? 'true' : 'false' }}) this.groups.attendance = saved.attendance;
                if (typeof saved.org === 'boolean' && !{{ $isOrgGroup ? 'true' : 'false' }}) this.groups.org = saved.org;
                if (typeof saved.system === 'boolean' && !{{ $isSystemGroup ? 'true' : 'false' }}) this.groups.system = saved.system;
            } catch (e) {}

            this.$nextTick(() => {
                const nav = this.$refs.sidebarNav;
                if (nav) {
                    const savedScroll = Number(sessionStorage.getItem('vattaman_sidebar_scroll') || 0);
                    if (savedScroll > 0) nav.scrollTop = savedScroll;
                    nav.addEventListener('scroll', () => {
                        sessionStorage.setItem('vattaman_sidebar_scroll', String(nav.scrollTop));
                    }, { passive: true });
                }
            });
        },
        toggleGroup(name) {
            this.groups[name] = !this.groups[name];
            try {
                sessionStorage.setItem('vattaman_sidebar_groups', JSON.stringify(this.groups));
            } catch (e) {}
        },
        handleNavClick(event) {
            const link = event.currentTarget;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target === '_blank') return;

            // Instant visual active feedback before the next page paints
            const nav = link.closest('nav');
            if (nav) {
                nav.querySelectorAll('li.is-active').forEach(el => el.classList.remove('is-active'));
                nav.querySelectorAll('a[data-nav-link]').forEach(a => {
                    a.classList.remove('bg-blue-600', 'text-white', 'font-semibold', 'shadow-sm');
                    a.classList.add('text-slate-600', 'font-medium');
                });
                const li = link.closest('li');
                if (li) li.classList.add('is-active');
                link.classList.remove('text-slate-600', 'font-medium', 'hover:bg-slate-100', 'hover:text-slate-900');
                link.classList.add('bg-blue-600', 'text-white', 'font-semibold', 'shadow-sm');
            }

            try {
                sessionStorage.setItem('vattaman_sidebar_groups', JSON.stringify(this.groups));
                if (this.$refs.sidebarNav) {
                    sessionStorage.setItem('vattaman_sidebar_scroll', String(this.$refs.sidebarNav.scrollTop));
                }
            } catch (e) {}

            const bar = document.getElementById('nav-progress');
            if (bar) {
                bar.classList.remove('is-loading');
                void bar.offsetWidth;
                bar.style.width = '';
                bar.classList.add('is-loading');
            }

            this.sidebarOpen = false;
        }
    }">

    <div id="nav-progress" aria-hidden="true"></div>

    <!-- Mobile Backdrop Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity.duration.200ms
        class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" style="display: none;"></div>

    <!-- LEFT VERTICAL SIDEBAR -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="admin-sidebar fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen flex-shrink-0">

        <!-- Brand Logo Header -->
        <div class="h-16 px-5 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
            <a href="{{ route('admin.attendance.dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-lg tracking-tight bg-gradient-to-r from-blue-700 to-emerald-600 bg-clip-text text-transparent leading-none">
                        Vattaman
                    </span>
                    <span class="text-[10px] font-medium text-slate-400 tracking-wider uppercase mt-0.5">
                        Smart Attendance
                    </span>
                </div>
            </a>

            <!-- Close button on Mobile -->
            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Links (Scrollable) -->
        <nav x-ref="sidebarNav" class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto overscroll-contain">

            <!-- Group 1: វត្តមាន & ច្បាប់ (Accordion Sub-menu) -->
            <div>
                <button type="button" @click="toggleGroup('attendance')" :aria-expanded="groups.attendance.toString()"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 active:scale-[0.985] {{ $isAttendanceGroup ? 'bg-blue-50/80 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-5 h-5 flex-shrink-0 {{ $isAttendanceGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>វត្តមាន & ច្បាប់</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        @if($pendingLeaveBadge > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-amber-500 text-white">{{ $pendingLeaveBadge }}</span>
                        @endif
                        <svg class="w-4 h-4 transition-transform duration-200 ease-out" :class="{ 'rotate-180': groups.attendance }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>

                <div class="tree-collapse {{ $isAttendanceGroup ? 'is-open' : '' }}" :class="{ 'is-open': groups.attendance }">
                    <div class="tree-collapse-inner">
                        <ul class="sidebar-tree">
                            <li class="{{ request()->routeIs('admin.dashboard', 'admin.attendance.dashboard') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.attendance.dashboard') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.dashboard', 'admin.attendance.dashboard') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ផ្ទាំងវត្តមានប្រចាំថ្ងៃ
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.leaves.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.leaves.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.leaves.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    <span>សំណើសុំច្បាប់</span>
                                    @if($pendingLeaveBadge > 0)
                                        <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.leaves.*') ? 'bg-white text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $pendingLeaveBadge }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.analytics.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.analytics.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.analytics.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ស្ថិតិ & របាយការណ៍
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.qr.*') ? 'is-active' : 'is-kiosk' }}">
                                <a href="{{ route('admin.qr.kiosk') }}" data-nav-link @click="handleNavClick($event)"
                                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.qr.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-emerald-700 font-semibold bg-emerald-50/70 hover:bg-emerald-100' }}">
                                    <span class="flex items-center">
                                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.qr.*') ? 'bg-emerald-300' : 'bg-emerald-500 animate-ping' }} mr-2"></span>
                                        អេក្រង់ QR Kiosk
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Group 2: គ្រប់គ្រងស្ថាប័ន (Accordion Sub-menu) -->
            <div>
                <button type="button" @click="toggleGroup('org')" :aria-expanded="groups.org.toString()"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 active:scale-[0.985] {{ $isOrgGroup ? 'bg-blue-50/80 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-5 h-5 flex-shrink-0 {{ $isOrgGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>គ្រប់គ្រងស្ថាប័ន</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200 ease-out" :class="{ 'rotate-180': groups.org }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div class="tree-collapse {{ $isOrgGroup ? 'is-open' : '' }}" :class="{ 'is-open': groups.org }">
                    <div class="tree-collapse-inner">
                        <ul class="sidebar-tree">
                            <li class="{{ request()->routeIs('admin.staff.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.staff.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.staff.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    បញ្ជីបុគ្គលិក (Staff)
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.departments.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.departments.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.departments.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ដេប៉ាតឺម៉ង់ (Departments)
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.schedules.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.schedules.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.schedules.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ម៉ោងធ្វើការ (Work Shifts)
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.tasks.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.tasks.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.tasks.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    តាមដានកិច្ចការ (Staff Tasks)
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.holidays.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.holidays.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.holidays.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ថ្ងៃបុណ្យជាតិ (Holidays)
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            @if(auth()->user()?->isSystemAdmin())
            {{-- Group 3: System Admin Only --}}
            <div>
                <button type="button" @click="toggleGroup('system')" :aria-expanded="groups.system.toString()"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 active:scale-[0.985] {{ $isSystemGroup ? 'bg-blue-50/80 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-5 h-5 flex-shrink-0 {{ $isSystemGroup ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>ការកំណត់ & សុវត្ថិភាព</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200 ease-out" :class="{ 'rotate-180': groups.system }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div class="tree-collapse {{ $isSystemGroup ? 'is-open' : '' }}" :class="{ 'is-open': groups.system }">
                    <div class="tree-collapse-inner">
                        <ul class="sidebar-tree">
                            <li class="{{ request()->routeIs('admin.audit-logs.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.audit-logs.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.audit-logs.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ប្រវត្តិសកម្មភាព & GPS
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                                <a href="{{ route('admin.settings.index') }}" data-nav-link @click="handleNavClick($event)"
                                    class="block px-3 py-2 rounded-xl text-xs transition-all duration-150 active:scale-[0.985] {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900' }}">
                                    ព័ត៌មានស្ថាប័ន & ទីតាំង
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif

        </nav>

        <!-- Sidebar Bottom: Quick Switch to Staff PWA -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/70">
            <a href="{{ route('staff.dashboard') }}"
                class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 hover:opacity-95 text-white text-xs font-semibold flex items-center justify-center space-x-2 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
                <span>បើកផ្ទាំងស្កេនបុគ្គលិក</span>
            </a>
        </div>
    </aside>

    <!-- RIGHT MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Slim Header Bar -->
        <header class="admin-header h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center space-x-3">
                <!-- Mobile Sidebar Toggle Button -->
                <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h2 class="text-sm sm:text-base font-bold text-slate-800 truncate">
                    @yield('title', 'ផ្ទាំងគ្រប់គ្រង')
                </h2>
            </div>

            <!-- Right User Profile & Logout -->
            <div class="flex items-center space-x-3">
                <div class="hidden sm:flex items-center space-x-2.5 pr-3 border-r border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">
                        {{ mb_substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-slate-800 leading-none">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ auth()->user()->role?->display_name ?? 'អ្នកគ្រប់គ្រងប្រព័ន្ធ' }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                        ចាកចេញ
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if(session('success'))
                <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center space-x-2 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center space-x-2 shadow-sm">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
                <div>
                    &copy; {{ date('Y') }} <strong class="text-slate-700">Vattaman</strong>. រក្សាសិទ្ធិគ្រប់យ៉ាង។
                </div>
                <div class="flex items-center space-x-3 text-slate-400">
                    <span class="inline-flex items-center text-emerald-600 font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span> GPS Geofencing Active
                    </span>
                    <span>•</span>
                    <span>Vattaman Smart Attendance PWA</span>
                </div>
            </div>
        </footer>

    </div>

    @stack('scripts')
    @include('components.ai-chatbot')
</body>
</html>
