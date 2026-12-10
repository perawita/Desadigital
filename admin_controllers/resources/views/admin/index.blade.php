@extends('app')

@section('title', 'SID PLATFORM - Portal Super Admin Root')

@section('content')
<div class="flex h-screen overflow-hidden bg-bgMint" x-data="superAdminApp('{{ $tab ?? 'dashboard' }}')">

    <!-- Top Toast Notification -->
    <div x-show="toast.show" x-cloak class="fixed top-5 right-5 z-50 max-w-sm rounded-box p-4 shadow-card-hover border flex items-start gap-3 transition-all transform"
         :class="toast.type === 'success' ? 'bg-forest text-white border-lime/30' : (toast.type === 'error' ? 'bg-rose-900 text-white border-rose-500' : 'bg-forest-surface text-white border-emerald-700')">
        <i :data-lucide="toast.type === 'success' ? 'check-circle-2' : (toast.type === 'error' ? 'alert-triangle' : 'info')"
           class="w-5 h-5 shrink-0 mt-0.5"
           :class="toast.type === 'success' ? 'text-lime' : (toast.type === 'error' ? 'text-rose-400' : 'text-emerald-300')"></i>
        <div class="flex-1">
            <h5 class="text-xs font-bold" x-text="toast.title"></h5>
            <p class="text-[11px] mt-0.5 text-slate-200" x-text="toast.message"></p>
        </div>
        <button @click="toast.show = false" class="text-slate-300 hover:text-white p-0.5">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- Mobile Sidebar Backdrop Drawer -->
    <div x-show="mobileSidebarOpen" @click="mobileSidebarOpen = false" x-cloak class="fixed inset-0 z-40 bg-forest-dark/80 backdrop-blur-xs lg:hidden"></div>

    <!-- ==================== A. SIDEBAR (AdminSidebar) ==================== -->
    <aside :class="{
                'translate-x-0': mobileSidebarOpen,
                '-translate-x-full lg:translate-x-0': !mobileSidebarOpen,
                'w-64': !sidebarCollapsed,
                'w-20': sidebarCollapsed
           }"
           class="fixed inset-y-0 left-0 z-50 lg:static bg-forest text-white flex flex-col shrink-0 border-r border-emerald-950/40 transition-all duration-300 select-none shadow-glow-forest">
        
        <!-- Logo & Branding -->
        <div class="h-16 px-4 flex items-center justify-between border-b border-forest-light shrink-0">
            <div class="flex items-center gap-3 overflow-hidden">
                <img src="{{ asset('images/logo.png') }}" alt="SID Platform Logo" class="w-10 h-10 rounded-box object-contain shadow-glow-lime shrink-0">
                <div x-show="!sidebarCollapsed" class="truncate transition-opacity duration-200">
                    <div class="flex items-center gap-1.5">
                        <span class="text-sm font-extrabold tracking-tight text-white">SID PLATFORM</span>
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-lime/20 text-lime border border-lime/30">ROOT</span>
                    </div>
                    <p class="text-[10px] text-textMuted font-medium truncate">Control Plane &bull; v2.4</p>
                </div>
            </div>
        </div>

        <!-- 5 Groups Navigation Menu -->
        <div class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-xs font-semibold">
            
            <!-- 1. Overview -->
            <div>
                <p x-show="!sidebarCollapsed" class="px-3 text-[10px] uppercase font-bold text-textMuted tracking-wider mb-2">Overview</p>
                <div class="space-y-1">
                    <button @click="switchTab('dashboard')"
                            :class="currentTab === 'dashboard' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left" title="Dashboard">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard Overview</span>
                    </button>
                </div>
            </div>

            <!-- 2. Master Platform (5 Modul Inti) -->
            <div>
                <div x-show="!sidebarCollapsed" class="px-3 flex items-center justify-between mb-2">
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider flex items-center gap-1.5">
                        <i data-lucide="layers" class="w-3.5 h-3.5 text-lime"></i>
                        <span>Master Platform</span>
                    </p>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-forest-surface text-lime/90 border border-emerald-800">5 Modul</span>
                </div>
                <div class="space-y-1">
                    <!-- Tenant Desa -->
                    <button @click="switchTab('tenants')"
                            :class="(currentTab === 'tenants' || currentTab === 'villages') ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Tenant Desa">
                        <div class="flex items-center gap-3">
                            <i data-lucide="building-2" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Tenant Desa</span>
                        </div>
                        <span x-show="!sidebarCollapsed"
                              :class="(currentTab === 'tenants' || currentTab === 'villages') ? 'bg-lime text-forest font-extrabold shadow-sm' : 'bg-forest-surface text-slate-300 border border-emerald-900/60'"
                              class="px-2 py-0.5 rounded-full text-[10px] min-w-[20px] text-center transition" x-text="villagesList.length"></span>
                    </button>

                    <!-- Pengguna Platform -->
                    <button @click="switchTab('users')"
                            :class="currentTab === 'users' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Pengguna Platform">
                        <div class="flex items-center gap-3">
                            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Pengguna Platform</span>
                        </div>
                        <span x-show="!sidebarCollapsed"
                              :class="currentTab === 'users' ? 'bg-lime text-forest font-extrabold shadow-sm' : 'bg-forest-surface text-slate-300 border border-emerald-900/60'"
                              class="px-2 py-0.5 rounded-full text-[10px] min-w-[20px] text-center transition" x-text="usersList.length"></span>
                    </button>

                    <!-- Paket Layanan -->
                    <button @click="switchTab('plans')"
                            :class="currentTab === 'plans' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Paket Layanan">
                        <div class="flex items-center gap-3">
                            <i data-lucide="credit-card" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Paket Layanan</span>
                        </div>
                        <span x-show="!sidebarCollapsed"
                              :class="currentTab === 'plans' ? 'bg-lime text-forest font-extrabold shadow-sm' : 'bg-forest-surface text-slate-300 border border-emerald-900/60'"
                              class="px-2 py-0.5 rounded-full text-[10px] min-w-[20px] text-center transition" x-text="plansList.length"></span>
                    </button>

                    <!-- Langganan & Faktur (SSOT) -->
                    <button @click="switchTab('subscriptions')"
                            :class="(currentTab === 'subscriptions' || currentTab === 'subscribe') ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Langganan &amp; Faktur">
                        <div class="flex items-center gap-3">
                            <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Langganan &amp; Faktur</span>
                        </div>
                        <span x-show="!sidebarCollapsed"
                              :class="(currentTab === 'subscriptions' || currentTab === 'subscribe') ? 'bg-lime text-forest font-extrabold shadow-sm' : 'bg-forest-surface text-slate-300 border border-emerald-900/60'"
                              class="px-2 py-0.5 rounded-full text-[10px] min-w-[20px] text-center transition" x-text="subscriptionsList.length"></span>
                    </button>

                    <!-- Permohonan Pendaftaran -->
                    <button @click="switchTab('registrations')"
                            :class="currentTab === 'registrations' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Permohonan Pendaftaran">
                        <div class="flex items-center gap-3">
                            <i data-lucide="inbox" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Permohonan Pendaftaran</span>
                        </div>
                        <span x-show="!sidebarCollapsed"
                              :class="currentTab === 'registrations' ? 'bg-lime text-forest font-extrabold shadow-sm' : (pendingCount > 0 ? 'bg-amber-400 text-forest font-extrabold' : 'bg-forest-surface text-slate-300 border border-emerald-900/60')"
                              class="px-2 py-0.5 rounded-full text-[10px] min-w-[20px] text-center transition" x-text="registrationsList.length"></span>
                    </button>
                </div>
            </div>

            <!-- 3. Aktivasi & Entitlement Tenant -->
            <div>
                <p x-show="!sidebarCollapsed" class="px-3 text-[10px] uppercase font-bold text-textMuted tracking-wider mb-2">Kontrol Tenant</p>
                <div class="space-y-1">
                    <button @click="switchTab('monitor')"
                            :class="currentTab === 'monitor' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Monitoring &amp; Kontrol Desa">
                        <div class="flex items-center gap-3">
                            <i data-lucide="monitor-check" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Monitoring &amp; Kontrol</span>
                        </div>
                    </button>

                    <button @click="switchTab('entitlements')"
                            :class="currentTab === 'entitlements' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition text-left" title="Aktivasi Paket Tenant">
                        <div class="flex items-center gap-3">
                            <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Aktivasi Paket Tenant</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- 5. Platform -->
            <div>
                <p x-show="!sidebarCollapsed" class="px-3 text-[10px] uppercase font-bold text-textMuted tracking-wider mb-2">Platform</p>
                <div class="space-y-1">
                    <button @click="switchTab('analytics')"
                            :class="currentTab === 'analytics' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left" title="Statistik Platform">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Statistik Platform</span>
                    </button>

                    <button @click="switchTab('activities')"
                            :class="currentTab === 'activities' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left" title="Aktivitas Sistem">
                        <i data-lucide="activity" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Aktivitas Sistem</span>
                    </button>
                </div>
            </div>

            <!-- 6. Pengaturan -->
            <div>
                <p x-show="!sidebarCollapsed" class="px-3 text-[10px] uppercase font-bold text-textMuted tracking-wider mb-2">Pengaturan</p>
                <div class="space-y-1">
                    <button x-show="isSuperAdmin" @click="switchTab('settings')"
                            :class="currentTab === 'settings' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left" title="Pengaturan Platform">
                        <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Pengaturan Platform</span>
                    </button>

                    <button @click="switchTab('profile')"
                            :class="currentTab === 'profile' ? 'bg-lime/15 text-lime font-bold shadow-sm ring-1 ring-lime/30' : 'text-slate-300 hover:bg-forest-surface hover:text-white font-medium'"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left" title="Profil Super Admin">
                        <i data-lucide="user" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Profil Super Admin</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- User Profile Card in Sidebar -->
        <div class="p-3 border-t border-forest-light bg-forest-dark/70 space-y-2">
            <div class="flex items-center gap-2" :class="sidebarCollapsed ? 'flex-col justify-center' : 'justify-between'">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-9 h-9 rounded-box bg-lime text-forest font-extrabold flex items-center justify-center shrink-0 shadow-sm text-xs">
                        {{ strtoupper(substr($user->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div x-show="!sidebarCollapsed" class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ $user->name ?? 'Root Super Admin' }}</p>
                        <span class="inline-block px-1.5 py-0.2 rounded text-[9px] font-bold bg-lime/20 text-lime uppercase tracking-wider">{{ $user->role ?? 'ROOT ADMIN' }}</span>
                    </div>
                </div>
                <button type="button" x-show="sidebarCollapsed" @click="logoutAdmin()" class="p-1.5 rounded-lg text-slate-300 hover:text-rose-400 hover:bg-forest-light transition shrink-0" title="Keluar (Logout)">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
            </div>
            <div x-show="!sidebarCollapsed" class="pt-1">
                <button type="button" @click="logoutAdmin()" class="w-full px-2.5 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 hover:text-rose-200 border border-rose-500/20 text-[10px] font-bold flex items-center justify-center gap-1.5 transition">
                    <i data-lucide="log-out" class="w-3 h-3"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </div>
        </div>
    </aside>

    <!-- ==================== MAIN CONTENT WRAPPER ==================== -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- ==================== B. HEADER (AdminHeader) ==================== -->
        <header class="h-16 bg-white/95 backdrop-blur-md border-b border-emerald-100/80 flex items-center justify-between gap-3 px-4 sm:px-6 z-20 shrink-0 shadow-soft">
            <div class="flex items-center gap-2.5 min-w-0">
                <!-- Mobile Drawer Trigger -->
                <button type="button" @click="mobileSidebarOpen = !mobileSidebarOpen" class="p-2 rounded-xl text-forest hover:bg-softGreen transition lg:hidden shrink-0" aria-label="Buka Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <!-- Desktop Collapse Button -->
                <button type="button" @click="sidebarCollapsed = !sidebarCollapsed" class="hidden lg:flex p-2 rounded-xl text-forest hover:bg-softGreen transition shrink-0" title="Ciutkan / Perluas Sidebar">
                    <i :data-lucide="sidebarCollapsed ? 'panel-left-open' : 'panel-left-close'" class="w-4 h-4"></i>
                </button>

                <!-- Active Route Breadcrumb -->
                <nav class="hidden sm:flex items-center gap-2 text-xs min-w-0">
                    <span class="font-semibold text-textMuted whitespace-nowrap">SID Platform</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300 shrink-0"></i>
                    <span class="font-extrabold text-forest truncate" x-html="tabTitles[currentTab] || 'Dashboard'"></span>
                </nav>
            </div>

            <!-- Header Right Actions -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <!-- Global Search -->
                <div class="relative hidden md:block">
                    <i data-lucide="search" class="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none"></i>
                    <input type="text" x-model="globalSearch" placeholder="Cari desa, user, paket..."
                           class="w-56 lg:w-64 pl-8 pr-7 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/80 focus:bg-white focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/10 text-textPrimary placeholder:text-textMuted transition">
                    <button type="button" x-show="globalSearch" @click="globalSearch = ''"
                            class="absolute right-2 top-1/2 -translate-y-1/2 text-textMuted hover:text-forest" title="Bersihkan">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Live Control Plane Status Pill + Role Badge -->
                <div class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-softGreen border border-emerald-200/80 text-forest text-[11px] font-bold whitespace-nowrap"
                     title="Host aktif: {{ request()->getHttpHost() }}">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    <span>Control Plane</span>
                </div>
                <span class="hidden md:inline-flex items-center px-2.5 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider whitespace-nowrap"
                      :class="isSuperAdmin ? 'bg-forest text-lime' : (canAdminControl ? 'bg-emerald-100 text-forest' : 'bg-amber-100 text-amber-800')"
                      x-text="isSuperAdmin ? 'ROOT SUPERADMIN' : (canAdminControl ? 'ADMIN' : 'ASISTEN · READ-ONLY')"></span>

                <!-- Notification Bell Anchored Popover -->
                <button type="button"
                        @click="openActionPopover($event, [
                            { label: 'Permohonan Pending (' + (registrationsList || []).filter(r => r.status === 'pending').length + ')', icon: 'inbox', action: () => switchTab('registrations') },
                            { label: 'Monitoring & Keamanan', icon: 'shield-check', action: () => switchTab('monitor') },
                            { label: 'Audit Aktivitas Sistem', icon: 'activity', action: () => switchTab('activities') }
                        ], 'Pusat Notifikasi')"
                        class="p-2 rounded-xl border border-slate-200 bg-white text-forest hover:bg-softGreen hover:border-emerald-200 relative transition" title="Notifikasi & Pintasan">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    <span x-show="(registrationsList || []).filter(r => r.status === 'pending').length > 0 || (monitorData.summary?.security_alerts_24h ?? 0) > 0"
                          class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-400 ring-2 ring-white"></span>
                </button>

                <!-- Logout Button -->
                <button type="button" @click="logoutAdmin()"
                        class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 text-xs font-bold inline-flex items-center gap-1.5 transition whitespace-nowrap" title="Keluar dari Sesi">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </div>
        </header>

        <!-- ==================== BODY / VIEWS CONTAINER ==================== -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-6">

            <!-- 1. DASHBOARD OVERVIEW (BENTO GRID) -->
            <div x-show="currentTab === 'dashboard'" x-cloak class="bento-grid">
                <!-- Bento Hero (8 col) + Status Tenant Ring (4 col) -->
                <div class="bento-span-8 bento-hero flex flex-col justify-between gap-5">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-lime">SID Platform &bull; Control Plane</p>
                        <h2 class="text-2xl font-black text-white mt-1.5 leading-tight">Selamat Datang, {{ $user->name ?? 'Super Admin' }}</h2>
                        <p class="text-xs text-slate-300 mt-1.5 max-w-xl leading-relaxed">Pantau aktivasi tenant desa, pengguna platform, paket layanan, langganan, dan log aktivitas lintas desa dalam satu kendali terpusat.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <button type="button" @click="switchTab('monitor')" class="px-4 py-2 rounded-xl bg-lime text-forest font-extrabold text-xs hover:bg-lime-hover transition flex items-center gap-1.5">
                            <i data-lucide="monitor-check" class="w-4 h-4"></i> Monitoring &amp; Kontrol Desa
                        </button>
                        <button type="button" @click="switchTab('tenants')" class="px-4 py-2 rounded-xl bg-forest-surface text-white border border-emerald-700 font-bold text-xs hover:bg-forest-light transition flex items-center gap-1.5">
                            <i data-lucide="building-2" class="w-4 h-4 text-lime"></i> Kelola Tenant Desa
                        </button>
                    </div>
                </div>

                <div class="bento-span-4 bento-card p-5 flex flex-col justify-between">
                    <h4 class="text-sm font-extrabold text-forest">Komposisi Status Tenant</h4>
                    <div class="flex items-center justify-around py-2">
                        <div class="relative w-24 h-24 rounded-full border-8 border-lime flex items-center justify-center shadow-soft">
                            <div class="text-center">
                                <p class="text-xl font-black text-forest" x-text="villagesList.length"></p>
                                <p class="text-[9px] uppercase font-bold text-textMuted">Desa</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-lime"></span>
                                <span class="font-bold text-forest" x-text="villagesList.filter(v => v.status === 'active').length + ' Aktif'"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                <span class="font-bold text-amber-700" x-text="pendingCount + ' Menunggu'"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                <span class="font-bold text-rose-700" x-text="villagesList.filter(v => v.status !== 'active').length + ' Nonaktif'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 Bento Stat Cards (3 col each) -->
                <div class="bento-span-3 bento-card p-5 flex items-center justify-between cursor-pointer hover:border-emerald-300 transition" @click="switchTab('tenants')">
                    <div>
                        <p class="text-xs font-bold text-textMuted uppercase tracking-wider">Total Tenant Desa</p>
                        <h3 class="text-2xl font-black text-textPrimary mt-1" x-text="villagesList.length"></h3>
                        <p class="text-xs text-forest font-semibold mt-1 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-lime"></span>
                            <span x-text="villagesList.filter(v => v.status === 'active').length + ' aktif beroperasi'"></span>
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-full bg-softGreen text-forest flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="bento-span-3 bento-card p-5 flex items-center justify-between cursor-pointer hover:border-emerald-300 transition" @click="switchTab('monitor')">
                    <div>
                        <p class="text-xs font-bold text-textMuted uppercase tracking-wider">Online &amp; Sesi Aktif</p>
                        <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['online_users'] ?? 0 }}</h3>
                        <p class="text-xs text-textMuted font-semibold mt-1">{{ $stats['active_sessions'] ?? 0 }} sesi Web &amp; API</p>
                    </div>
                    <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="bento-span-3 bento-card p-5 flex items-center justify-between cursor-pointer hover:border-emerald-300 transition {{ ($stats['security_alerts_24h'] ?? 0) > 0 ? 'border-amber-300 bg-amber-50/40' : '' }}" @click="switchTab('monitor')">
                    <div>
                        <p class="text-xs font-bold text-textMuted uppercase tracking-wider">Alert Keamanan (24j)</p>
                        <h3 class="text-2xl font-black {{ ($stats['security_alerts_24h'] ?? 0) > 0 ? 'text-amber-600' : 'text-forest' }} mt-1">{{ $stats['security_alerts_24h'] ?? 0 }}</h3>
                        <p class="text-xs text-textMuted font-semibold mt-1">Failed jobs: {{ $stats['failed_jobs'] ?? 0 }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-full {{ ($stats['security_alerts_24h'] ?? 0) > 0 ? 'bg-amber-100 text-amber-700' : 'bg-softGreen text-forest' }} flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="shield-alert" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="bento-span-3 bento-card p-5 flex items-center justify-between cursor-pointer hover:border-emerald-300 transition" @click="switchTab('subscriptions')">
                    <div>
                        <p class="text-xs font-bold text-textMuted uppercase tracking-wider">Estimasi MRR</p>
                        <h3 class="text-2xl font-black text-forest mt-1">{{ $stats['mrr'] }}</h3>
                        <p class="text-xs text-emerald-600 font-semibold mt-1">ARR: {{ $stats['arr'] ?? '-' }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-full bg-softGreen text-forest flex items-center justify-center font-bold shrink-0">
                        <i data-lucide="trending-up" class="w-5 h-5"></i>
                    </div>
                </div>

                <!-- Real 7-Day Activity Trend Chart (8 col) & Perhatian & Aksi Cepat (4 col) -->
                <div class="bento-span-8 bento-card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="text-sm font-extrabold text-forest">Tren Aktivitas Lintas Platform (7 Hari Terakhir)</h4>
                            <p class="text-xs text-textMuted">Aktivitas autentikasi, operasional desa, dan kontrol admin ({{ $stats['activities_24h'] ?? 0 }} aktivitas dalam 24 jam)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-box text-[11px] font-bold bg-softGreen text-forest whitespace-nowrap">Real-Time DB</span>
                    </div>
                    <div class="h-44 w-full flex items-end gap-3 pt-4 pb-2 border-b border-emerald-100">
                        @foreach(($stats['daily_trend'] ?? []) as $day)
                        @php
                            $pct = max(8, (int) round(($day['count'] / max(1, $stats['max_daily'] ?? 1)) * 100));
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end">
                            <span class="text-[10px] font-mono font-bold text-forest">{{ $day['count'] }}</span>
                            <div class="w-full {{ $loop->last ? 'bg-forest' : 'bg-lime/80' }} rounded-t-lg transition-all" style="height: {{ $pct }}%"></div>
                            <span class="text-[10px] {{ $loop->last ? 'text-forest font-bold' : 'text-textMuted font-semibold' }}">{{ $day['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs text-textMuted flex-wrap gap-2">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-lime/80"></span> Aktivitas Harian</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-forest"></span> Hari Ini</span>
                        <span class="font-bold text-forest">Akses Fitur: Tanpa Batas (Unlimited)</span>
                    </div>
                </div>

                <!-- Perhatian Platform & Quick Actions (4 col) -->
                <div class="bento-span-4 bg-forest text-white rounded-card p-6 shadow-glow-forest flex flex-col justify-between space-y-4">
                    <div>
                        <h4 class="text-sm font-extrabold text-lime flex items-center gap-2">
                            <i data-lucide="zap" class="w-4 h-4"></i> Perhatian &amp; Aksi Cepat
                        </h4>
                        <div class="mt-3 space-y-1.5 text-[11px]">
                            <button type="button" @click="switchTab('registrations')" class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-forest-surface/80 hover:bg-forest-light transition">
                                <span class="text-slate-200">Permohonan Pending</span>
                                <span class="px-2 py-0.5 rounded-full font-black {{ ($stats['pending_registrations'] ?? 0) > 0 ? 'bg-amber-400 text-forest' : 'bg-forest text-lime' }}">{{ $stats['pending_registrations'] ?? 0 }}</span>
                            </button>
                            <button type="button" @click="switchTab('entitlements')" class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-forest-surface/80 hover:bg-forest-light transition">
                                <span class="text-slate-200">Desa Tanpa Paket</span>
                                <span class="px-2 py-0.5 rounded-full font-black bg-forest text-lime">{{ $stats['no_plan_tenants'] ?? 0 }}</span>
                            </button>
                            <button type="button" @click="switchTab('subscriptions')" class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-forest-surface/80 hover:bg-forest-light transition">
                                <span class="text-slate-200">Langganan Kedaluwarsa / &le;30h</span>
                                <span class="px-2 py-0.5 rounded-full font-black {{ (($stats['expired_subs'] ?? 0) + ($stats['expiring_soon'] ?? 0)) > 0 ? 'bg-rose-400 text-white' : 'bg-forest text-lime' }}">{{ ($stats['expired_subs'] ?? 0) + ($stats['expiring_soon'] ?? 0) }}</span>
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-emerald-800/60">
                        <button type="button" @click="switchTab('monitor')" class="p-2.5 rounded-box bg-forest-surface hover:bg-forest-light text-left transition font-bold text-white flex items-center gap-1.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-lime"></i> Pantau Desa
                        </button>
                        <button type="button" @click="switchTab('plans'); openCreatePlanModal();" class="p-2.5 rounded-box bg-forest-surface hover:bg-forest-light text-left transition font-bold text-white flex items-center gap-1.5">
                            <i data-lucide="plus" class="w-4 h-4 text-lime"></i> Tambah Paket
                        </button>
                        <a href="/api/v1/admin/villages/export/csv" class="p-2.5 rounded-box bg-forest-surface hover:bg-forest-light text-left transition font-bold text-white flex items-center gap-1.5 col-span-2">
                            <i data-lucide="download" class="w-4 h-4 text-lime"></i> Ekspor Seluruh Master Data Desa (CSV)
                        </a>
                    </div>
                </div>

                <!-- Timeline Aktivitas Terkini (12 col) -->
                <div class="bento-span-12 bento-card p-6">
                    <h4 class="text-sm font-extrabold text-forest mb-4">Aktivitas Terkini Multi-Tenant</h4>
                    <div class="divide-y divide-emerald-50 text-xs">
                        @foreach($activities->take(5) as $act)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-softGreen text-forest flex items-center justify-center font-bold text-[11px]">
                                    <i data-lucide="activity" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-textPrimary">{{ $act->description }}</p>
                                    <p class="text-[10px] text-textMuted font-mono">{{ $act->created_at->diffForHumans() }} &bull; Oleh {{ $act->user->name ?? 'System Root' }} &bull; IP {{ $act->ip_address ?? '127.0.0.1' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-lime-soft text-forest border border-lime/40">Sukses</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 2. MASTER MODUL (Module Management) -->
            <div x-show="currentTab === 'modules'" x-cloak class="space-y-6">
                <!-- Header Banner Gradasi from-forest to-forest-dark -->
                <div class="rounded-card bg-gradient-to-r from-forest via-forest-light to-forest-dark text-white p-6 sm:p-8 shadow-glow-forest flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-lime/20 text-lime text-xs font-bold border border-lime/30 mb-2">
                            <i data-lucide="boxes" class="w-3.5 h-3.5"></i> Modul Ekosistem SID
                        </div>
                        <h2 class="text-2xl font-black text-white">Master Modul & Versi Rilis SemVer</h2>
                        <p class="text-xs text-slate-300 mt-1 max-w-xl">
                            Kelola registrasi modul, versi SemVer, status rilis (Published, In Dev, Draft), dan integrasi dependency modul.
                        </p>
                    </div>
                    <button @click="showToast('Modul Baru', 'Fitur unggah manifest modul developer siap digunakan.', 'info')" class="px-4 py-2.5 rounded-box bg-lime hover:bg-lime-hover text-forest font-extrabold text-xs shadow-glow-lime transition flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i> Daftarkan Modul Baru
                    </button>
                </div>

                <!-- Table of Modules -->
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime font-bold uppercase text-[10px] tracking-wider">
                                <tr>
                                    <th class="py-3 px-4">Kode & Nama Modul</th>
                                    <th class="py-3 px-4">Kategori</th>
                                    <th class="py-3 px-4">Versi SemVer</th>
                                    <th class="py-3 px-4">Fitur & Endpoint</th>
                                    <th class="py-3 px-4">Status Rilis</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                @foreach($modules as $m)
                                <tr class="hover:bg-softGreen/30 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="font-extrabold text-textPrimary text-sm">{{ $m->name }}</div>
                                        <div class="font-mono text-[11px] text-textMuted">{{ $m->code }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-textMuted">
                                        {{ $m->category->name ?? 'Tata Kelola' }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-forest">
                                        v2.4.1
                                    </td>
                                    <td class="py-3.5 px-4 text-textPrimary">
                                        <span class="font-bold">{{ $m->features->count() }}</span> Fitur / 5 Endpoint
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $m->status === 'published' ? 'bg-lime-soft text-forest border border-lime' : ($m->status === 'development' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $m->status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button @click="showToast('Detail Modul', 'Menampilkan manifest modul {{ $m->name }}', 'info')" class="p-1.5 rounded-box bg-softGreen text-forest hover:bg-lime transition" title="Detail">
                                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <button @click="showToast('Berkas Rilis', 'Mengunduh bundle rilis {{ $m->code }}.zip', 'success')" class="p-1.5 rounded-box bg-softGreen text-forest hover:bg-lime transition" title="Unduh Rilis">
                                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 3. KONTRAK API (API Contract Management) -->
            <div x-show="currentTab === 'contracts'" x-cloak class="space-y-6">
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-base font-extrabold text-forest">Kontrak & Endpoint REST API</h3>
                            <p class="text-xs text-textMuted">Katalog endpoint, schema payload, otorisasi permission, dan status autentikasi Bearer</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($contracts as $c)
                        <div class="border border-emerald-200/80 rounded-card overflow-hidden">
                            <div class="bg-forest px-5 py-3 text-white flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="file-code" class="w-5 h-5 text-lime"></i>
                                    <div>
                                        <h4 class="font-bold text-xs text-white">{{ $c->name }} ({{ $c->code }})</h4>
                                        <p class="text-[11px] text-lime font-mono">{{ $c->base_path }}</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-lime/20 text-lime border border-lime/30">{{ $c->status }}</span>
                            </div>

                            <div class="p-4 bg-bgMint space-y-2">
                                @foreach($c->versions as $ver)
                                    @foreach($ver->endpoints as $ep)
                                    <div class="bg-white p-3.5 rounded-box border border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs hover:border-lime transition shadow-soft">
                                        <div class="flex items-center gap-3">
                                            <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] {{ $ep->method === 'GET' ? 'bg-blue-100 text-blue-700' : ($ep->method === 'POST' ? 'bg-emerald-100 text-emerald-700' : ($ep->method === 'PUT' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700')) }}">
                                                {{ $ep->method }}
                                            </span>
                                            <span class="font-mono font-bold text-forest">{{ $ep->endpoint }}</span>
                                            <span class="text-textMuted">&bull; {{ $ep->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 text-[11px]">
                                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 font-mono font-bold border border-amber-200">
                                                perm: resident.view
                                            </span>
                                            <span class="text-textMuted font-mono">Bearer Token</span>
                                        </div>
                                    </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 4. KATALOG FITUR & KUOTA (Feature Management) -->
            <div x-show="currentTab === 'features'" x-cloak class="space-y-6">
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-base font-extrabold text-forest">Katalog Fitur & Batasan Kuota</h3>
                            <p class="text-xs text-textMuted">Tabel fitur boolean (hak akses) dan kuota numerik dengan unit reset bulanan/tahunan</p>
                        </div>
                        <!-- Tab Switch -->
                        <div class="inline-flex p-1 rounded-box bg-softGreen border border-emerald-200 text-xs font-bold">
                            <button @click="featureFilter = 'all'" :class="featureFilter === 'all' ? 'bg-forest text-lime shadow-sm' : 'text-textPrimary'" class="px-3 py-1.5 rounded-lg transition">Semua</button>
                            <button @click="featureFilter = 'boolean'" :class="featureFilter === 'boolean' ? 'bg-forest text-lime shadow-sm' : 'text-textPrimary'" class="px-3 py-1.5 rounded-lg transition">Boolean</button>
                            <button @click="featureFilter = 'quota'" :class="featureFilter === 'quota' ? 'bg-forest text-lime shadow-sm' : 'text-textPrimary'" class="px-3 py-1.5 rounded-lg transition">Kuota Numerik</button>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="py-3 px-4">Nama & Kode Fitur</th>
                                    <th class="py-3 px-4">Tipe Fitur</th>
                                    <th class="py-3 px-4">Nilai Default</th>
                                    <th class="py-3 px-4">Satuan Kuota</th>
                                    <th class="py-3 px-4">Reset Period</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                @foreach($features as $f)
                                <tr x-show="featureFilter === 'all' || featureFilter === '{{ $f->type }}'" class="hover:bg-softGreen/30 transition">
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-textPrimary">{{ $f->name }}</p>
                                        <p class="font-mono text-[11px] text-textMuted">{{ $f->code }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $f->type === 'quota' ? 'bg-purple-100 text-purple-800' : 'bg-lime-soft text-forest' }}">
                                            {{ $f->type }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-mono font-bold text-forest">
                                        @if($f->type === 'quota')
                                            {{ $f->limits->first()?->default_limit ?? 5000 }} unit
                                        @else
                                            {{ $f->default_value ? 'TRUE' : 'FALSE' }}
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-textMuted font-medium">
                                        {{ $f->type === 'quota' ? 'penduduk / surat' : 'hak akses' }}
                                    </td>
                                    <td class="py-3 px-4 text-forest font-bold">
                                        {{ $f->type === 'quota' ? 'Tahunan / Lifetime' : '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 5. MANAJEMEN PAKET (Plan Management) -->
            <div x-show="currentTab === 'plans'" x-cloak class="space-y-6">
                <!-- Header Banner With "Preview Website" Button -->
                <div class="rounded-card bg-gradient-to-r from-forest via-forest-light to-forest-dark text-white p-6 sm:p-8 shadow-glow-forest flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-lime/20 text-lime text-xs font-bold border border-lime/30 mb-2">
                            <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Skema Harga & Langganan
                        </div>
                        <h2 class="text-2xl font-black text-white">Manajemen Paket Langganan & Sinkronisasi Publik</h2>
                        <p class="text-xs text-slate-300 mt-1 max-w-xl">
                            Atur tiering harga multi-durasi (12 bln, 6 bln, 3 bln), urutan tampilan publik, dan fitur yang disertakan.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button @click="previewWebsiteModal = true" class="px-4 py-2.5 rounded-box bg-forest-surface hover:bg-forest-light text-lime font-extrabold text-xs border border-lime/30 shadow-sm transition flex items-center gap-2">
                            <i data-lucide="eye" class="w-4 h-4"></i> Preview Website
                        </button>
                        <button @click="openCreatePlanModal()" class="px-4 py-2.5 rounded-box bg-lime hover:bg-lime-hover text-forest font-extrabold text-xs shadow-glow-lime transition flex items-center gap-2">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Paket Baru
                        </button>
                    </div>
                </div>

                <!-- Plans Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    <template x-for="(p, index) in plansList" :key="p.id">
                        <div class="p-6 rounded-card border bg-white flex flex-col justify-between transition-all hover:shadow-card-hover relative"
                             :class="p.is_popular ? 'border-lime ring-2 ring-lime/40 shadow-glow-lime' : 'border-emerald-100 shadow-soft'">
                            
                            <div>
                                <!-- Top Badges -->
                                <div class="flex items-start justify-between gap-2">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-softGreen text-forest" x-text="'#' + (index + 1) + ' ' + (p.tier_tag || 'Standar')"></span>
                                    
                                    <template x-if="p.is_popular">
                                        <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-lime text-forest uppercase tracking-wider">
                                            Paling Populer
                                        </span>
                                    </template>
                                </div>

                                <h4 class="font-black text-base text-forest mt-2" x-text="p.name"></h4>
                                <p class="text-xs text-textMuted mt-1 line-clamp-2 min-h-[32px]" x-text="p.description || 'Paket resmi layanan SID desa'"></p>

                                <!-- Multi-Duration Pricing Display -->
                                <div class="mt-4 p-3 rounded-box bg-bgMint border border-emerald-100 space-y-1.5">
                                    <template x-if="p.is_custom_price">
                                        <div>
                                            <p class="text-[10px] uppercase font-bold text-amber-700">Skema Pengadaan:</p>
                                            <p class="text-base font-black text-forest">Custom / Hubungi Kami</p>
                                            <p class="text-[10px] text-textMuted" x-text="p.custom_cta_text || 'Konsultasi Sekarang'"></p>
                                        </div>
                                    </template>
                                    <template x-if="!p.is_custom_price">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-textMuted font-medium text-[11px]">Harga Tahunan (12 Bln):</span>
                                                <span class="font-bold text-forest" x-text="formatRupiah(getPriceByDuration(p, 12))"></span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-textMuted font-medium text-[11px]">Harga Bulanan:</span>
                                                <span class="font-bold text-textPrimary" x-text="formatRupiah(getPriceByDuration(p, 6))"></span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-textMuted font-medium text-[11px]">3 Bulan:</span>
                                                <span class="font-bold text-textPrimary" x-text="formatRupiah(getPriceByDuration(p, 3))"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <!-- Modul & Fitur Preview -->
                                <div class="mt-3 space-y-1 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] uppercase font-bold text-textMuted">Modul Disertakan:</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-softGreen text-forest" 
                                              x-text="(p.modules ? p.modules.length : 0) + ' Modul'"></span>
                                    </div>
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        <template x-for="m in (p.modules || []).slice(0, 3)" :key="m.id">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200" x-text="m.name"></span>
                                        </template>
                                    </div>
                                </div>

                                <!-- Visibility indicator -->
                                <div class="mt-3 flex items-center gap-1.5 text-[11px] font-bold"
                                     :class="p.is_active ? 'text-forest' : 'text-rose-600'">
                                    <span class="w-2 h-2 rounded-full" :class="p.is_active ? 'bg-lime animate-pulse' : 'bg-rose-500'"></span>
                                    <span x-text="p.is_active ? 'Tampil di Web Publik' : 'Disembunyikan'"></span>
                                </div>
                            </div>

                            <!-- Actions Footer -->
                            <div class="mt-6 pt-3 border-t border-emerald-100 space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1">
                                        <button @click="reorderPlan(p, 'up')" :disabled="index === 0" class="p-1 rounded bg-softGreen hover:bg-lime text-forest disabled:opacity-30" title="Geser Naik">▲</button>
                                        <button @click="reorderPlan(p, 'down')" :disabled="index === plansList.length - 1" class="p-1 rounded bg-softGreen hover:bg-lime text-forest disabled:opacity-30" title="Geser Turun">▼</button>
                                    </div>
                                    <button @click="togglePlanStatus(p)" class="text-[11px] font-bold text-forest hover:underline" x-text="p.is_active ? 'Sembunyikan' : 'Aktifkan'"></button>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <button @click="openEditPlanModal(p)" class="py-1.5 rounded-box text-xs font-bold bg-softGreen text-forest hover:bg-lime transition text-center">Ubah Paket</button>
                                    <button @click="deletePlan(p)" class="py-1.5 rounded-box text-xs font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 transition text-center">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 6. AKTIVASI HAK TENANT (Tenant Entitlements) -->
            <!-- 6. AKTIVASI & MANAJEMEN PAKET TENANT (Tenant Plan CRUD & Subscription) -->
            <div x-show="currentTab === 'entitlements'" x-cloak class="space-y-6">
                <!-- KPI Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Total Tenant Desa</p>
                            <h4 class="text-2xl font-black text-forest mt-1" x-text="villagesList.length"></h4>
                            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Seluruh desa terdaftar</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-forest-surface text-lime flex items-center justify-center">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Paket Langganan Aktif</p>
                            <h4 class="text-2xl font-black text-emerald-700 mt-1" x-text="villagesList.filter(v => v.current_subscription && v.current_subscription.status === 'active').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">Produksi berbayar</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-lime-soft text-forest flex items-center justify-center">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Masa Uji Coba (Trial)</p>
                            <h4 class="text-2xl font-black text-amber-600 mt-1" x-text="villagesList.filter(v => v.current_subscription && v.current_subscription.status === 'trial').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">14 hari evaluasi</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Tanpa Paket Aktif</p>
                            <h4 class="text-2xl font-black text-rose-600 mt-1" x-text="villagesList.filter(v => !v.current_subscription || v.current_subscription.status === 'cancelled' || v.current_subscription.status === 'expired').length"></h4>
                            <p class="text-[10px] text-rose-500 font-semibold mt-0.5">Perlu aktivasi paket</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- Main CRUD Container -->
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-extrabold text-forest">Aktivasi &amp; Manajemen Paket Tenant</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-lime/30 text-forest border border-lime/50">Auto-Sync</span>
                            </div>
                            <p class="text-xs text-textMuted mt-0.5">Pasang paket, perpanjang masa aktif, kelola akun pengguna administrator desa, serta sinkronisasi modul secara otomatis.</p>
                        </div>

                        <!-- Action Button to Open Activation Modal -->
                        <div class="flex items-center gap-2">
                            <button @click="openActivatePlanModal()" class="px-4 py-2.5 rounded-box bg-forest hover:bg-forest-dark text-lime font-extrabold text-xs shadow-glow-forest transition flex items-center gap-2">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                <span>+ Aktivasi Paket Tenant</span>
                            </button>
                        </div>
                    </div>

                    <!-- Toolbar Filters -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5 p-3 rounded-box bg-bgMint border border-emerald-100">
                        <!-- Search Input -->
                        <div class="relative">
                            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-2.5 text-textMuted"></i>
                            <input type="text" x-model="tenantPlanSearch" placeholder="Cari nama desa, kode, email PIC..." class="w-full pl-9 pr-3 py-1.5 text-xs rounded-box border border-emerald-200 bg-white focus:outline-none focus:border-forest text-textPrimary">
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <select x-model="tenantPlanFilterStatus" class="w-full px-3 py-1.5 text-xs rounded-box border border-emerald-200 bg-white focus:outline-none focus:border-forest text-textPrimary">
                                <option value="all">Semua Status Langganan</option>
                                <option value="active">Aktif (Active)</option>
                                <option value="trial">Masa Percobaan (Trial)</option>
                                <option value="expired">Kedaluwarsa (Expired)</option>
                                <option value="cancelled">Dibatalkan / Nonaktif</option>
                                <option value="none">Belum Ada Paket</option>
                            </select>
                        </div>

                        <!-- Plan Filter -->
                        <div>
                            <select x-model="tenantPlanFilterPlan" class="w-full px-3 py-1.5 text-xs rounded-box border border-emerald-200 bg-white focus:outline-none focus:border-forest text-textPrimary">
                                <option value="all">Semua Jenis Paket</option>
                                <template x-for="p in plansList" :key="p.id">
                                    <option :value="p.id" x-text="p.name + (p.tier_tag ? ' (' + p.tier_tag + ')' : '')"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <!-- Interactive CRUD Table -->
                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 whitespace-nowrap">Desa &amp; Tenant</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Paket Berlangganan</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Status &amp; Masa Aktif</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Pengguna Desa</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Modul &amp; Fitur</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="v in filteredTenantPlans" :key="v.id">
                                    <tr class="hover:bg-softGreen/20 transition align-middle">
                                        <!-- Column 1: Desa & Tenant -->
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5 min-w-[190px]">
                                                <div class="w-8 h-8 rounded-box bg-forest text-lime flex items-center justify-center font-black text-xs shrink-0" x-text="v.name ? v.name.charAt(0) : 'D'"></div>
                                                <div class="min-w-0">
                                                    <p class="font-extrabold text-forest text-xs truncate max-w-[165px]" x-text="v.name"></p>
                                                    <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                                                        <span class="px-1.5 py-0.5 rounded font-mono text-[9px] bg-slate-100 text-slate-700 whitespace-nowrap" x-text="v.code"></span>
                                                        <span class="text-[10px] text-textMuted truncate max-w-[130px]" x-text="v.subdomain ? v.subdomain + '.desadigital.id' : (v.contact_email || '-')"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Column 2: Paket Berlangganan -->
                                        <td class="py-3.5 px-4">
                                            <template x-if="v.current_subscription && v.current_subscription.plan">
                                                <div>
                                                    <div class="flex items-center gap-1.5 flex-wrap">
                                                        <span class="font-black text-forest text-xs whitespace-nowrap" x-text="v.current_subscription.plan.name"></span>
                                                        <span x-show="v.current_subscription.plan.tier_tag" class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-lime/30 text-forest whitespace-nowrap" x-text="v.current_subscription.plan.tier_tag"></span>
                                                    </div>
                                                    <p class="text-[10px] font-mono text-textMuted mt-0.5 whitespace-nowrap" x-text="v.current_subscription.plan.code"></p>
                                                </div>
                                            </template>
                                            <template x-if="!v.current_subscription || !v.current_subscription.plan">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 whitespace-nowrap">
                                                    <i data-lucide="help-circle" class="w-3 h-3 shrink-0"></i> Belum Ada Paket
                                                </span>
                                            </template>
                                        </td>

                                        <!-- Column 3: Status & Masa Aktif -->
                                        <td class="py-3.5 px-4">
                                            <template x-if="v.current_subscription">
                                                <div class="space-y-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span x-show="v.current_subscription.status === 'active'" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span> Aktif
                                                        </span>
                                                        <span x-show="v.current_subscription.status === 'trial'" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 whitespace-nowrap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Trial
                                                        </span>
                                                        <span x-show="v.current_subscription.status === 'expired'" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800 whitespace-nowrap">
                                                            Kedaluwarsa
                                                        </span>
                                                        <span x-show="v.current_subscription.status === 'cancelled'" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600 whitespace-nowrap">
                                                            Nonaktif
                                                        </span>
                                                    </div>
                                                    <p class="text-[10px] font-mono text-textMuted whitespace-nowrap" x-text="formatDateRange(v.current_subscription.starts_at, v.current_subscription.ends_at)"></p>
                                                    <p class="text-[10px] font-semibold whitespace-nowrap" :class="getDaysRemainingClass(v.current_subscription)" x-text="getDaysRemainingText(v.current_subscription)"></p>
                                                </div>
                                            </template>
                                            <template x-if="!v.current_subscription">
                                                <span class="text-[11px] text-slate-400 italic whitespace-nowrap">Masa aktif belum diset</span>
                                            </template>
                                        </td>

                                        <!-- Column 4: Pengguna Desa (Relation with Users) -->
                                        <td class="py-3.5 px-4">
                                            <div class="space-y-1">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap"
                                                      :class="v.users && v.users.length ? 'bg-forest/10 text-forest' : 'bg-slate-100 text-slate-400'"
                                                      x-text="(v.users ? v.users.length : (v.users_count || 0)) + ' Pengguna'"></span>
                                                <div class="flex flex-wrap gap-1 max-w-[175px]">
                                                    <template x-for="u in (v.users || []).slice(0, 2)" :key="u.id">
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-emerald-50 text-forest border border-emerald-200/60 truncate max-w-[165px]" x-text="u.name"></span>
                                                    </template>
                                                    <span x-show="v.users && v.users.length > 2" class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-100 text-slate-600" x-text="'+' + (v.users.length - 2)"></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Column 5: Modul & Fitur -->
                                        <td class="py-3.5 px-4">
                                            <div class="space-y-1">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-lime-soft text-forest whitespace-nowrap"
                                                      x-text="(v.tenant_modules ? v.tenant_modules.filter(m => m.status === 'active').length : 0) + ' Modul Aktif'"></span>
                                                <div>
                                                    <button type="button" @click="openDetailModulesModal(v)" class="text-[10px] font-bold text-forest hover:text-emerald-700 underline inline-flex items-center gap-0.5 whitespace-nowrap">
                                                        <span>Lihat Modul &amp; Fitur</span>
                                                        <i data-lucide="chevron-right" class="w-3 h-3 shrink-0"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Column 6: Aksi (Anchored Popover) -->
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: v.current_subscription ? 'Ganti Paket' : 'Aktivasi Paket', icon: 'credit-card', action: () => openActivatePlanModal(v) },
                                                        { label: 'Kelola Pengguna', icon: 'users', action: () => openManageUsersModal(v) },
                                                        { label: 'Lihat Modul & Fitur', icon: 'layers', action: () => openDetailModulesModal(v) },
                                                        ...(v.current_subscription && (v.current_subscription.status === 'active' || v.current_subscription.status === 'trial') ? [{ label: 'Nonaktifkan Langganan', icon: 'power', danger: true, action: () => deactivateTenantPlan(v) }] : [])
                                                    ], v.name)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Empty State -->
                                <tr x-show="filteredTenantPlans.length === 0">
                                    <td colspan="6" class="py-8 text-center text-xs text-textMuted">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <i data-lucide="folder-search" class="w-8 h-8 text-slate-300"></i>
                                            <p class="font-bold text-slate-500">Tidak ada data tenant yang cocok dengan kriteria pencarian/filter.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 7. REVIEW & DEVELOPER PIPELINE -->
            <div x-show="currentTab === 'developer'" x-cloak class="space-y-6">
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <h3 class="text-base font-extrabold text-forest mb-1">Developer Pipeline & Audit Code Submission</h3>
                    <p class="text-xs text-textMuted mb-6">Review pull request dari developer rekanan platform sebelum dirilis ke tenant desa</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="p-5 rounded-card border border-emerald-200 bg-bgMint shadow-soft space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-lime text-forest">Passed Audit</span>
                                <span class="text-xs font-mono font-bold text-forest">PR #48</span>
                            </div>
                            <h4 class="font-extrabold text-forest text-sm">Modul Penilaian Kinerja RT/RW v1.0</h4>
                            <p class="text-xs text-textMuted">Developer: PT Digital Sinergi Desa &bull; Uji Unit: 94% Coverage, 28 Tests Passed.</p>
                            <div class="pt-2 flex items-center justify-end gap-2">
                                <button @click="showToast('Review Modul', 'Menyetujui PR #48 ke branch produksi.', 'success')" class="px-3 py-1.5 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Setujui Rilis</button>
                            </div>
                        </div>

                        <div class="p-5 rounded-card border border-emerald-200 bg-bgMint shadow-soft space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800">In Review</span>
                                <span class="text-xs font-mono font-bold text-forest">PR #52</span>
                            </div>
                            <h4 class="font-extrabold text-forest text-sm">Integrasi Webhook POS Giro Desa</h4>
                            <p class="text-xs text-textMuted">Developer: Tim Open Source SID &bull; Uji Unit: 88% Coverage, 14 Tests Passed.</p>
                            <div class="pt-2 flex items-center justify-end gap-2">
                                <button @click="showToast('Review Modul', 'Membuka diff code inspector PR #52', 'info')" class="px-3 py-1.5 rounded-box bg-softGreen text-forest font-bold text-xs hover:bg-lime">Tinjau Diff</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== 1. TABEL TENANT (DESA) CRUD ==================== -->
            <div x-show="currentTab === 'tenants' || currentTab === 'villages'" x-cloak class="space-y-6">
                <!-- 4 KPI Cards for Tenant -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Total Tenant Desa</p>
                            <h4 class="text-2xl font-black text-forest mt-1" x-text="villagesList.length"></h4>
                            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Database multi-tenant</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Tenant Aktif</p>
                            <h4 class="text-2xl font-black text-emerald-700 mt-1" x-text="villagesList.filter(v => v.status === 'active').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">Beroperasi penuh</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-softGreen text-forest flex items-center justify-center font-bold">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Masa Uji Coba (Trial)</p>
                            <h4 class="text-2xl font-black text-amber-600 mt-1" x-text="villagesList.filter(v => v.status === 'trial').length"></h4>
                            <p class="text-[10px] text-amber-600 font-semibold mt-0.5">Evaluasi sistem</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Nonaktif / Suspended</p>
                            <h4 class="text-2xl font-black text-rose-600 mt-1" x-text="villagesList.filter(v => v.status !== 'active' && v.status !== 'trial').length"></h4>
                            <p class="text-[10px] text-rose-500 font-semibold mt-0.5">Akses dibatasi</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- Main Tenant CRUD Container -->
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-extrabold text-forest">Data Master Tenant Desa</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-lime/30 text-forest border border-lime/50">Multi-Tenant SID Cloud</span>
                            </div>
                            <p class="text-xs text-textMuted mt-0.5">Kelola data master instansi tenant desa, usulan subdomain cloud, wilayah administratif, dan PIC Kepala Desa.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="/api/v1/admin/tenants/export/csv" class="px-3.5 py-2 rounded-box text-xs font-bold text-forest bg-bgMint hover:bg-softGreen border border-emerald-200 transition flex items-center gap-1.5">
                                <i data-lucide="download" class="w-4 h-4"></i> Ekspor CSV
                            </a>
                            <button @click="openCreateTenantModal()" class="px-4 py-2 rounded-box text-xs font-bold text-forest bg-lime hover:bg-lime-hover shadow-glow-lime transition flex items-center gap-1.5">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Tenant Baru
                            </button>
                        </div>
                    </div>

                    <!-- Multi-criteria Search & Filter -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                        <div class="relative">
                            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-textMuted"></i>
                            <input type="text" x-model="searchVillage" placeholder="Cari desa, subdomain, kades, wilayah..." class="w-full pl-9 pr-3.5 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest text-textPrimary">
                        </div>
                        <select x-model="villageFilterStatus" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="all">Semua Status Operasional</option>
                            <option value="active">Hanya Aktif</option>
                            <option value="trial">Hanya Masa Trial</option>
                            <option value="inactive">Hanya Nonaktif / Suspended</option>
                        </select>
                        <div class="text-right flex items-center justify-end text-xs text-textMuted">
                            Menampilkan <span class="font-bold text-forest mx-1" x-text="filteredVillages.length"></span> dari <span class="font-bold text-forest mx-1" x-text="villagesList.length"></span> tenant
                        </div>
                    </div>

                    <!-- Villages Table -->
                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="py-3 px-4">Nama Instansi &amp; Domain (Tenant)</th>
                                    <th class="py-3 px-4">Wilayah Administratif (Desa)</th>
                                    <th class="py-3 px-4">Kepala Desa / PIC</th>
                                    <th class="py-3 px-4">Paket Langganan (SSOT)</th>
                                    <th class="py-3 px-4 text-center">Member User</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="v in filteredVillages" :key="v.id">
                                    <tr class="hover:bg-softGreen/30 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-1.5">
                                                <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-mono text-[9px] font-black" x-text="'#ID-' + (v.id_tenant || v.id)"></span>
                                                <p class="font-extrabold text-forest text-xs" x-text="v.name"></p>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                                <span class="font-mono text-[10px] font-bold text-emerald-700 bg-bgMint px-1.5 py-0.5 rounded border border-emerald-200 flex items-center gap-1">
                                                    <i data-lucide="link" class="w-3 h-3 text-emerald-600"></i>
                                                    <span x-text="v.subdomain ? v.subdomain + '.desadigital.id' : (v.code || '-')"></span>
                                                </span>
                                                <template x-if="v.custom_domain">
                                                    <span class="font-mono text-[10px] font-bold text-forest bg-lime/30 px-1.5 py-0.5 rounded border border-lime/40 flex items-center gap-1" title="Custom Domain Khusus">
                                                        <i data-lucide="globe" class="w-3 h-3 text-emerald-700"></i>
                                                        <span x-text="v.custom_domain"></span>
                                                    </span>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-textPrimary">
                                            <p class="font-bold text-forest" x-text="v.desa ? v.desa.nama_desa : v.name"></p>
                                            <p class="text-[11px] font-semibold text-textPrimary" x-text="(v.district ? 'Kec. ' + v.district : '') + (v.regency ? ', ' + v.regency : '')"></p>
                                            <p class="text-[10px] text-textMuted" x-text="v.province || '-'"></p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-bold text-textPrimary" x-text="v.kades_name || (v.user ? v.user.name : v.contact_person) || 'Belum diisi'"></p>
                                            <p class="text-[11px] text-textMuted flex items-center gap-1 mt-0.5">
                                                <i data-lucide="phone" class="w-3 h-3 text-emerald-600"></i>
                                                <span x-text="v.contact_phone || (v.user ? v.user.nomer : '-')"></span>
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap"
                                                  :class="v.current_subscription ? 'bg-softGreen text-forest border border-emerald-200' : 'bg-slate-100 text-slate-500'"
                                                  x-text="v.current_subscription ? v.current_subscription.plan.name : (v.plan ? v.plan.name : 'Belum Ada Paket')"></span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            <button @click="openManageUsersModal(v)" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-lime/20 text-forest hover:bg-lime transition border border-lime/30 whitespace-nowrap" title="Kelola Pengguna Desa">
                                                <span x-text="(v.users ? v.users.length : (v.users_count || 0)) + ' Pengguna'"></span>
                                            </button>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase whitespace-nowrap"
                                                  :class="v.status === 'active' ? 'bg-lime-soft text-forest border border-lime' : (v.status === 'trial' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-rose-100 text-rose-800 border border-rose-300')"
                                                  x-text="v.status"></span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: 'Detail Desa', icon: 'eye', action: () => openModalDetailDesa(v) },
                                                        { label: 'Edit Profil Desa', icon: 'pencil', action: () => openModalEditDesa(v) },
                                                        { label: v.status === 'active' ? 'Tangguhkan Desa' : 'Aktifkan Desa', icon: v.status === 'active' ? 'pause-circle' : 'check-circle', danger: v.status === 'active', action: () => toggleVillageStatus(v) },
                                                        { label: 'Hapus Tenant', icon: 'trash-2', danger: true, action: () => deleteTenant(v) }
                                                    ], v.name)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ==================== 2. TABEL USER (PENGGUNA) CRUD ==================== -->
            <div x-show="currentTab === 'users'" x-cloak class="space-y-6">
                <!-- 4 KPI Cards for User -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Total Pengguna</p>
                            <h4 class="text-2xl font-black text-forest mt-1" x-text="usersList.length"></h4>
                            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Seluruh akun terdaftar</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Root Super Admin</p>
                            <h4 class="text-2xl font-black text-emerald-700 mt-1" x-text="usersList.filter(u => u.role === 'superadmin').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">Akses platform sentral</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-lime-soft text-forest flex items-center justify-center font-bold">
                            <i data-lucide="shield" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Admin Desa (Kades)</p>
                            <h4 class="text-2xl font-black text-forest mt-1" x-text="usersList.filter(u => u.role === 'village_admin').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">Penanggung jawab desa</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-softGreen text-forest flex items-center justify-center font-bold">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Operator & Staff</p>
                            <h4 class="text-2xl font-black text-amber-700 mt-1" x-text="usersList.filter(u => u.role === 'operator' || u.role === 'staff').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">Pelaksana operasional</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                            <i data-lucide="user-cog" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- Main User CRUD Container -->
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-extrabold text-forest">Manajemen Akun Pengguna</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-lime/30 text-forest border border-lime/50">Akses &amp; Peran RBAC</span>
                            </div>
                            <p class="text-xs text-textMuted mt-0.5">Kelola data seluruh pengguna platform, hak akses peran, serta relasi kepemilikan akun ke instansi Tenant Desa.</p>
                        </div>
                        <button @click="openCreateUserModal()" class="px-4 py-2 rounded-box text-xs font-bold text-forest bg-lime hover:bg-lime-hover shadow-glow-lime transition flex items-center gap-1.5">
                            <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pengguna Baru
                        </button>
                    </div>

                    <!-- Filter & Search Toolbar -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
                        <div class="relative sm:col-span-2">
                            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-textMuted"></i>
                            <input type="text" x-model="searchUser" placeholder="Cari nama pengguna, email, atau nama desa..." class="w-full pl-9 pr-3.5 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest text-textPrimary">
                        </div>
                        <select x-model="userFilterRole" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="all">Semua Peran / Role</option>
                            <option value="superadmin">Super Admin</option>
                            <option value="admin">Admin</option>
                            <option value="tenant">Tenant</option>
                        </select>
                        <select x-model="userFilterTenant" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="all">Semua Tenant Desa</option>
                            <template x-for="v in villagesList" :key="v.id">
                                <option :value="v.id" x-text="v.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Users Table -->
                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="py-3 px-4">Pengguna (ID &amp; Nama)</th>
                                    <th class="py-3 px-4">Kontak (Nomer)</th>
                                    <th class="py-3 px-4">Peran / Hak Akses</th>
                                    <th class="py-3 px-4">Status &amp; Kehadiran</th>
                                    <th class="py-3 px-4">Tenant Desa Terkait</th>
                                    <th class="py-3 px-4">Tanggal Dibuat</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="u in filteredUsers" :key="u.id">
                                    <tr class="hover:bg-softGreen/30 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-3">
                                                <div class="relative shrink-0">
                                                    <template x-if="u.avatar">
                                                        <img :src="u.avatar" class="w-8 h-8 rounded-full object-cover border border-emerald-200">
                                                    </template>
                                                    <template x-if="!u.avatar">
                                                        <div class="w-8 h-8 rounded-full bg-forest text-lime font-black flex items-center justify-center text-xs" x-text="u.name ? u.name.charAt(0).toUpperCase() : 'U'"></div>
                                                    </template>
                                                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                                                          :class="u.online ? 'bg-emerald-500' : 'bg-slate-300'"
                                                          :title="u.online ? 'Online Aktif' : 'Offline'"></span>
                                                </div>
                                                <div>
                                                    <div class="flex items-center gap-1.5">
                                                        <p class="font-extrabold text-forest text-xs" x-text="u.name"></p>
                                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-mono font-bold bg-bgMint text-emerald-800 border border-emerald-200" x-text="'#ID-' + (u.id_user || u.id)"></span>
                                                    </div>
                                                    <p class="text-[11px] text-textMuted" x-text="u.email"></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-1.5 text-textPrimary font-mono text-[11px]">
                                                <i data-lucide="phone" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                <span x-text="u.nomer || u.phone || '-'"></span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider"
                                                  :class="{
                                                      'bg-forest text-lime border border-lime/30': u.role === 'superadmin',
                                                      'bg-emerald-600 text-white border border-emerald-700': u.role === 'admin',
                                                      'bg-emerald-100 text-emerald-800 border border-emerald-200': u.role === 'tenant' || u.role === 'village_admin' || u.role === 'operator' || u.role === 'staff'
                                                  }"
                                                  x-text="u.role === 'superadmin' ? 'Super Admin' : (u.role === 'admin' ? 'Admin' : 'Tenant')"></span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-1.5 mb-1">
                                                <span class="w-2 h-2 rounded-full" :class="u.online ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300'"></span>
                                                <span class="text-[11px] font-bold" :class="u.online ? 'text-emerald-700' : 'text-slate-500'" x-text="u.online ? 'Online' : 'Offline'"></span>
                                            </div>
                                            <span class="inline-block px-2 py-0.2 rounded text-[10px] font-bold uppercase"
                                                  :class="{
                                                      'bg-lime-soft text-forest border border-lime': u.status === 'active' || !u.status,
                                                      'bg-slate-100 text-slate-700 border border-slate-200': u.status === 'inactive',
                                                      'bg-rose-100 text-rose-800 border border-rose-200': u.status === 'suspended'
                                                  }"
                                                  x-text="u.status || 'active'"></span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <template x-if="u.tenant">
                                                <div>
                                                    <p class="font-bold text-forest text-xs" x-text="u.tenant.name"></p>
                                                    <span class="font-mono text-[10px] text-emerald-700" x-text="u.tenant.subdomain ? u.tenant.subdomain + '.desadigital.id' : u.tenant.code"></span>
                                                </div>
                                            </template>
                                            <template x-if="!u.tenant">
                                                <span class="text-textMuted italic text-[11px]">&mdash; Super Admin Global &mdash;</span>
                                            </template>
                                        </td>
                                        <td class="py-3.5 px-4 text-textMuted font-mono text-[11px]" x-text="u.created_at ? String(u.created_at).substring(0, 10) : '-'"></td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: 'Edit Pengguna', icon: 'pencil', action: () => openEditUserModal(u) },
                                                        { label: 'Hapus Pengguna', icon: 'trash-2', danger: true, action: () => deleteUser(u) }
                                                    ], u.name)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ==================== 4. TABEL SUBSCRIBE (LANGGANAN - SINGLE SOURCE OF TRUTH) ==================== -->
            <div x-show="currentTab === 'subscriptions' || currentTab === 'subscribe'" x-cloak class="space-y-6">
                <!-- Single Source of Truth Notice Banner -->
                <div class="p-4 rounded-card bg-forest text-white border border-lime/30 shadow-glow-forest flex items-start gap-3">
                    <div class="w-9 h-9 rounded-box bg-lime text-forest flex items-center justify-center font-bold shrink-0 mt-0.5">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h4 class="font-extrabold text-sm text-lime">Single Source of Truth: Modul Subscribe &amp; Pembelian Paket</h4>
                            <span class="px-2 py-0.2 rounded text-[9px] font-black uppercase bg-lime/20 text-lime border border-lime/30">SSOT ENGINE</span>
                        </div>
                        <p class="text-xs text-slate-200 mt-1 leading-relaxed">
                            Tabel <strong>subscriptions</strong> merupakan <strong>sumber kebenaran tunggal</strong> bagi seluruh proses pembelian, penetapan masa aktif langganan, dan auto-sinkronisasi modul platform & kuota fitur desa. Setiap transaksi aktivasi di sini otomatis menyelaraskan data hak akses ke instansi tenant.
                        </p>
                    </div>
                </div>

                <!-- 4 KPI Cards for Subscription -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Total Riwayat Langganan</p>
                            <h4 class="text-2xl font-black text-forest mt-1" x-text="subscriptionsList.length"></h4>
                            <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">Seluruh kontrak terdaftar</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="badge-check" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Langganan Aktif</p>
                            <h4 class="text-2xl font-black text-emerald-700 mt-1" x-text="subscriptionsList.filter(s => s.status === 'active').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">SaaS beroperasi live</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-lime-soft text-forest flex items-center justify-center font-bold">
                            <i data-lucide="zap" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Masa Uji Coba (Trial)</p>
                            <h4 class="text-2xl font-black text-amber-600 mt-1" x-text="subscriptionsList.filter(s => s.status === 'trial').length"></h4>
                            <p class="text-[10px] text-textMuted font-semibold mt-0.5">Evaluasi pra-bayar</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-textMuted tracking-wider">Kedaluwarsa / Batal</p>
                            <h4 class="text-2xl font-black text-rose-600 mt-1" x-text="subscriptionsList.filter(s => s.status === 'expired' || s.status === 'cancelled').length"></h4>
                            <p class="text-[10px] text-rose-500 font-semibold mt-0.5">Modul dinonaktifkan</p>
                        </div>
                        <div class="w-10 h-10 rounded-box bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                            <i data-lucide="x-circle" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- Main Subscriptions CRUD Container -->
                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-extrabold text-forest">Manajemen Langganan &amp; Pembelian Paket</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-lime/30 text-forest border border-lime/50">Single Source of Truth</span>
                            </div>
                            <p class="text-xs text-textMuted mt-0.5">Kelola entri pembelian paket desa, tentukan durasi masa aktif, serta pantau status countdown kedaluwarsa.</p>
                        </div>
                        <button @click="openCreateSubscriptionModal()" class="px-4 py-2 rounded-box text-xs font-bold text-forest bg-lime hover:bg-lime-hover shadow-glow-lime transition flex items-center gap-1.5">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i> Pembelian &amp; Aktivasi Baru
                        </button>
                    </div>

                    <!-- Toolbar Filters -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-4">
                        <div class="relative">
                            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-textMuted"></i>
                            <input type="text" x-model="searchSubscription" placeholder="Cari desa, pengguna, paket, faktur..." class="w-full pl-9 pr-3.5 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white focus:outline-none focus:ring-2 focus:ring-forest text-textPrimary">
                        </div>
                        <select x-model="subscriptionFilterStatus" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="all">Semua Status Langganan</option>
                            <option value="active">Active (Aktif Beroperasi)</option>
                            <option value="trial">Trial (Masa Percobaan)</option>
                            <option value="expiring_soon">Akan Habis &le; 30 Hari</option>
                            <option value="expired">Expired (Kedaluwarsa)</option>
                            <option value="cancelled">Cancelled (Dibatalkan)</option>
                        </select>
                        <select x-model="subscriptionFilterPlan" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="all">Semua Paket</option>
                            <template x-for="p in plansList" :key="p.id">
                                <option :value="p.id" x-text="p.name"></option>
                            </template>
                        </select>
                        <select x-model="subscriptionFilterTenant" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="all">Semua Tenant Desa</option>
                            <template x-for="v in villagesList" :key="v.id">
                                <option :value="v.id" x-text="v.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Subscriptions Table -->
                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 whitespace-nowrap">Faktur &amp; Desa</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Pengguna Platform</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Paket &amp; Periode</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Status &amp; Akses</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="s in filteredSubscriptions" :key="s.id">
                                    <tr class="hover:bg-softGreen/30 transition align-top">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-bgMint border border-emerald-200 font-mono font-bold text-[11px] text-forest whitespace-nowrap"
                                                      x-text="s.invoice_number || ('#SUB-' + (s.id_subscribe || s.id))"></span>
                                                <span class="text-[10px] text-textMuted font-mono whitespace-nowrap"
                                                      x-text="'#' + (s.id_subscribe || s.id)"></span>
                                            </div>
                                            <template x-if="s.tenant">
                                                <div class="mt-1.5">
                                                    <p class="font-extrabold text-forest text-xs leading-tight" x-text="s.tenant.name"></p>
                                                    <span class="font-mono text-[10px] text-emerald-700 font-semibold" x-text="s.tenant.subdomain ? s.tenant.subdomain + '.desadigital.id' : s.tenant.code"></span>
                                                </div>
                                            </template>
                                            <template x-if="!s.tenant">
                                                <span class="inline-block mt-1.5 text-rose-500 font-bold text-[11px]">Tenant #<span x-text="s.tenant_id || s.id_tenant"></span> (Dihapus)</span>
                                            </template>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <template x-if="getSubscriptionPrimaryUser(s)">
                                                <div class="flex items-start gap-2.5 min-w-[200px]">
                                                    <div class="relative shrink-0 mt-0.5">
                                                        <div class="w-8 h-8 rounded-full bg-forest text-lime font-black flex items-center justify-center text-xs"
                                                             x-text="getSubscriptionPrimaryUser(s).name ? getSubscriptionPrimaryUser(s).name.charAt(0).toUpperCase() : 'U'"></div>
                                                        <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                                                              :class="getSubscriptionPrimaryUser(s).online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <p class="font-extrabold text-forest text-xs truncate max-w-[140px]" x-text="getSubscriptionPrimaryUser(s).name"></p>
                                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold bg-bgMint text-emerald-800 border border-emerald-200 whitespace-nowrap shrink-0"
                                                                  x-text="'#' + (getSubscriptionPrimaryUser(s).id_user || getSubscriptionPrimaryUser(s).id)"></span>
                                                        </div>
                                                        <p class="text-[11px] text-textMuted truncate max-w-[185px]" x-text="getSubscriptionPrimaryUser(s).email"></p>
                                                        <div class="flex items-center gap-1.5 flex-wrap mt-1">
                                                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold uppercase whitespace-nowrap"
                                                                  :class="getUserRoleClass(getSubscriptionPrimaryUser(s).role)"
                                                                  x-text="getUserRoleLabel(getSubscriptionPrimaryUser(s).role)"></span>
                                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase whitespace-nowrap"
                                                                  :class="getSubscriptionPrimaryUser(s).status === 'active' ? 'bg-lime/40 text-forest' : (getSubscriptionPrimaryUser(s).status === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800')"
                                                                  x-text="getSubscriptionPrimaryUser(s).status || 'active'"></span>
                                                            <span x-show="getSubscriptionPrimaryUser(s).nomer || getSubscriptionPrimaryUser(s).phone"
                                                                  class="text-[10px] font-mono text-textMuted whitespace-nowrap"
                                                                  x-text="getSubscriptionPrimaryUser(s).nomer || getSubscriptionPrimaryUser(s).phone"></span>
                                                            <span x-show="getSubscriptionUsers(s).length > 1"
                                                                  class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-softGreen text-forest border border-emerald-200 whitespace-nowrap"
                                                                  x-text="'+' + (getSubscriptionUsers(s).length - 1) + ' akun'"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="!getSubscriptionPrimaryUser(s)">
                                                <span class="text-[11px] text-slate-400 italic">Belum ada pengguna tertaut</span>
                                            </template>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <template x-if="s.plan">
                                                <div>
                                                    <div class="flex items-center gap-1.5 flex-wrap">
                                                        <span class="font-extrabold text-forest text-xs whitespace-nowrap" x-text="s.plan.name"></span>
                                                        <span x-show="s.plan.tier_tag" class="text-[9px] px-2 py-0.5 rounded-full font-bold bg-softGreen text-forest whitespace-nowrap" x-text="s.plan.tier_tag"></span>
                                                    </div>
                                                    <p class="text-[11px] text-emerald-700 font-bold mt-0.5 whitespace-nowrap" x-text="formatRupiah(getYearlyPrice(s.plan)) + ' / thn'"></p>
                                                </div>
                                            </template>
                                            <template x-if="!s.plan">
                                                <span class="text-slate-400">Paket #<span x-text="s.plan_id || s.id_plan"></span></span>
                                            </template>
                                            <div class="mt-1.5 pt-1.5 border-t border-emerald-50 space-y-0.5">
                                                <div class="flex items-center gap-1 text-[11px] font-semibold text-forest whitespace-nowrap">
                                                    <i data-lucide="clock" class="w-3 h-3 text-emerald-600 shrink-0"></i>
                                                    <span x-text="(s.durasi || s.duration_months || 12) + ' Bln' + (s.billing_cycle ? ' (' + s.billing_cycle + ')' : '')"></span>
                                                    <span class="text-slate-300">•</span>
                                                    <span class="font-mono text-[10px] text-textPrimary" x-text="formatDateRange(s.starts_at || s.started_at, s.ends_at || s.expired_at)"></span>
                                                </div>
                                                <p class="text-[10px] font-semibold whitespace-nowrap" :class="getDaysRemainingClass(s)" x-text="getDaysRemainingText(s)"></p>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex flex-col items-start gap-1.5">
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap"
                                                      :class="{
                                                          'bg-lime text-forest border border-lime/50 font-black': s.status === 'active',
                                                          'bg-amber-100 text-amber-800 border border-amber-300': s.status === 'trial',
                                                          'bg-rose-100 text-rose-800 border border-rose-300': s.status === 'expired',
                                                          'bg-slate-100 text-slate-700 border border-slate-300': s.status === 'cancelled'
                                                      }"
                                                      x-text="s.status"></span>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap"
                                                      :class="s.status === 'active' || s.status === 'trial' ? 'bg-softGreen text-forest border border-emerald-200' : 'bg-slate-50 text-slate-400 border border-slate-200'">
                                                    <i :data-lucide="s.status === 'active' || s.status === 'trial' ? 'check-circle' : 'circle-dashed'" class="w-3 h-3 shrink-0" :class="s.status === 'active' || s.status === 'trial' ? 'text-emerald-600' : 'text-slate-400'"></i>
                                                    <span x-text="s.status === 'active' || s.status === 'trial' ? 'Modul & Fitur Live' : 'Nonaktif'"></span>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: 'Detail Faktur & Modul', icon: 'file-text', action: () => openDetailSubscriptionModal(s) },
                                                        { label: 'Ubah / Perpanjang Paket', icon: 'pencil', action: () => openEditSubscriptionModal(s) },
                                                        ...(s.status === 'active' || s.status === 'trial' ? [{ label: 'Batalkan Langganan', icon: 'x-circle', danger: true, action: () => cancelSubscription(s) }] : [])
                                                    ], s.invoice_number || ('#SUB-' + (s.id_subscribe || s.id)))"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 9. PERMOHONAN PENDAFTARAN -->
            <div x-show="currentTab === 'registrations'" x-cloak class="space-y-6">
                <!-- 4 Counter Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft">
                        <p class="text-[10px] font-bold uppercase text-textMuted">Total Permohonan</p>
                        <h4 class="text-xl font-black text-forest mt-1" x-text="registrationsList.length"></h4>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft">
                        <p class="text-[10px] font-bold uppercase text-amber-600">Menunggu Verifikasi</p>
                        <h4 class="text-xl font-black text-amber-600 mt-1" x-text="pendingCount"></h4>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft">
                        <p class="text-[10px] font-bold uppercase text-emerald-600">Disetujui</p>
                        <h4 class="text-xl font-black text-emerald-600 mt-1" x-text="registrationsList.filter(r => r.status === 'approved').length"></h4>
                    </div>
                    <div class="bg-white p-4 rounded-card border border-emerald-100 shadow-soft">
                        <p class="text-[10px] font-bold uppercase text-rose-600">Ditolak</p>
                        <h4 class="text-xl font-black text-rose-600 mt-1" x-text="registrationsList.filter(r => r.status === 'rejected').length"></h4>
                    </div>
                </div>

                <div class="bg-white rounded-card border border-emerald-100 shadow-soft p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-extrabold text-forest">Daftar Pengajuan SK &amp; Permohonan Pendaftaran Tenant Desa</h3>
                                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase bg-lime/30 text-forest border border-lime/50">SAAS MULTI-TENANT</span>
                            </div>
                            <p class="text-xs text-textMuted mt-0.5">Verifikasi berkas instansi desa, usulan subdomain .desadigital.id, dan data penanggung jawab pemesan.</p>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="py-3 px-4">Nama Desa &amp; Subdomain</th>
                                    <th class="py-3 px-4">Wilayah &amp; Alamat</th>
                                    <th class="py-3 px-4">Kepala Desa &amp; Pemesan</th>
                                    <th class="py-3 px-4">Kontak Pemesan</th>
                                    <th class="py-3 px-4">Paket Dipesan</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="reg in registrationsList" :key="reg.id">
                                    <tr class="hover:bg-softGreen/30 transition">
                                        <!-- Column 1: Nama Desa & Subdomain -->
                                        <td class="py-3.5 px-4 font-bold text-textPrimary">
                                            <p class="font-extrabold text-forest text-xs" x-text="reg.village_name"></p>
                                            <p class="font-mono text-[10px] text-emerald-700 font-bold mt-0.5" x-text="(reg.requested_subdomain || reg.subdomain || '-') + '.desadigital.id'"></p>
                                        </td>

                                        <!-- Column 2: Wilayah & Alamat -->
                                        <td class="py-3.5 px-4 text-textMuted">
                                            <p class="font-bold text-forest text-xs" x-text="reg.district + ', ' + reg.regency"></p>
                                            <p class="text-[10px] text-textMuted line-clamp-1" x-text="reg.address || reg.province"></p>
                                        </td>

                                        <!-- Column 3: Kepala Desa & Pemesan -->
                                        <td class="py-3.5 px-4">
                                            <div class="space-y-0.5">
                                                <div class="flex items-center gap-1 text-[11px]">
                                                    <span class="font-semibold text-textMuted">Kades:</span>
                                                    <span class="font-bold text-forest" x-text="reg.kades_name || '-'"></span>
                                                </div>
                                                <div class="flex items-center gap-1 text-[11px]">
                                                    <span class="font-semibold text-textMuted">Operator:</span>
                                                    <span class="font-bold text-emerald-700" x-text="reg.applicant_name"></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Column 4: Kontak Pemesan -->
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-forest text-[11px]" x-text="reg.applicant_email"></p>
                                            <p class="text-[10px] text-emerald-700 font-bold" x-text="reg.applicant_phone"></p>
                                        </td>

                                        <!-- Column 5: Paket Dipesan -->
                                        <td class="py-3.5 px-4">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-lime-soft text-forest" x-text="reg.plan ? reg.plan.name : 'Paket Standar'"></span>
                                            <p class="text-[9px] text-textMuted mt-0.5" x-text="(reg.duration_months || 12) + ' Bulan'"></p>
                                        </td>

                                        <!-- Column 6: Status -->
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase"
                                                  :class="{
                                                      'bg-amber-100 text-amber-800 border border-amber-300': reg.status === 'pending',
                                                      'bg-lime-soft text-forest border border-lime': reg.status === 'approved',
                                                      'bg-rose-100 text-rose-800 border border-rose-300': reg.status === 'rejected'
                                                  }"
                                                  x-text="reg.status"></span>
                                        </td>

                                        <!-- Column 7: Aksi -->
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: 'Lihat Detail', icon: 'eye', action: () => openModalDetailRegistration(reg) },
                                                        ...(reg.status === 'pending' ? [
                                                            { label: 'Setujui Permohonan', icon: 'check-circle', action: () => openConfirmModal('approve', reg) },
                                                            { label: 'Tolak Permohonan', icon: 'x-circle', danger: true, action: () => openConfirmModal('reject', reg) }
                                                        ] : [])
                                                    ], reg.village_name || reg.name || 'Permohonan')"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 10. STATISTIK PLATFORM (BENTO GRID REAL-TIME) -->
            <div x-show="currentTab === 'analytics'" x-cloak class="bento-grid">
                <!-- Header + Refresh -->
                <div class="bento-span-12 bento-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-extrabold text-forest">Statistik Konsumsi &amp; Sebaran Demografi</h3>
                        <p class="text-xs text-textMuted mt-0.5">Ringkasan adopsi wilayah, distribusi paket langganan, sebaran peran sesi, dan tren aktivitas platform.</p>
                    </div>
                    <button type="button" @click="loadAnalytics()" class="px-4 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark transition inline-flex items-center gap-1.5 self-start sm:self-auto">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="analyticsLoading ? 'animate-spin' : ''"></i>
                        Perbarui Statistik
                    </button>
                </div>

                <!-- Row 1: 4 KPI Utama -->
                <div class="bento-span-12 grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bento-card p-5">
                        <p class="text-[10px] font-bold text-textMuted uppercase tracking-wider">Aktivitas Platform (24j / 7h)</p>
                        <h4 class="text-2xl font-black text-forest mt-1.5">
                            <span x-text="analyticsData.summary?.activities_24h ?? 0"></span>
                            <span class="text-sm font-bold text-textMuted" x-text="'/ ' + (analyticsData.summary?.activities_7d ?? 0) + ' (7h)'"></span>
                        </h4>
                        <p class="text-[11px] text-emerald-700 font-semibold mt-1" x-text="(analyticsData.summary?.active_sessions_total ?? 0) + ' sesi aktif Web & API'"></p>
                    </div>
                    <div class="bento-card p-5">
                        <p class="text-[10px] font-bold text-textMuted uppercase tracking-wider">Desa &amp; Pengguna Terdaftar</p>
                        <h4 class="text-2xl font-black text-forest mt-1.5">
                            <span x-text="analyticsData.summary?.active_tenants ?? 0"></span>
                            <span class="text-sm font-bold text-textMuted" x-text="'/ ' + (analyticsData.summary?.total_tenants ?? 0) + ' Desa'"></span>
                        </h4>
                        <p class="text-[11px] text-textMuted font-semibold mt-1" x-text="(analyticsData.summary?.total_users ?? 0) + ' akun platform terdaftar'"></p>
                    </div>
                    <div class="bento-card p-5">
                        <p class="text-[10px] font-bold text-textMuted uppercase tracking-wider">Cakupan Demografi Wilayah</p>
                        <h4 class="text-2xl font-black text-forest mt-1.5" x-text="(analyticsData.summary?.regencies_count ?? 0) + ' Kab / Kota'"></h4>
                        <p class="text-[11px] text-emerald-700 font-semibold mt-1" x-text="'Tersebar di ' + (analyticsData.summary?.provinces_count ?? 0) + ' Provinsi'"></p>
                    </div>
                    <div class="bento-card p-5">
                        <p class="text-[10px] font-bold text-textMuted uppercase tracking-wider">Konsumsi Modul Aktif</p>
                        <h4 class="text-2xl font-black text-forest mt-1.5" x-text="analyticsData.summary?.active_tenant_modules ?? 0"></h4>
                        <p class="text-[11px] text-textMuted font-semibold mt-1" x-text="'Dari ' + (analyticsData.summary?.total_modules ?? 0) + ' modul katalog'"></p>
                    </div>
                </div>

                <!-- Row 2: Sebaran Wilayah & Distribusi Paket -->
                <div class="bento-span-12 lg:col-span-7 bento-card p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-extrabold text-forest">Sebaran Demografi Wilayah Desa</h4>
                        <span class="text-[11px] font-bold text-textMuted" x-text="(analyticsData.region_stats?.length ?? 0) + ' Wilayah'"></span>
                    </div>
                    <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                        <template x-for="(reg, idx) in (analyticsData.region_stats || [])" :key="idx">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-forest" x-text="reg.regency + ', ' + reg.province"></span>
                                    <span class="font-mono text-[11px] text-textMuted" x-text="reg.tenants_count + ' Desa (' + reg.percentage + '%)'"></span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-bgMint overflow-hidden">
                                    <div class="h-full rounded-full bg-forest transition-all" :style="'width: ' + Math.max(6, reg.percentage) + '%'"></div>
                                </div>
                            </div>
                        </template>
                        <template x-if="!analyticsData.region_stats || analyticsData.region_stats.length === 0">
                            <p class="py-6 text-center text-xs text-textMuted">Belum ada data wilayah desa.</p>
                        </template>
                    </div>
                </div>

                <div class="bento-span-12 lg:col-span-5 bento-card p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-extrabold text-forest">Distribusi Paket Langganan</h4>
                        <span class="text-[11px] font-bold text-textMuted">Aktif &amp; Trial</span>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(p, idx) in (analyticsData.plan_distribution || [])" :key="idx">
                            <div class="p-3 rounded-box bg-bgMint border border-emerald-100 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-extrabold text-forest" x-text="p.plan_name"></span>
                                        <span x-show="p.tier_tag" class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-lime/40 text-forest" x-text="p.tier_tag"></span>
                                    </div>
                                    <p class="text-[10px] text-textMuted mt-0.5" x-text="p.percentage + '% dari total desa'"></p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-black bg-forest text-lime shrink-0" x-text="p.count + ' Desa'"></span>
                            </div>
                        </template>
                        <template x-if="!analyticsData.plan_distribution || analyticsData.plan_distribution.length === 0">
                            <p class="py-6 text-center text-xs text-textMuted">Belum ada paket langganan aktif.</p>
                        </template>
                    </div>
                </div>

                <!-- Row 3: Sebaran Status & Peran Sesi & Tren Aktivitas 7 Hari -->
                <div class="bento-span-12 lg:col-span-6 bento-card p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-extrabold text-forest">Status Tenant &amp; Sesi per Peran</h4>
                        <span class="text-[11px] font-bold text-textMuted">Akses Tanpa Batas</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Aktif</p>
                            <p class="text-lg font-black text-emerald-600 mt-0.5" x-text="analyticsData.tenant_distribution?.active ?? 0"></p>
                        </div>
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Trial</p>
                            <p class="text-lg font-black text-amber-600 mt-0.5" x-text="analyticsData.tenant_distribution?.trial ?? 0"></p>
                        </div>
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Suspended</p>
                            <p class="text-lg font-black text-rose-600 mt-0.5" x-text="analyticsData.tenant_distribution?.suspended ?? 0"></p>
                        </div>
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Inactive</p>
                            <p class="text-lg font-black text-slate-600 mt-0.5" x-text="analyticsData.tenant_distribution?.inactive ?? 0"></p>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-emerald-100 space-y-2">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-textMuted">Sesi Web Desa Aktif per Peran</p>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="rs in (analyticsData.role_sessions || [])" :key="rs.role">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-softGreen text-forest border border-emerald-200"
                                      x-text="rs.role + ': ' + rs.total + ' sesi'"></span>
                            </template>
                            <span x-show="!analyticsData.role_sessions || analyticsData.role_sessions.length === 0" class="text-xs text-textMuted italic">
                                Belum ada sesi web aktif dalam 24 jam terakhir.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bento-span-12 lg:col-span-6 bento-card p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-extrabold text-forest">Tren Aktivitas 7 Hari &amp; Top Aksi</h4>
                        <span class="text-[11px] font-bold text-textMuted">Real-Time DB</span>
                    </div>
                    <div class="grid grid-cols-7 gap-2 items-end h-28 pt-3 px-2 bg-bgMint/60 rounded-box border border-emerald-100">
                        <template x-for="d in (analyticsData.traffic_history || [])" :key="d.date">
                            <div class="flex flex-col items-center justify-end h-full gap-1">
                                <span class="text-[10px] font-mono font-bold text-forest" x-text="d.requests"></span>
                                <div class="w-full max-w-[28px] rounded-t-md bg-forest transition-all"
                                     :style="'height: ' + Math.max(10, Math.round((d.requests / Math.max(1, ...(analyticsData.traffic_history || []).map(x => x.requests))) * 64)) + 'px'"></div>
                                <span class="text-[9px] font-mono text-textMuted pb-1" x-text="d.label"></span>
                            </div>
                        </template>
                    </div>
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <template x-for="act in (analyticsData.top_actions || [])" :key="act.action">
                            <span class="px-2 py-1 rounded-full text-[10px] font-mono font-bold bg-softGreen text-forest border border-emerald-200"
                                  x-text="act.action + ': ' + act.total"></span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- 10b. MONITORING & KONTROL AKTIVASI & KEAMANAN DESA TERPADU (BENTO GRID) -->
            <div x-show="currentTab === 'monitor'" x-cloak class="bento-grid">
                <!-- Ringkasan KPI & Keamanan Bento -->
                <div class="bento-span-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div class="bento-card p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-textMuted">Total Desa</p>
                        <p class="text-2xl font-black text-forest mt-1" x-text="monitorData.summary?.total_tenants ?? 0"></p>
                    </div>
                    <div class="bento-card p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Desa Aktif</p>
                        <p class="text-2xl font-black text-emerald-600 mt-1" x-text="monitorData.summary?.active_tenants ?? 0"></p>
                    </div>
                    <div class="bento-card p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-rose-700">Ditangguhkan</p>
                        <p class="text-2xl font-black text-rose-600 mt-1" x-text="monitorData.summary?.suspended_tenants ?? 0"></p>
                    </div>
                    <div class="bento-card p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-textMuted">User Online / Total</p>
                        <p class="text-2xl font-black text-forest mt-1">
                            <span class="text-emerald-600" x-text="monitorData.summary?.online_users ?? 0"></span>
                            <span class="text-sm font-bold text-textMuted" x-text="'/ ' + (monitorData.summary?.total_users ?? 0)"></span>
                        </p>
                    </div>
                    <div class="bento-card p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-textMuted">Sesi Token Aktif</p>
                        <p class="text-2xl font-black text-forest mt-1" x-text="monitorData.summary?.active_tokens ?? 0"></p>
                    </div>
                    <div class="bento-card p-4" :class="(monitorData.summary?.security_alerts_24h ?? 0) > 0 ? 'border-amber-300 bg-amber-50/40' : ''">
                        <p class="text-[10px] font-bold uppercase tracking-wider" :class="(monitorData.summary?.security_alerts_24h ?? 0) > 0 ? 'text-amber-800' : 'text-textMuted'">Alert Keamanan (24j)</p>
                        <p class="text-2xl font-black mt-1" :class="(monitorData.summary?.security_alerts_24h ?? 0) > 0 ? 'text-amber-700' : 'text-forest'" x-text="monitorData.summary?.security_alerts_24h ?? 0"></p>
                    </div>
                </div>

                <!-- Filter & Tabel Kontrol Aktivasi & Keamanan -->
                <div class="bento-span-12 bento-card p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-extrabold text-forest">Kontrol Aktivasi, Keamanan &amp; Aktivitas Desa</h3>
                            <p class="text-xs text-textMuted mt-0.5">Pantau status aktivasi tiap desa, sesi aktif, percobaan login, serta tangguhkan atau putus sesi secara langsung.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select x-model="monitorTenantId" @change="loadTenantMonitor()" class="px-3 py-2 rounded-box border border-emerald-200 bg-bgMint text-xs font-semibold text-forest">
                                <option value="">Semua Desa</option>
                                <template x-for="v in villagesList" :key="v.id">
                                    <option :value="v.id" x-text="v.name"></option>
                                </template>
                            </select>
                            <button type="button" @click="loadTenantMonitor()" class="px-4 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark transition flex items-center gap-1.5">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="monitorLoading ? 'animate-spin' : ''"></i>
                                Refresh
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 whitespace-nowrap">Desa &amp; Kepala Desa</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Paket &amp; Langganan</th>
                                    <th class="py-3 px-4 whitespace-nowrap">User &amp; Sesi</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Aktivitas Terakhir</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Status &amp; Keamanan</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">Kontrol</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="t in filteredMonitorTenants" :key="t.id">
                                    <tr class="hover:bg-softGreen/30 transition align-top" :class="monitorSelected && monitorSelected.id === t.id ? 'bg-softGreen/40' : ''">
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="font-extrabold text-forest whitespace-nowrap" x-text="t.name"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold whitespace-nowrap"
                                                      :class="t.onboarding_ready ? 'bg-softGreen text-forest' : 'bg-amber-100 text-amber-800'"
                                                      x-text="t.onboarding_ready ? 'Siap' : 'Lengkapi Profil'"></span>
                                            </div>
                                            <div class="text-[11px] text-textMuted whitespace-nowrap" x-text="'Kades: ' + (t.kades_name || '-')"></div>
                                            <div x-show="t.last_seen_at" class="text-[10px] font-mono text-emerald-700 mt-0.5 whitespace-nowrap"
                                                 x-text="'Aktif: ' + new Date(t.last_seen_at).toLocaleString('id-ID')"></div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="font-bold text-forest whitespace-nowrap" x-text="t.plan_name"></span>
                                                <span x-show="t.subscription_expired" class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-rose-100 text-rose-700 uppercase whitespace-nowrap">Kedaluwarsa</span>
                                            </div>
                                            <div class="text-[11px] text-textMuted uppercase whitespace-nowrap" x-text="t.subscription_status + ' • ' + t.invoice_number"></div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-softGreen text-forest whitespace-nowrap" x-text="(t.online_users_count ?? 0) + '/' + (t.users_count ?? 0) + ' Online'"></span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-bgMint text-emerald-800 border border-emerald-200 whitespace-nowrap" x-text="(t.active_tokens_count ?? 0) + ' Sesi'"></span>
                                            </div>
                                            <p x-show="(t.suspended_users_count ?? 0) > 0" class="text-[10px] font-bold text-rose-600 mt-1 whitespace-nowrap" x-text="t.suspended_users_count + ' akun ditangguhkan'"></p>
                                        </td>
                                        <td class="py-3 px-4 max-w-xs">
                                            <template x-if="t.last_activity_action">
                                                <div>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono bg-emerald-50 text-emerald-800 border border-emerald-200 whitespace-nowrap" x-text="t.last_activity_action"></span>
                                                    <p class="text-[11px] text-textMuted truncate mt-1" x-text="t.last_activity_desc"></p>
                                                </div>
                                            </template>
                                            <template x-if="!t.last_activity_action">
                                                <span class="text-[11px] text-textMuted italic">Belum ada aktivitas</span>
                                            </template>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex flex-col items-start gap-1">
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase whitespace-nowrap"
                                                      :class="(t.status === 'active' || t.status === 'trial') ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700'"
                                                      x-text="t.status"></span>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap"
                                                      :class="t.security_status === 'aman' ? 'bg-softGreen text-forest border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-300'">
                                                    <i :data-lucide="t.security_status === 'aman' ? 'shield-check' : 'shield-alert'" class="w-3 h-3 shrink-0"></i>
                                                    <span x-text="t.security_status === 'aman' ? 'Keamanan Aman' : 'Perlu Perhatian'"></span>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: 'Pantau Desa', icon: 'monitor-check', action: () => selectMonitorTenant(t) },
                                                        ...(canAdminControl ? [{ label: (t.status === 'active' || t.status === 'trial') ? 'Tangguhkan Layanan' : 'Aktifkan Layanan', icon: (t.status === 'active' || t.status === 'trial') ? 'pause-circle' : 'check-circle', danger: (t.status === 'active' || t.status === 'trial'), action: () => confirmDanger((t.status === 'active' || t.status === 'trial') ? 'Tangguhkan Layanan Desa?' : 'Aktifkan Layanan Desa?', `Ubah status layanan ${t.name}?`, () => toggleMonitorStatus(t)) }] : []),
                                                        ...(canAdminControl && (t.active_tokens_count ?? 0) > 0 ? [{ label: 'Putus Semua Sesi', icon: 'log-out', danger: true, action: () => confirmDanger('Putus Semua Sesi Desa?', `Seluruh sesi aktif pada ${t.name} akan langsung dihentikan.`, () => forceLogoutMonitorTenant(t)) }] : [])
                                                    ], t.name)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!monitorLoading && (!monitorData.tenants || monitorData.tenants.length === 0)">
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-textMuted">Belum ada data tenant desa.</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 11. AKTIVITAS SISTEM (Audit Log - BENTO GRID REAL-TIME + FILTER + CSV) -->
            <div x-show="currentTab === 'activities'" x-cloak class="bento-grid">
                <div class="bento-span-12 bento-card p-6 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-extrabold text-forest">Audit Trail Aktivitas Sistem (WIB)</h3>
                            <p class="text-xs text-textMuted mt-0.5">Rekaman kronologis seluruh aksi administratif, autentikasi, dan keamanan lintas platform.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="text" x-model="activitySearch" @input.debounce.350ms="loadActivities(1)" placeholder="Cari aksi, deskripsi, user, IP..."
                                   class="w-56 px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <select x-model="activityCategory" @change="loadActivities(1)" class="px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint text-forest font-semibold">
                                <option value="all">Semua Kategori</option>
                                <option value="security">Keamanan &amp; Auth</option>
                                <option value="tenant">Tenant &amp; Pendaftaran</option>
                                <option value="billing">Paket &amp; Langganan</option>
                            </select>
                            <a :href="'/api/v1/admin/activities/export/csv?category=' + encodeURIComponent(activityCategory) + '&search=' + encodeURIComponent(activitySearch)"
                               class="px-3.5 py-2 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-xs border border-emerald-200 inline-flex items-center gap-1.5 transition whitespace-nowrap">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i> Ekspor CSV
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-box border border-emerald-100">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-forest-surface text-lime uppercase text-[10px] font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 whitespace-nowrap">Waktu (WIB)</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Aksi</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Deskripsi Aktivitas</th>
                                    <th class="py-3 px-4 whitespace-nowrap">User &amp; Desa</th>
                                    <th class="py-3 px-4 whitespace-nowrap">IP Address</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-50">
                                <template x-for="act in activitiesList" :key="act.id">
                                    <tr class="hover:bg-softGreen/30 transition align-middle">
                                        <td class="py-3 px-4 text-textMuted font-mono text-[11px] whitespace-nowrap" x-text="act.created_at ? new Date(act.created_at).toLocaleString('id-ID') : '-'"></td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold font-mono bg-softGreen text-forest border border-emerald-200/70" x-text="act.action"></span>
                                        </td>
                                        <td class="py-3 px-4 text-textPrimary font-semibold min-w-[240px]" x-text="act.description"></td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <p class="font-bold text-forest" x-text="act.user?.name || act.payload?.actor_name || 'System Root'"></p>
                                            <p class="text-[10px] text-textMuted" x-text="act.tenant?.name || 'Platform Pusat'"></p>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-textMuted whitespace-nowrap" x-text="act.ip_address || '127.0.0.1'"></td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="openActionPopover($event, [
                                                        { label: 'Detail Aktivitas', icon: 'eye', action: () => showToast(act.action, act.description + ' • IP: ' + (act.ip_address || '-'), 'info') }
                                                    ], act.action)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-box bg-softGreen text-forest hover:bg-lime font-bold text-[11px] border border-emerald-200 transition whitespace-nowrap">
                                                <span>Aksi</span>
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!activitiesLoading && activitiesList.length === 0">
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-textMuted">Tidak ada log aktivitas yang sesuai filter.</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Bar -->
                    <div class="flex items-center justify-between text-xs text-textMuted pt-1">
                        <span x-text="'Halaman ' + (activitiesMeta.current_page || 1) + ' dari ' + (activitiesMeta.last_page || 1) + ' (' + (activitiesMeta.total || 0) + ' total log)'"></span>
                        <div class="flex items-center gap-2">
                            <button type="button" :disabled="(activitiesMeta.current_page || 1) <= 1" @click="loadActivities((activitiesMeta.current_page || 1) - 1)"
                                    class="px-3 py-1.5 rounded-lg border border-emerald-200 font-bold text-forest disabled:opacity-40 hover:bg-softGreen transition">Sebelumnya</button>
                            <button type="button" :disabled="(activitiesMeta.current_page || 1) >= (activitiesMeta.last_page || 1)" @click="loadActivities((activitiesMeta.current_page || 1) + 1)"
                                    class="px-3 py-1.5 rounded-lg border border-emerald-200 font-bold text-forest disabled:opacity-40 hover:bg-softGreen transition">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 12. PENGATURAN PLATFORM (BENTO GRID) -->
            <div x-show="currentTab === 'settings'" x-cloak class="bento-grid">
                <div class="bento-span-12 lg:col-span-8 bento-card p-6 space-y-5">
                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-emerald-100">
                        <div>
                            <h3 class="text-base font-extrabold text-forest">Pengaturan Global Platform</h3>
                            <p class="text-xs text-textMuted mt-0.5">Konfigurasi identitas platform, batas laju API, dan integrasi webhook nasional.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-softGreen text-forest border border-emerald-200 whitespace-nowrap">Control Plane</span>
                    </div>
                    <form @submit.prevent="saveSettings()" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Platform</label>
                            <input type="text" x-model="settings.platform_name" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Versi Rilis</label>
                                <input type="text" x-model="settings.platform_version" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">API Rate Limit (req/min)</label>
                                <input type="number" x-model="settings.api_rate_limit_per_minute" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Webhook Endpoint Kemendagri Satu Data</label>
                            <input type="url" x-model="settings.webhook_endpoint" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div class="pt-4 border-t border-emerald-100 flex items-center justify-end">
                            <button type="submit" class="px-5 py-2.5 rounded-box bg-forest text-lime font-extrabold text-xs shadow-glow-forest hover:bg-forest-dark transition">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bento-span-12 lg:col-span-4 space-y-5">
                    <div class="bento-card p-5 space-y-3 text-xs">
                        <h4 class="text-sm font-extrabold text-forest">Ringkasan Konfigurasi Aktif</h4>
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100 space-y-1">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Identitas &amp; Versi</p>
                            <p class="font-extrabold text-forest" x-text="(settings.platform_name || 'SID Platform') + ' • v' + (settings.platform_version || '2.4')"></p>
                        </div>
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100 space-y-1">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Proteksi Rate Limit</p>
                            <p class="font-bold text-emerald-700" x-text="(settings.api_rate_limit_per_minute || 120) + ' request / menit'"></p>
                        </div>
                        <div class="p-3 rounded-box bg-bgMint border border-emerald-100 space-y-1">
                            <p class="text-[10px] font-bold uppercase text-textMuted">Status Webhook</p>
                            <p class="font-semibold text-textPrimary truncate" x-text="settings.webhook_endpoint || 'Belum dikonfigurasi'"></p>
                        </div>
                    </div>

                    <!-- Antrean Gagal (failed_jobs) untuk Super Admin -->
                    <div x-show="isSuperAdmin" class="bento-card p-5 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-extrabold text-forest">Antrean Gagal (Failed Jobs)</h4>
                            <button type="button" @click="loadFailedJobs()" class="text-[11px] font-bold text-emerald-700 hover:text-forest">Muat Ulang</button>
                        </div>
                        <div class="divide-y divide-emerald-50 max-h-48 overflow-y-auto">
                            <template x-for="fj in failedJobsList" :key="fj.id">
                                <div class="py-2 space-y-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono font-bold text-rose-700" x-text="'#' + fj.id + ' • ' + fj.queue"></span>
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="retryFailedJob(fj.id)" class="px-2 py-0.5 rounded bg-softGreen text-forest font-bold text-[10px] hover:bg-lime">Retry</button>
                                            <button type="button" @click="deleteFailedJob(fj.id)" class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold text-[10px] hover:bg-rose-100">Hapus</button>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-textMuted truncate" x-text="fj.exception"></p>
                                </div>
                            </template>
                            <template x-if="failedJobsList.length === 0">
                                <p class="py-4 text-center text-textMuted italic">Tidak ada antrean gagal saat ini.</p>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 13. PROFIL SUPER ADMIN (BENTO GRID) -->
            <div x-show="currentTab === 'profile'" x-cloak class="bento-grid">
                <div class="bento-span-12 lg:col-span-4 bento-card p-6 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-14 h-14 rounded-2xl bg-forest text-lime font-black text-xl flex items-center justify-center shrink-0 shadow-soft">
                                {{ strtoupper(substr($user->name ?? 'R', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-lime text-forest">ROOT SUPERADMIN</span>
                                <h3 class="text-base font-extrabold text-forest mt-1 truncate">{{ $user->name ?? 'Root Super Admin' }}</h3>
                                <p class="text-xs text-textMuted truncate">{{ $user->email ?? 'admin@desadigital.id' }}</p>
                            </div>
                        </div>
                        <div class="p-3.5 rounded-box bg-bgMint border border-emerald-100 text-xs space-y-1">
                            <p class="text-[10px] font-bold uppercase text-textMuted">NIP / ID Petugas</p>
                            <p class="font-mono font-bold text-forest">19840212 200801 1 002</p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-emerald-100 flex flex-wrap items-center gap-2.5">
                        <button type="button" @click="modalEditProfil = true" class="flex-1 px-4 py-2.5 rounded-box text-xs font-bold bg-softGreen text-forest hover:bg-lime transition text-center">
                            Edit Profil
                        </button>
                        <button type="button" @click="modalUbahPassword = true" class="flex-1 px-4 py-2.5 rounded-box text-xs font-bold bg-forest text-lime hover:bg-forest-dark transition text-center">
                            Ganti Password
                        </button>
                    </div>
                </div>

                <div class="bento-span-12 lg:col-span-8 bento-card p-6 space-y-4">
                    <div class="pb-3 border-b border-emerald-100">
                        <h3 class="text-base font-extrabold text-forest">Informasi Akun &amp; Kredensial</h3>
                        <p class="text-xs text-textMuted mt-0.5">Detail identitas akun pengelola utama Control Plane.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">NIP / ID Petugas</label>
                            <input type="text" value="19840212 200801 1 002" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint" readonly>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Peran Sistem</label>
                            <input type="text" value="{{ strtoupper($user->role ?? 'SUPERADMIN') }}" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint font-bold text-forest" readonly>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Lengkap</label>
                            <input type="text" value="{{ $user->name ?? 'Root Super Admin' }}" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint" readonly>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Email Kredensial</label>
                            <input type="email" value="{{ $user->email ?? 'admin@desadigital.id' }}" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint" readonly>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- ==================== 5 MODAL INTERAKTIF WAJIB ==================== -->

    <!-- 1. ModalDetailDesa -->
    <div x-show="modalDetailDesa" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalDetailDesa = false" x-show="modalDetailDesa" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalDetailDesa" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-black text-forest text-base">Profil Lengkap Tenant Desa</h3>
                            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase bg-lime/30 text-forest border border-lime/50">SAAS MULTI-TENANT</span>
                        </div>
                        <p class="text-[11px] text-textMuted mt-0.5">Informasi instansi desa dan penanggung jawab aparatur terdaftar.</p>
                    </div>
                    <button @click="modalDetailDesa = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <div class="mt-4 space-y-4 text-xs" x-show="selectedVillage">
                    <!-- SECTION 1 -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="building-2" class="w-4 h-4 text-emerald-600"></i>
                            <span>1. Data Instansi Desa &amp; Pengaturan Tenant Cloud</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nama Desa / Instansi</p>
                                <p class="font-extrabold text-forest text-xs mt-0.5" x-text="selectedVillage?.name"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Subdomain Tenant Cloud</p>
                                <p class="font-mono font-extrabold text-emerald-700 text-xs mt-0.5" x-text="selectedVillage?.subdomain + '.desadigital.id'"></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Kecamatan</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedVillage?.district || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Kabupaten / Kota</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedVillage?.regency || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Provinsi</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedVillage?.province || '-'"></p>
                            </div>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-textMuted">Alamat Lengkap Kantor Desa</p>
                            <p class="font-semibold text-textPrimary text-xs mt-0.5" x-text="selectedVillage?.address || '-'"></p>
                        </div>
                    </div>

                    <!-- SECTION 2 -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                            <span>2. Data Pemesan &amp; Penanggung Jawab Instansi</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nama Kepala Desa / Lurah</p>
                                <p class="font-extrabold text-forest text-xs mt-0.5" x-text="selectedVillage?.kades_name || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nama Pemesan / Operator SID</p>
                                <p class="font-extrabold text-forest text-xs mt-0.5" x-text="selectedVillage?.contact_person || '-'"></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Email Resmi Desa</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedVillage?.contact_email || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nomor WhatsApp Aktif</p>
                                <p class="font-bold text-emerald-700 text-xs mt-0.5" x-text="selectedVillage?.contact_phone || '-'"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button @click="modalDetailDesa = false" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 1b. ModalDetailRegistration (Form Informasi Pemesan & Data Tenant Desa) -->
    <div x-show="modalDetailRegistration" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalDetailRegistration = false" x-show="modalDetailRegistration" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalDetailRegistration" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-black text-forest text-base">Informasi Pemesan &amp; Data Tenant Desa</h3>
                            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase bg-lime/30 text-forest border border-lime/50">SAAS MULTI-TENANT</span>
                        </div>
                        <p class="text-[11px] text-textMuted mt-0.5">Lengkapi data desa untuk penerbitan instansi tenant baru, konfigurasi subdomain, dan faktur penagihan resmi.</p>
                    </div>
                    <button @click="modalDetailRegistration = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <div class="mt-4 space-y-4 text-xs" x-show="selectedRegistration">
                    <!-- 1. DATA INSTANSI DESA & PENGATURAN TENANT CLOUD -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="building-2" class="w-4 h-4 text-emerald-600"></i>
                            <span>1. Data Instansi Desa &amp; Pengaturan Tenant Cloud</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nama Desa / Instansi *</p>
                                <p class="font-extrabold text-forest text-xs mt-0.5" x-text="selectedRegistration?.village_name"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Usulan Subdomain Tenant (Domain Khusus SID)</p>
                                <p class="font-mono font-extrabold text-emerald-700 text-xs mt-0.5" x-text="(selectedRegistration?.requested_subdomain || selectedRegistration?.subdomain || '-') + '.desadigital.id'"></p>
                                <p class="text-[9px] text-textMuted">URL login tenant mandiri aparatur dan warga desa</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Kecamatan *</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedRegistration?.district || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Kabupaten / Kota *</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedRegistration?.regency || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Provinsi *</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedRegistration?.province || '-'"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold text-textMuted">Alamat Lengkap Kantor Desa</p>
                            <p class="font-semibold text-textPrimary text-xs mt-0.5" x-text="selectedRegistration?.address || 'Belum diisi'"></p>
                        </div>
                    </div>

                    <!-- 2. DATA PEMESAN & PENANGGUNG JAWAB INSTANSI -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                            <span>2. Data Pemesan &amp; Penanggung Jawab Instansi</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nama Kepala Desa / Lurah</p>
                                <p class="font-extrabold text-forest text-xs mt-0.5" x-text="selectedRegistration?.kades_name || '-'"></p>
                                <p class="text-[9px] text-textMuted">Dicantumkan pada kuitansi resmi &amp; surat penetapan aktivasi</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nama Lengkap Pemesan / Operator SID *</p>
                                <p class="font-extrabold text-forest text-xs mt-0.5" x-text="selectedRegistration?.applicant_name"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Alamat Email Resmi *</p>
                                <p class="font-bold text-textPrimary text-xs mt-0.5" x-text="selectedRegistration?.applicant_email"></p>
                                <p class="text-[9px] text-textMuted">Kredensial login admin tenant &amp; invoice dikirim ke email ini</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-textMuted">Nomor WhatsApp Aktif *</p>
                                <p class="font-bold text-emerald-700 text-xs mt-0.5" x-text="selectedRegistration?.applicant_phone"></p>
                                <p class="text-[9px] text-textMuted">Untuk notifikasi status verifikasi &amp; koordinasi teknis</p>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-emerald-200/60 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-textMuted">Paket Berlangganan:</span>
                                <span class="font-extrabold text-forest text-xs ml-1" x-text="selectedRegistration?.plan ? selectedRegistration?.plan.name : 'Paket Standar'"></span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-textMuted">Durasi Langganan:</span>
                                <span class="font-extrabold text-forest text-xs ml-1" x-text="(selectedRegistration?.duration_months || 12) + ' Bulan'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2">
                    <button type="button" @click="modalDetailRegistration = false" class="px-4 py-2 rounded-box text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200">Tutup</button>
                    <template x-if="selectedRegistration && selectedRegistration.status === 'pending'">
                        <button type="button" @click="modalDetailRegistration = false; openConfirmModal('approve', selectedRegistration)" class="px-5 py-2 rounded-box bg-forest text-lime font-extrabold text-xs shadow-glow-forest hover:bg-forest-dark flex items-center gap-1.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i> Setujui &amp; Terbitkan Tenant
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. ModalEditDesa -->
    <div x-show="modalEditDesa" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalEditDesa = false" x-show="modalEditDesa" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalEditDesa" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div>
                        <h3 class="font-extrabold text-forest text-base">Ubah Data Instansi Tenant Desa</h3>
                        <p class="text-[11px] text-textMuted">Perbarui rincian wilayah, subdomain, atau kontak penanggung jawab desa.</p>
                    </div>
                    <button @click="modalEditDesa = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form @submit.prevent="saveEditDesa()" class="mt-4 space-y-3.5 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Desa / Instansi <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="editVillageForm.name" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary" required>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Subdomain Tenant</label>
                            <div class="flex items-center">
                                <input type="text" x-model="editVillageForm.subdomain" class="w-full px-3 py-2 rounded-l-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary font-mono">
                                <span class="px-2 py-2 bg-softGreen border border-l-0 border-emerald-200 rounded-r-box font-mono text-forest font-bold text-[10px]">.desadigital.id</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Custom Domain Desa (Opsional)</label>
                        <input type="text" x-model="editVillageForm.custom_domain" placeholder="Contoh: sukamaju.desa.id" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary font-mono">
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Kecamatan</label>
                            <input type="text" x-model="editVillageForm.district" class="w-full px-2.5 py-1.5 rounded border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Kabupaten / Kota</label>
                            <input type="text" x-model="editVillageForm.regency" class="w-full px-2.5 py-1.5 rounded border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Provinsi</label>
                            <input type="text" x-model="editVillageForm.province" class="w-full px-2.5 py-1.5 rounded border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Kepala Desa / Lurah</label>
                            <input type="text" x-model="editVillageForm.kades_name" placeholder="Nama Kades resmi" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Pemesan / PIC SID <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="editVillageForm.contact_person" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nomor WhatsApp Resmi <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="editVillageForm.contact_phone" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary" required>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Email Resmi Desa</label>
                            <input type="email" x-model="editVillageForm.contact_email" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Alamat Kantor Desa</label>
                        <input type="text" x-model="editVillageForm.address" placeholder="Jalan Raya Desa..." class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                    </div>

                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Status Operasional</label>
                        <select x-model="editVillageForm.status" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="active">Active (Aktif Beroperasi)</option>
                            <option value="trial">Trial (Masa Uji Coba)</option>
                            <option value="inactive">Inactive (Nonaktif)</option>
                            <option value="suspended">Suspended (Ditangguhkan)</option>
                        </select>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 pt-2 border-t border-emerald-100">
                        <button type="button" @click="modalEditDesa = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted hover:text-forest">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark shadow-soft">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 3. ModalConfirmAction -->
    <div x-show="modalConfirmAction" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div @click="modalConfirmAction = false" class="fixed inset-0 bg-forest-dark/80 backdrop-blur-xs transition-opacity"></div>
            <div class="inline-block bg-white rounded-2xl text-left overflow-hidden shadow-card-hover transform transition-all max-w-md w-full p-6 relative border border-emerald-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold"
                         :class="confirmActionType === 'approve' ? 'bg-lime text-forest' : 'bg-rose-100 text-rose-700'">
                        <i :data-lucide="confirmActionType === 'approve' ? 'check-circle' : 'alert-triangle'" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-forest text-sm" x-text="confirmActionType === 'approve' ? 'Konfirmasi Persetujuan SK Kades' : 'Konfirmasi Penolakan Berkas'"></h4>
                        <p class="text-xs text-textMuted mt-0.5" x-text="confirmActionTarget?.village_name"></p>
                    </div>
                </div>

                <template x-if="confirmActionType === 'approve'">
                    <div class="mt-4 space-y-3 text-xs">
                        <p class="text-textMuted">Tentukan subdomain resmi desa untuk auto-provisioning database tenant:</p>
                        <div class="flex items-center">
                            <input type="text" x-model="confirmSubdomainInput" class="w-full px-3 py-2 rounded-l-box border border-emerald-200 font-mono text-xs focus:outline-none">
                            <span class="px-3 py-2 bg-softGreen border border-l-0 border-emerald-200 rounded-r-box font-mono text-forest font-bold text-xs">.desadigital.id</span>
                        </div>
                    </div>
                </template>

                <template x-if="confirmActionType === 'reject'">
                    <div class="mt-4 text-xs">
                        <label class="block font-bold text-textPrimary mb-1">Alasan Penolakan Berkas:</label>
                        <textarea x-model="confirmRejectReason" rows="2" placeholder="Contoh: Berkas stempel basah tidak terbaca..." class="w-full px-3 py-2 rounded-box border border-emerald-200 text-xs focus:outline-none"></textarea>
                    </div>
                </template>

                <div class="mt-6 flex justify-end gap-2 text-xs">
                    <button @click="modalConfirmAction = false" class="px-4 py-2 rounded-box font-bold text-textMuted">Batal</button>
                    <button @click="executeConfirmAction()"
                            :class="confirmActionType === 'approve' ? 'bg-forest text-lime hover:bg-forest-dark' : 'bg-rose-600 text-white hover:bg-rose-700'"
                            class="px-5 py-2 rounded-box font-bold shadow-sm transition">
                        Konfirmasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. ModalEditProfil -->
    <div x-show="modalEditProfil" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalEditProfil = false" x-show="modalEditProfil" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalEditProfil" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-md w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <h3 class="font-extrabold text-forest text-sm pb-2 border-b border-emerald-100">Ubah Data Profil Super Admin</h3>
                <div class="mt-4 space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Nama Lengkap</label>
                        <input type="text" value="{{ $user->name ?? 'Root Super Admin' }}" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint">
                    </div>
                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Email Pengawas</label>
                        <input type="email" value="{{ $user->email ?? 'admin@desadigital.id' }}" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint">
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button @click="modalEditProfil = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted">Tutup</button>
                    <button @click="showToast('Profil', 'Data profil super admin diperbarui.', 'success'); modalEditProfil = false;" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. ModalUbahPassword -->
    <div x-show="modalUbahPassword" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalUbahPassword = false" x-show="modalUbahPassword" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalUbahPassword" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-md w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <h3 class="font-extrabold text-forest text-sm pb-2 border-b border-emerald-100">Ubah Kata Sandi Root</h3>
                <div class="mt-4 space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Password Saat Ini</label>
                        <input type="password" placeholder="••••••••" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint">
                    </div>
                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Password Baru</label>
                        <input type="password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint">
                    </div>
                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Konfirmasi Password Baru</label>
                        <input type="password" placeholder="Ulangi password baru" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint">
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button @click="modalUbahPassword = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted">Batal</button>
                    <button @click="showToast('Keamanan', 'Kata sandi berhasil diperbarui.', 'success'); modalUbahPassword = false;" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Ganti Password</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal CRUD Plan (Single Source of Truth Super Admin) -->
    <div x-show="planModalOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="planModalOpen = false" x-show="planModalOpen" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="planModalOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div>
                        <h3 class="font-extrabold text-forest text-sm" x-text="isEditingPlan ? 'Ubah Paket Langganan' : 'Tambah Paket Langganan Baru'"></h3>
                        <p class="text-[10px] text-textMuted">Perubahan langsung tersinkronisasi ke katalog & pricing website publik</p>
                    </div>
                    <button @click="planModalOpen = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                <form @submit.prevent="savePlan()" class="mt-4 space-y-3.5 text-xs">
                    <!-- General Details -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Paket <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="planForm.name" required placeholder="Contoh: Desa Mandiri Plus" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Kode Unik Slug</label>
                            <input type="text" x-model="planForm.code" :disabled="isEditingPlan" required class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint font-mono text-textPrimary disabled:opacity-50">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Tier Tag</label>
                            <input type="text" x-model="planForm.tier_tag" placeholder="Paling Populer / Solusi Lengkap" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Urutan Kartu (Order Display)</label>
                            <input type="number" x-model.number="planForm.sort_order" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint text-textPrimary" min="1">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Deskripsi Paket</label>
                        <textarea x-model="planForm.description" rows="2" placeholder="Penjelasan target skala desa dan keunggulan paket" class="w-full px-3 py-2 rounded-box border border-emerald-200 bg-bgMint text-textPrimary"></textarea>
                    </div>

                    <!-- Custom Price Mode Toggle -->
                    <div class="p-3 bg-lime-soft/40 rounded-box border border-lime/40 space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-forest text-xs">
                            <input type="checkbox" x-model="planForm.is_custom_price" class="rounded text-forest focus:ring-lime">
                            <span>Paket Khusus Custom / APBD (Harga "Hubungi Kami")</span>
                        </label>
                        <div x-show="planForm.is_custom_price" class="pt-1">
                            <label class="block font-bold text-textPrimary mb-1 text-[11px]">Teks Tombol CTA Khusus</label>
                            <input type="text" x-model="planForm.custom_cta_text" placeholder="Contoh: Hubungi Tim Penjualan / Konsultasi APBDes" class="w-full px-3 py-1.5 rounded-box border border-emerald-200 bg-white text-textPrimary">
                        </div>
                    </div>

                    <!-- Multi-Duration Pricing (12, 6, 3 Bulan) -->
                    <div x-show="!planForm.is_custom_price" class="space-y-2 p-3 bg-bgMint rounded-box border border-emerald-100">
                        <p class="font-extrabold text-forest text-[11px] uppercase tracking-wider">Skema Harga Multi-Durasi:</p>
                        
                        <!-- 12 Bulan -->
                        <div class="grid grid-cols-2 gap-2 pb-2 border-b border-emerald-200/50">
                            <div>
                                <label class="block font-semibold text-textMuted text-[10px]">12 Bulan / Harga Tahunan - Normal (Coret Rp)</label>
                                <input type="number" x-model.number="planForm.p12_orig" class="w-full px-2.5 py-1.5 rounded border border-emerald-200 font-bold text-forest text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-emerald-700 text-[10px]">12 Bulan / Harga Tahunan - Promo Diskon (Rp)</label>
                                <input type="number" x-model.number="planForm.p12_disc" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 font-bold text-forest text-xs bg-white">
                            </div>
                        </div>

                        <!-- 6 Bulan -->
                        <div class="grid grid-cols-2 gap-2 pb-2 border-b border-emerald-200/50">
                            <div>
                                <label class="block font-semibold text-textMuted text-[10px]">6 Bulan / Harga Bulanan - Normal (Coret Rp)</label>
                                <input type="number" x-model.number="planForm.p6_orig" class="w-full px-2.5 py-1.5 rounded border border-emerald-200 font-bold text-forest text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-emerald-700 text-[10px]">6 Bulan / Harga Bulanan - Promo Diskon (Rp)</label>
                                <input type="number" x-model.number="planForm.p6_disc" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 font-bold text-forest text-xs bg-white">
                            </div>
                        </div>

                        <!-- 3 Bulan -->
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-semibold text-textMuted text-[10px]">3 Bulan - Normal (Coret Rp)</label>
                                <input type="number" x-model.number="planForm.p3_orig" class="w-full px-2.5 py-1.5 rounded border border-emerald-200 font-bold text-forest text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-emerald-700 text-[10px]">3 Bulan - Promo Diskon (Rp)</label>
                                <input type="number" x-model.number="planForm.p3_disc" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 font-bold text-forest text-xs bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Checklist Master Modul yang Disertakan -->
                    <div class="p-3 bg-white rounded-box border border-emerald-200 space-y-1.5">
                        <label class="block font-bold text-forest text-[11px] uppercase tracking-wider mb-1">Checklist Modul yang Termasuk:</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 cursor-pointer text-textPrimary">
                                <input type="checkbox" value="resident_management" x-model="planForm.modules" class="rounded text-forest focus:ring-lime">
                                <span>Manajemen Penduduk</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-textPrimary">
                                <input type="checkbox" value="family_management" x-model="planForm.modules" class="rounded text-forest focus:ring-lime">
                                <span>Manajemen Keluarga</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-textPrimary">
                                <input type="checkbox" value="letter_management" x-model="planForm.modules" class="rounded text-forest focus:ring-lime">
                                <span>Surat Menyurat & TTE</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-textPrimary">
                                <input type="checkbox" value="asset_management" x-model="planForm.modules" class="rounded text-forest focus:ring-lime">
                                <span>Manajemen Aset Desa</span>
                            </label>
                        </div>
                    </div>

                    <!-- Status Tampil & Populer -->
                    <div class="space-y-2 pt-1">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-textPrimary">
                            <input type="checkbox" x-model="planForm.is_popular" class="rounded text-forest focus:ring-lime">
                            <span>Tandai sebagai Paket Populer (Pita Ribbon Hijau di Website Publik)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-textPrimary">
                            <input type="checkbox" x-model="planForm.is_active" class="rounded text-forest focus:ring-lime">
                            <span>Aktifkan Paket (Jika tidak dicentang, OTOMATIS TIDAK TAMPIL di web publik)</span>
                        </label>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 pt-2 border-t border-emerald-100">
                        <button type="button" @click="planModalOpen = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted hover:text-forest">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark shadow-soft">Simpan & Sinkronkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Preview Website (Kartu Harga Publik Live) -->
    <div x-show="previewWebsiteModal" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="previewWebsiteModal = false" x-show="previewWebsiteModal" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="previewWebsiteModal" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-bgMint text-left max-w-4xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-200">
                    <div>
                        <h3 class="font-extrabold text-forest text-base">Live Preview Kartu Harga Publik</h3>
                        <p class="text-xs text-textMuted">Tampilan kartu harga yang dikonsumsi oleh frontend publik via REST API</p>
                    </div>
                    <button @click="previewWebsiteModal = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
                </div>
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <template x-for="p in plansList.filter(p => p.is_active).slice(0, 3)" :key="p.id">
                        <div class="bg-white p-5 rounded-card border border-emerald-100 shadow-soft">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-softGreen text-forest" x-text="p.tier_tag || 'Standar'"></span>
                            <h4 class="font-black text-forest text-lg mt-2" x-text="p.name"></h4>
                            <p class="text-xs text-textMuted mt-1" x-text="p.description"></p>
                            <div class="mt-4 pt-3 border-t border-emerald-100">
                                <p class="text-xl font-black text-forest" x-text="formatRupiah(getYearlyPrice(p)) + ' / thn'"></p>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="mt-6 flex justify-end">
                    <button @click="previewWebsiteModal = false" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Tutup Preview</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD AKTIVASI PAKET TENANT ==================== -->
    <div x-show="modalActivatePlan" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalActivatePlan = false" x-show="modalActivatePlan" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalActivatePlan" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-2xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="credit-card" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-forest text-base">Aktivasi & Konfigurasi Paket Tenant</h3>
                            <p class="text-[11px] text-textMuted">Tentukan paket, durasi langganan, dan pengguna admin desa.</p>
                        </div>
                    </div>
                    <button @click="modalActivatePlan = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
                </div>

                <form @submit.prevent="saveActivatePlan()" class="mt-4 space-y-4 text-xs">
                    <!-- 1. Pilih Desa -->
                    <div>
                        <label class="block font-bold text-forest mb-1">Pilih Desa / Tenant <span class="text-rose-500">*</span></label>
                        <select x-model="tenantPlanForm.tenant_id" required class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="">-- Pilih Desa --</option>
                            <template x-for="v in villagesList" :key="v.id">
                                <option :value="v.id" x-text="v.name + ' (' + v.code + ')' + (v.current_subscription ? ' - Saat ini: ' + v.current_subscription.plan.name : ' - Belum ada paket')"></option>
                            </template>
                        </select>
                    </div>

                    <!-- 2. Pilih Paket Langganan -->
                    <div>
                        <label class="block font-bold text-forest mb-1.5">Pilih Paket Langganan <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <template x-for="p in plansList" :key="p.id">
                                <div @click="tenantPlanForm.plan_id = p.id"
                                     class="p-3 rounded-card border cursor-pointer transition select-none flex flex-col justify-between"
                                     :class="Number(tenantPlanForm.plan_id) === Number(p.id) ? 'border-forest bg-forest text-white shadow-soft' : 'border-emerald-200 bg-bgMint hover:bg-emerald-50 text-textPrimary'">
                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-black text-xs" :class="Number(tenantPlanForm.plan_id) === Number(p.id) ? 'text-lime' : 'text-forest'" x-text="p.name"></span>
                                            <span x-show="p.tier_tag" class="text-[9px] px-1.5 py-0.2 rounded-full font-bold"
                                                  :class="Number(tenantPlanForm.plan_id) === Number(p.id) ? 'bg-lime text-forest' : 'bg-lime-soft text-forest'" x-text="p.tier_tag"></span>
                                        </div>
                                        <p class="text-[10px] line-clamp-2" :class="Number(tenantPlanForm.plan_id) === Number(p.id) ? 'text-slate-200' : 'text-textMuted'" x-text="p.description || 'Paket solusi SID Desa'"></p>
                                    </div>
                                    <div class="mt-3 pt-2 border-t" :class="Number(tenantPlanForm.plan_id) === Number(p.id) ? 'border-emerald-700' : 'border-emerald-100'">
                                        <p class="font-extrabold text-[11px]" :class="Number(tenantPlanForm.plan_id) === Number(p.id) ? 'text-lime' : 'text-forest'" x-text="formatRupiah(getYearlyPrice(p)) + ' / thn'"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- 3. Durasi & Status -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-forest mb-1">Durasi Langganan</label>
                            <select x-model.number="tenantPlanForm.duration_months" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                                <option :value="12">12 Bulan (1 Tahun - Diskon)</option>
                                <option :value="6">6 Bulan</option>
                                <option :value="3">3 Bulan</option>
                                <option :value="1">1 Bulan</option>
                                <option :value="24">24 Bulan (2 Tahun)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-forest mb-1">Status Aktivasi</label>
                            <select x-model="tenantPlanForm.status" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                                <option value="active">Active (Langganan Resmi)</option>
                                <option value="trial">Trial (Evaluasi 14 Hari)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-forest mb-1">Tanggal Mulai</label>
                            <input type="date" x-model="tenantPlanForm.starts_at" class="w-full px-3 py-1.5 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                    </div>

                    <!-- 4. Form Opsional User Admin Desa -->
                    <div class="p-3.5 rounded-card border border-emerald-200 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-1.5 text-forest font-extrabold">
                            <i data-lucide="user-check" class="w-4 h-4 text-emerald-600"></i>
                            <span>Hubungkan / Buat Pengguna Administrator Desa (Opsional)</span>
                        </div>
                        <p class="text-[10px] text-textMuted">Jika diisi, akun ini otomatis dikaitkan dengan desa dan dapat langsung login mengelola desa ini.</p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Nama Lengkap</label>
                                <input type="text" x-model="tenantPlanForm.admin_name" placeholder="Contoh: Budi Santoso (Kades)" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Email Login Desa</label>
                                <input type="email" x-model="tenantPlanForm.admin_email" placeholder="kades@desa.id" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Password (Default: desa123456)</label>
                                <input type="password" x-model="tenantPlanForm.admin_password" placeholder="Minimal 6 karakter" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-3 border-t border-emerald-100 flex items-center justify-end gap-2">
                        <button type="button" @click="modalActivatePlan = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted hover:text-forest">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-box bg-forest text-lime font-extrabold text-xs shadow-glow-forest hover:bg-forest-dark transition flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Simpan & Aktifkan Paket</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL KELOLA PENGGUNA DESA ==================== -->
    <div x-show="modalManageUsers" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalManageUsers = false" x-show="modalManageUsers" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalManageUsers" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-lime-soft text-forest flex items-center justify-center font-bold">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-forest text-base">Kelola Pengguna Administrator Desa</h3>
                            <p class="text-[11px] text-textMuted" x-text="'Desa: ' + (selectedTenantForUsers ? selectedTenantForUsers.name : '-')"></p>
                        </div>
                    </div>
                    <button @click="modalManageUsers = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <!-- Existing Users List -->
                <div class="mt-4 space-y-3">
                    <p class="font-bold text-forest text-xs uppercase tracking-wider">Pengguna Terhubung:</p>
                    <div class="divide-y divide-emerald-50 rounded-box border border-emerald-100 max-h-48 overflow-y-auto">
                        <template x-for="u in (selectedTenantForUsers ? (selectedTenantForUsers.users || []) : [])" :key="u.id">
                            <div class="p-2.5 flex items-center justify-between hover:bg-bgMint/40 transition">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-forest text-lime flex items-center justify-center font-bold text-[10px]" x-text="u.name.charAt(0)"></div>
                                    <div>
                                        <p class="font-extrabold text-forest text-xs" x-text="u.name"></p>
                                        <p class="text-[10px] text-textMuted" x-text="u.email"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-lime/20 text-forest" x-text="u.role || 'village_admin'"></span>
                                    <button @click="removeTenantUser(u)" class="p-1 rounded text-rose-500 hover:bg-rose-50 transition" title="Lepas pengguna dari desa">
                                        <i data-lucide="user-x" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                        <div x-show="!selectedTenantForUsers || !selectedTenantForUsers.users || selectedTenantForUsers.users.length === 0" class="p-4 text-center text-xs text-textMuted">
                            Belum ada pengguna yang terhubung ke desa ini.
                        </div>
                    </div>

                    <!-- Add New User Form -->
                    <form @submit.prevent="addTenantUser()" class="p-3.5 rounded-card border border-emerald-200 bg-bgMint space-y-2.5 mt-4">
                        <p class="font-bold text-forest text-xs flex items-center gap-1.5">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Tambah Pengguna Baru ke Desa</span>
                        </p>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newUserForm.name" required placeholder="Nama Lengkap" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Email Login <span class="text-rose-500">*</span></label>
                                <input type="email" x-model="newUserForm.email" required placeholder="user@desa.id" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Peran / Role</label>
                                <select x-model="newUserForm.role" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                                    <option value="village_admin">Administrator Desa (Kades/Sekdes)</option>
                                    <option value="operator">Operator Layanan</option>
                                    <option value="staff">Staff Pelaksana</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-textPrimary mb-0.5">Password (Default: desa123456)</label>
                                <input type="password" x-model="newUserForm.password" placeholder="Minimal 6 karakter" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                        </div>
                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="px-4 py-1.5 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark transition flex items-center gap-1.5">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Hubungkan Pengguna
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 pt-3 border-t border-emerald-100 flex justify-end">
                    <button type="button" @click="modalManageUsers = false" class="px-4 py-2 rounded-box text-xs font-bold bg-forest text-lime hover:bg-forest-dark">Selesai</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL RINCIAN MODUL & KUOTA DESA ==================== -->
    <div x-show="modalDetailModules" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalDetailModules = false" x-show="modalDetailModules" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalDetailModules" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-forest text-base">Rincian Hak Akses Modul &amp; Fitur Desa</h3>
                            <p class="text-[11px] text-textMuted" x-text="'Desa: ' + (selectedTenantForModules ? selectedTenantForModules.name : '-')"></p>
                        </div>
                    </div>
                    <button @click="modalDetailModules = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <p class="font-bold text-forest mb-2 uppercase text-[10px] tracking-wider">Modul Teraktivasi:</p>
                        <div class="grid grid-cols-2 gap-2">
                            <template x-for="tm in (selectedTenantForModules ? (selectedTenantForModules.tenant_modules || []) : [])" :key="tm.id">
                                <div class="p-2.5 rounded-box border flex items-center justify-between"
                                     :class="tm.status === 'active' ? 'bg-softGreen/30 border-emerald-200 text-forest' : 'bg-slate-50 border-slate-200 text-slate-400'">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                                        <span class="font-extrabold text-xs" x-text="tm.module ? tm.module.name : 'Modul #' + tm.module_id"></span>
                                    </div>
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase"
                                          :class="tm.status === 'active' ? 'bg-lime text-forest' : 'bg-slate-200 text-slate-600'" x-text="tm.status"></span>
                                </div>
                            </template>
                        </div>
                        <div x-show="!selectedTenantForModules || !selectedTenantForModules.tenant_modules || selectedTenantForModules.tenant_modules.length === 0" class="p-4 text-center text-slate-400 italic">
                            Belum ada modul aktif pada tenant ini.
                        </div>
                    </div>

                    <div class="pt-2 border-t border-emerald-100">
                        <p class="font-bold text-forest mb-2 uppercase text-[10px] tracking-wider">Hak Akses Fitur:</p>
                        <div class="space-y-1.5">
                            <template x-for="ent in (selectedTenantForModules ? (selectedTenantForModules.entitlements || []) : [])" :key="ent.id">
                                <div class="p-2 rounded border border-emerald-100 bg-bgMint flex items-center justify-between">
                                    <span class="font-bold text-forest" x-text="ent.feature ? ent.feature.name : 'Fitur #' + ent.feature_id"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-softGreen text-forest">Unlimited (Aktif)</span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" @click="modalDetailModules = false" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL TAMBAH TENANT DESA BARU ==================== -->
    <div x-show="modalCreateTenant" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalCreateTenant = false" x-show="modalCreateTenant" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalCreateTenant" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-2xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-black text-forest text-base">Tambah Instansi Tenant Desa Baru</h3>
                                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase bg-lime/30 text-forest border border-lime/50">SAAS MULTI-TENANT</span>
                            </div>
                            <p class="text-[11px] text-textMuted mt-0.5">Lengkapi data desa untuk penerbitan instansi tenant baru, konfigurasi subdomain, dan penanggung jawab.</p>
                        </div>
                    </div>
                    <button @click="modalCreateTenant = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form @submit.prevent="saveNewTenant()" class="mt-4 space-y-4 text-xs">
                    <!-- 1. DATA INSTANSI DESA & PENGATURAN TENANT CLOUD -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="server" class="w-4 h-4 text-emerald-600"></i>
                            <span>1. Data Instansi Desa &amp; Pengaturan Tenant Cloud</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Nama Desa / Instansi <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newTenantForm.name" required placeholder="Contoh: Desa Sukamaju" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Usulan Subdomain Tenant <span class="text-rose-500">*</span></label>
                                <div class="flex items-center">
                                    <input type="text" x-model="newTenantForm.subdomain" required placeholder="sukamaju" class="w-full px-3 py-2 text-xs rounded-l-box border border-emerald-200 bg-white text-textPrimary font-mono">
                                    <span class="px-2.5 py-2 bg-softGreen border border-l-0 border-emerald-200 rounded-r-box font-mono text-forest font-bold text-[11px]">.desadigital.id</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Custom Domain Desa (Opsional)</label>
                            <input type="text" x-model="newTenantForm.custom_domain" placeholder="Contoh: sukamaju.desa.id" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary font-mono">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Kecamatan <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newTenantForm.district" required placeholder="Contoh: Kec. Paseh" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Kabupaten / Kota <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newTenantForm.regency" required placeholder="Contoh: Kab. Bandung" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Provinsi <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newTenantForm.province" required placeholder="Contoh: Jawa Barat" class="w-full px-2.5 py-1.5 text-xs rounded border border-emerald-200 bg-white text-textPrimary">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Alamat Lengkap Kantor Desa</label>
                            <input type="text" x-model="newTenantForm.address" placeholder="Contoh: Jl. Raya Cipaku No. 45" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                        </div>
                    </div>

                    <!-- 2. DATA PEMESAN & PENANGGUNG JAWAB INSTANSI -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="user-check" class="w-4 h-4 text-emerald-600"></i>
                            <span>2. Data Pemesan &amp; Penanggung Jawab Instansi</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Nama Kepala Desa / Lurah</label>
                                <input type="text" x-model="newTenantForm.kades_name" placeholder="Contoh: Drs. H. Mamat Rohimat" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Nama Pemesan / Operator SID <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newTenantForm.contact_person" required placeholder="Contoh: Asep Supriatna, S.Kom" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Alamat Email Resmi <span class="text-rose-500">*</span></label>
                                <input type="email" x-model="newTenantForm.contact_email" required placeholder="desa.sukamaju@gmail.com" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Nomor WhatsApp Aktif <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="newTenantForm.contact_phone" required placeholder="0812-2244-8890" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                            </div>
                        </div>
                    </div>

                    <!-- 3. PAKET LANGGANAN AWAL -->
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2.5">
                        <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                            <i data-lucide="credit-card" class="w-4 h-4 text-emerald-600"></i>
                            <span>3. Paket Langganan Awal (Opsional)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Pilih Paket</label>
                                <select x-model="newTenantForm.initial_plan_id" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                                    <option value="">-- Tanpa Paket Langganan Terlebih Dahulu --</option>
                                    <template x-for="p in plansList" :key="p.id">
                                        <option :value="p.id" x-text="p.name + (p.tier_tag ? ' (' + p.tier_tag + ')' : '')"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-textPrimary mb-1">Durasi Langganan</label>
                                <select x-model.number="newTenantForm.initial_duration" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-white text-textPrimary">
                                    <option :value="12">12 Bulan (1 Tahun - Rekomendasi)</option>
                                    <option :value="6">6 Bulan</option>
                                    <option :value="3">3 Bulan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 pt-2 border-t border-emerald-100">
                        <button type="button" @click="modalCreateTenant = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted hover:text-forest">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-box bg-forest text-lime font-extrabold text-xs shadow-glow-forest hover:bg-forest-dark flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Simpan &amp; Terbitkan Tenant</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD PENGGUNA (USER) ==================== -->
    <div x-show="modalUserOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalUserOpen = false" x-show="modalUserOpen" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalUserOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-lg w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-forest text-base" x-text="isEditingUser ? 'Ubah Akun Pengguna' : 'Tambah Pengguna Baru'"></h3>
                            <p class="text-[11px] text-textMuted">Tentukan nama, email login, peran (Role), dan relasi tenant desa.</p>
                        </div>
                    </div>
                    <button @click="modalUserOpen = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form @submit.prevent="saveUser()" class="mt-4 space-y-3.5 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Depan <span class="text-rose-500">*</span></label>
                            <input type="text" x-model="userForm.nama_depan" required placeholder="Contoh: Asep" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nama Belakang</label>
                            <input type="text" x-model="userForm.nama_belakang" placeholder="Contoh: Supriatna" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Email Akun <span class="text-rose-500">*</span></label>
                            <input type="email" x-model="userForm.email" required placeholder="user@desadigital.id" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Nomor Kontak / WhatsApp (Nomer)</label>
                            <input type="text" x-model="userForm.nomer" placeholder="0812-xxxx-xxxx" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-textPrimary mb-1">Password <span x-show="!isEditingUser" class="text-rose-500">*</span></label>
                        <input type="password" x-model="userForm.password" :placeholder="isEditingUser ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 6 karakter'" :required="!isEditingUser" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Peran Pengguna (Role) <span class="text-rose-500">*</span></label>
                            <select x-model="userForm.role" required class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary font-bold">
                                <option value="superadmin" x-show="isSuperAdmin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="asisten">Asisten (Monitoring &amp; Support)</option>
                                <option value="tenant">Tenant</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Status Operasional Akun</label>
                            <select x-model="userForm.status" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                                <option value="active">Active (Aktif)</option>
                                <option value="inactive">Inactive (Nonaktif)</option>
                                <option value="suspended">Suspended (Ditangguhkan)</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="userForm.role !== 'admin' && userForm.role !== 'superadmin' && userForm.role !== 'asisten'">
                        <label class="block font-bold text-textPrimary mb-1">Instansi Tenant Desa Terkait (Member) <span class="text-rose-500">*</span></label>
                        <select x-model="userForm.tenant_id" :required="userForm.role !== 'admin' && userForm.role !== 'superadmin' && userForm.role !== 'asisten'" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                            <option value="">-- Pilih Tenant Desa --</option>
                            <template x-for="v in villagesList" :key="v.id">
                                <option :value="v.id" x-text="v.name + ' (' + (v.subdomain ? v.subdomain + '.desadigital.id' : v.code) + ')'"></option>
                            </template>
                        </select>
                        <p class="text-[10px] text-textMuted mt-1">Akun pengguna ini akan bertindak sebagai member pengelola data tenant desa terkait.</p>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 pt-2 border-t border-emerald-100">
                        <button type="button" @click="modalUserOpen = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted hover:text-forest">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-box bg-forest text-lime font-extrabold text-xs shadow-glow-forest hover:bg-forest-dark flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span x-text="isEditingUser ? 'Simpan Perubahan' : 'Tambah Pengguna'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD SUBSCRIBE (SINGLE SOURCE OF TRUTH) ==================== -->
    <div x-show="modalSubscriptionOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalSubscriptionOpen = false" x-show="modalSubscriptionOpen" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalSubscriptionOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="credit-card" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-black text-forest text-base" x-text="isEditingSubscription ? 'Ubah / Perpanjang Langganan' : 'Pembelian & Aktivasi Paket Baru'"></h3>
                                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase bg-lime/30 text-forest border border-lime/50">SSOT</span>
                            </div>
                            <p class="text-[11px] text-textMuted">Tabel subscriptions adalah sumber kebenaran tunggal hak akses modul desa.</p>
                        </div>
                    </div>
                    <button @click="modalSubscriptionOpen = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <form @submit.prevent="saveSubscription()" class="mt-4 space-y-3.5 text-xs">
                    <!-- Tenant Selection -->
                    <div>
                        <label class="block font-bold text-forest mb-1">Pilih Instansi Tenant Desa <span class="text-rose-500">*</span></label>
                        <select x-model="subscriptionForm.tenant_id" :disabled="isEditingSubscription" required class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary disabled:opacity-60">
                            <option value="">-- Pilih Desa --</option>
                            <template x-for="v in villagesList" :key="v.id">
                                <option :value="v.id" x-text="v.name + ' (' + (v.subdomain ? v.subdomain + '.desadigital.id' : v.code) + ')'"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Plan Selection -->
                    <div>
                        <label class="block font-bold text-forest mb-1">Pilih Paket Langganan <span class="text-rose-500">*</span></label>
                        <select x-model="subscriptionForm.plan_id" required class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary font-bold">
                            <option value="">-- Pilih Paket Langganan --</option>
                            <template x-for="p in plansList" :key="p.id">
                                <option :value="p.id" x-text="p.name + (p.tier_tag ? ' [' + p.tier_tag + ']' : '') + ' - ' + formatRupiah(getYearlyPrice(p)) + '/thn'"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Duration & Status -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Durasi Paket</label>
                            <select x-model.number="subscriptionForm.duration_months" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                                <option :value="12">12 Bulan (1 Tahun - Diskon Tahunan)</option>
                                <option :value="6">6 Bulan</option>
                                <option :value="3">3 Bulan</option>
                                <option :value="1">1 Bulan</option>
                                <option :value="24">24 Bulan (2 Tahun)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Status Langganan</label>
                            <select x-model="subscriptionForm.status" class="w-full px-3 py-2 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary font-bold">
                                <option value="active">Active (Resmi Aktif)</option>
                                <option value="trial">Trial (Masa Uji Coba)</option>
                                <option value="expired">Expired (Kedaluwarsa)</option>
                                <option value="cancelled">Cancelled (Dibatalkan)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Tanggal Mulai Berlaku</label>
                            <input type="date" x-model="subscriptionForm.starts_at" class="w-full px-3 py-1.5 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                        <div>
                            <label class="block font-bold text-textPrimary mb-1">Tanggal Berakhir (Masa Aktif)</label>
                            <input type="date" x-model="subscriptionForm.ends_at" class="w-full px-3 py-1.5 text-xs rounded-box border border-emerald-200 bg-bgMint focus:bg-white text-textPrimary">
                        </div>
                    </div>

                    <!-- Auto Sync Checkbox -->
                    <div class="p-3 bg-softGreen/40 rounded-box border border-emerald-200 space-y-1">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-forest text-xs">
                            <input type="checkbox" x-model="subscriptionForm.auto_sync" class="rounded text-forest focus:ring-lime">
                            <span>Auto-Sinkronisasi Hak Akses Modul &amp; Kuota Tenant</span>
                        </label>
                        <p class="text-[10px] text-textMuted pl-5">
                            Menyelaraskan modul yang disertakan dalam paket ini ke tabel <code>tenant_modules</code> dan hak kuota ke <code>tenant_feature_entitlements</code>.
                        </p>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 pt-2 border-t border-emerald-100">
                        <button type="button" @click="modalSubscriptionOpen = false" class="px-4 py-2 rounded-box text-xs font-bold text-textMuted hover:text-forest">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-box bg-forest text-lime font-extrabold text-xs shadow-glow-forest hover:bg-forest-dark flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span x-text="isEditingSubscription ? 'Simpan Perubahan' : 'Aktifkan & Sinkronkan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL DETAIL FAKTUR LANGGANAN & HAK AKSES ==================== -->
    <div x-show="modalDetailSubscriptionOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end items-stretch">
            <div @click="modalDetailSubscriptionOpen = false" x-show="modalDetailSubscriptionOpen" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalDetailSubscriptionOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative z-10 bg-white text-left max-w-2xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-box bg-forest text-lime flex items-center justify-center font-bold">
                            <i data-lucide="receipt" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-forest text-base" x-text="'Rincian Faktur ' + (selectedSubscription?.invoice_number || ('#SUB-' + (selectedSubscription ? (selectedSubscription.id_subscribe || selectedSubscription.id) : '')))"></h3>
                            <p class="text-[11px] text-textMuted">Rincian kontrak langganan, desa pemesan, relasi pengguna platform, dan modul tersinkronisasi.</p>
                        </div>
                    </div>
                    <button @click="modalDetailSubscriptionOpen = false" class="text-textMuted hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>

                <div class="mt-4 space-y-4 text-xs" x-show="selectedSubscription">
                    <div class="p-3.5 rounded-card border border-emerald-100 bg-bgMint/60 space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold text-textMuted uppercase">Status Langganan</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-emerald-200 font-mono text-[10px] font-bold text-forest" x-text="'#SUB-' + (selectedSubscription?.id_subscribe || selectedSubscription?.id)"></span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase"
                                  :class="selectedSubscription?.status === 'active' ? 'bg-lime text-forest' : 'bg-amber-100 text-amber-800'"
                                  x-text="selectedSubscription?.status"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-emerald-100">
                            <div>
                                <p class="text-[10px] text-textMuted">Tenant Desa</p>
                                <p class="font-extrabold text-forest text-sm" x-text="selectedSubscription?.tenant?.name || ('Tenant #' + selectedSubscription?.tenant_id)"></p>
                                <p class="font-mono text-[10px] text-emerald-700 font-bold" x-text="selectedSubscription?.tenant?.subdomain ? selectedSubscription.tenant.subdomain + '.desadigital.id' : ''"></p>
                                <p x-show="selectedSubscription?.tenant?.custom_domain" class="font-mono text-[10px] text-textMuted" x-text="'Custom: ' + selectedSubscription?.tenant?.custom_domain"></p>
                            </div>
                            <div>
                                <p class="text-[10px] text-textMuted">Paket Langganan</p>
                                <p class="font-extrabold text-forest text-sm" x-text="selectedSubscription?.plan?.name || ('Paket #' + selectedSubscription?.plan_id)"></p>
                                <p class="text-[11px] text-emerald-700 font-bold" x-text="formatRupiah(selectedSubscription?.total_amount > 0 ? selectedSubscription.total_amount : getYearlyPrice(selectedSubscription?.plan)) + ' / ' + (selectedSubscription?.durasi || selectedSubscription?.duration_months || 12) + ' bln'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Relasi Pengguna Platform -->
                    <div class="p-3.5 rounded-card border border-emerald-200 bg-white space-y-2.5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-forest font-extrabold text-[11px] uppercase tracking-wider">
                                <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                                <span>Detail Relasi Pengguna Platform</span>
                                <span class="px-2 py-0.2 rounded-full text-[10px] font-black bg-softGreen text-forest border border-emerald-200"
                                      x-text="getSubscriptionUsers(selectedSubscription).length + ' Akun'"></span>
                            </div>
                            <button type="button" @click="modalDetailSubscriptionOpen = false; switchTab('users')" class="text-[11px] font-bold text-emerald-700 hover:text-forest flex items-center gap-1">
                                <span>Kelola Pengguna</span>
                                <i data-lucide="arrow-right" class="w-3 h-3"></i>
                            </button>
                        </div>

                        <template x-if="getSubscriptionUsers(selectedSubscription).length > 0">
                            <div class="space-y-2">
                                <template x-for="u in getSubscriptionUsers(selectedSubscription)" :key="u.id">
                                    <div class="p-2.5 rounded-box border border-emerald-100 bg-bgMint/50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <div class="relative shrink-0">
                                                <div class="w-8 h-8 rounded-full bg-forest text-lime font-black flex items-center justify-center text-xs"
                                                     x-text="u.name ? u.name.charAt(0).toUpperCase() : 'U'"></div>
                                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                                                      :class="u.online ? 'bg-emerald-500' : 'bg-slate-300'"
                                                      :title="u.online ? 'Online' : 'Offline'"></span>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <p class="font-extrabold text-forest text-xs" x-text="u.name"></p>
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-mono font-bold bg-white text-emerald-800 border border-emerald-200"
                                                          x-text="'#ID-' + (u.id_user || u.id)"></span>
                                                    <span x-show="selectedSubscription?.tenant?.id_user && Number(selectedSubscription.tenant.id_user) === Number(u.id_user || u.id)"
                                                          class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-lime/40 text-forest border border-lime/60">Pemilik Tenant</span>
                                                </div>
                                                <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-textMuted mt-0.5">
                                                    <span class="flex items-center gap-1">
                                                        <i data-lucide="mail" class="w-3 h-3 text-emerald-600"></i>
                                                        <span x-text="u.email || '-'"></span>
                                                    </span>
                                                    <span class="flex items-center gap-1 font-mono text-textPrimary">
                                                        <i data-lucide="phone" class="w-3 h-3 text-emerald-600"></i>
                                                        <span x-text="u.nomer || u.phone || '-'"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 sm:justify-end pl-10 sm:pl-0">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                                                  :class="getUserRoleClass(u.role)"
                                                  x-text="getUserRoleLabel(u.role)"></span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                                                  :class="u.status === 'active' ? 'bg-lime/40 text-forest' : (u.status === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800')"
                                                  x-text="u.status || 'active'"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <template x-if="getSubscriptionUsers(selectedSubscription).length === 0">
                            <div class="p-3 rounded-box bg-slate-50 border border-slate-200 text-textMuted italic text-[11px]">
                                Belum ada akun Pengguna Platform yang berelasi langsung dengan tenant ini.
                            </div>
                        </template>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-3 rounded-card border border-emerald-100 bg-white">
                        <div>
                            <p class="text-[10px] font-bold text-textMuted">Tanggal Mulai</p>
                            <p class="font-mono text-xs font-bold text-forest" x-text="(selectedSubscription?.starts_at || selectedSubscription?.started_at) ? String(selectedSubscription.starts_at || selectedSubscription.started_at).substring(0, 10) : '-'"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-textMuted">Tanggal Berakhir</p>
                            <p class="font-mono text-xs font-bold text-forest" x-text="(selectedSubscription?.ends_at || selectedSubscription?.expired_at) ? String(selectedSubscription.ends_at || selectedSubscription.expired_at).substring(0, 10) : 'Selamanya'"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-textMuted">Durasi Kontrak</p>
                            <p class="text-xs font-bold text-forest" x-text="(selectedSubscription?.durasi || selectedSubscription?.duration_months || 12) + ' Bulan'"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-textMuted">Pembayaran</p>
                            <p class="text-xs font-bold uppercase" :class="selectedSubscription?.payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700'" x-text="selectedSubscription?.payment_status || 'paid'"></p>
                        </div>
                    </div>

                    <div class="p-3 rounded-card border border-emerald-100 bg-bgMint">
                        <p class="text-[10px] font-bold text-forest uppercase tracking-wider mb-2">Sinkronisasi Hak Akses Modul:</p>
                        <div class="space-y-1">
                            <template x-for="m in (selectedSubscription?.plan?.modules || [])" :key="m.id">
                                <div class="flex items-center gap-2 text-[11px] text-textPrimary">
                                    <i data-lucide="check-circle" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    <span class="font-bold" x-text="m.name || m.code"></span>
                                </div>
                            </template>
                            <div x-show="!selectedSubscription?.plan?.modules || selectedSubscription.plan.modules.length === 0" class="text-textMuted italic text-[11px]">
                                Termasuk seluruh modul standar SID Platform.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" @click="modalDetailSubscriptionOpen = false" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Side Drawer Pantau Tenant & Keamanan Desa -->
    <div x-show="modalMonitorTenantOpen" x-cloak @keydown.escape.window="modalMonitorTenantOpen = false" class="fixed inset-0 z-50 overflow-hidden">
        <div class="fixed inset-0 flex justify-end">
            <div @click="modalMonitorTenantOpen = false" x-show="modalMonitorTenantOpen"
                 x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-forest-dark/75 backdrop-blur-xs"></div>
            <div x-show="modalMonitorTenantOpen"
                 x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                 class="relative z-10 bg-white text-left max-w-2xl w-full h-full overflow-y-auto overscroll-contain p-6 shadow-2xl border-l border-emerald-200 space-y-5">
                <template x-if="monitorSelected">
                    <div class="space-y-5">
                        <!-- Header Drawer -->
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-emerald-100">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                                          :class="(monitorSelected.status === 'active' || monitorSelected.status === 'trial') ? 'bg-lime text-forest' : 'bg-rose-100 text-rose-700'"
                                          x-text="monitorSelected.status"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                          :class="monitorSelected.security_status === 'aman' ? 'bg-softGreen text-forest border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-300'"
                                          x-text="monitorSelected.security_status === 'aman' ? 'Keamanan Aman' : 'Perlu Perhatian'"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                          :class="monitorSelected.onboarding_ready ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'"
                                          x-text="monitorSelected.onboarding_ready ? 'Profil Siap' : 'Lengkapi Profil'"></span>
                                </div>
                                <h3 class="text-lg font-black text-forest mt-2" x-text="'Pantau: ' + monitorSelected.name"></h3>
                                <p class="text-xs font-mono text-textMuted" x-text="(monitorSelected.subdomain ? monitorSelected.subdomain + '.desadigital.id' : monitorSelected.code) + (monitorSelected.last_seen_at ? ' • Aktif terakhir: ' + new Date(monitorSelected.last_seen_at).toLocaleString('id-ID') : '')"></p>
                            </div>
                            <button type="button" @click="modalMonitorTenantOpen = false" class="p-2 rounded-lg text-textMuted hover:text-forest hover:bg-softGreen transition" title="Tutup">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <!-- Aksi Kontrol Cepat -->
                        <div class="drawer-actions-bar flex items-center gap-2 flex-wrap">
                            <button type="button" x-show="canAdminControl" @click="toggleMonitorStatus(monitorSelected)"
                                    class="px-3.5 py-2 rounded-box font-bold text-xs transition"
                                    :class="(monitorSelected.status === 'active' || monitorSelected.status === 'trial') ? 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' : 'bg-emerald-600 text-white hover:bg-emerald-700'"
                                    x-text="(monitorSelected.status === 'active' || monitorSelected.status === 'trial') ? 'Tangguhkan Layanan Desa' : 'Aktifkan Layanan Desa'"></button>
                            <button type="button" x-show="canAdminControl && (monitorSelected.active_tokens_count ?? 0) > 0" @click="forceLogoutMonitorTenant(monitorSelected)"
                                    class="px-3.5 py-2 rounded-box font-bold text-xs bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition">
                                Putus Semua Sesi Desa
                            </button>
                            <button type="button" @click="loadTenantMonitor()"
                                    class="ml-auto px-3 py-2 rounded-box bg-bgMint border border-emerald-200 text-forest font-bold text-xs hover:bg-softGreen transition flex items-center gap-1.5">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="monitorLoading ? 'animate-spin' : ''"></i>
                                Segarkan
                            </button>
                        </div>

                        <!-- KPI Ringkas Desa -->
                        <div class="drawer-kpi-grid grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                            <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                                <p class="text-[10px] font-bold uppercase text-textMuted">Paket Aktif</p>
                                <p class="font-extrabold text-forest mt-1 truncate" x-text="monitorSelected.plan_name"></p>
                                <p class="text-[10px] text-textMuted uppercase" x-text="monitorSelected.subscription_status"></p>
                            </div>
                            <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                                <p class="text-[10px] font-bold uppercase text-textMuted">User Online</p>
                                <p class="text-lg font-black text-emerald-600 mt-0.5" x-text="(monitorSelected.online_users_count ?? 0) + '/' + (monitorSelected.users_count ?? 0)"></p>
                            </div>
                            <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                                <p class="text-[10px] font-bold uppercase text-textMuted">Sesi Aktif</p>
                                <p class="text-lg font-black text-forest mt-0.5" x-text="monitorSelected.active_tokens_count ?? 0"></p>
                            </div>
                            <div class="p-3 rounded-box bg-bgMint border border-emerald-100">
                                <p class="text-[10px] font-bold uppercase text-textMuted">Alert Keamanan</p>
                                <p class="text-lg font-black mt-0.5" :class="(monitorSelected.security_alerts_count ?? 0) > 0 ? 'text-amber-600' : 'text-forest'" x-text="monitorSelected.security_alerts_count ?? 0"></p>
                            </div>
                        </div>

                        <!-- Info Kepala Desa & Kontak -->
                        <div class="p-4 rounded-card bg-slate-50 border border-slate-200/80 space-y-2.5 text-xs">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-textMuted">Info Kepala Desa &amp; Wilayah</p>
                            <div class="drawer-info-grid grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <div>
                                    <p class="text-[10px] text-textMuted font-bold">Kepala Desa</p>
                                    <p class="font-extrabold text-forest" x-text="monitorSelected.kades_name || '-'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-textMuted font-bold">Telepon / WA</p>
                                    <p class="font-bold text-textPrimary" x-text="monitorSelected.contact_phone || '-'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-textMuted font-bold">Email Desa</p>
                                    <p class="font-bold text-textPrimary truncate" x-text="monitorSelected.contact_email || '-'"></p>
                                </div>
                            </div>
                            <p class="text-[11px] text-textMuted pt-1 border-t border-slate-200/70"
                               x-text="([monitorSelected.district, monitorSelected.regency, monitorSelected.province].filter(v => v && v !== '-').join(', ') || '-') + (monitorSelected.address && monitorSelected.address !== '-' ? ' — ' + monitorSelected.address : '')"></p>
                        </div>

                        <!-- Kontrol Akun & Sesi Aktif (2 kolom otomatis saat drawer diperlebar) -->
                        <div class="drawer-two-col-grid grid grid-cols-1 gap-4 items-start">
                            <!-- Kontrol User & Keamanan Akun Desa -->
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-forest">Kontrol Akun User Desa</h4>
                                    <span class="text-[11px] font-bold text-textMuted" x-text="(monitorSelected.users?.length ?? 0) + ' Akun'"></span>
                                </div>
                                <div class="divide-y divide-emerald-50 rounded-box border border-emerald-100 bg-white max-h-60 overflow-y-auto px-3">
                                    <template x-for="u in (monitorSelected.users || [])" :key="u.id">
                                        <div class="py-3 flex flex-wrap items-center justify-between gap-2.5 text-xs">
                                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                                <div class="relative shrink-0">
                                                    <div class="w-8 h-8 rounded-full bg-forest text-lime font-black flex items-center justify-center text-xs"
                                                         x-text="u.name ? u.name.charAt(0).toUpperCase() : 'U'"></div>
                                                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full ring-2 ring-white"
                                                          :class="u.online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5 flex-wrap">
                                                        <span class="font-bold text-forest truncate" x-text="u.name"></span>
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase"
                                                              :class="u.status === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-softGreen text-forest'"
                                                              x-text="u.status || 'active'"></span>
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold"
                                                              :class="u.online ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                                              x-text="u.online ? 'Online' : 'Offline'"></span>
                                                    </div>
                                                    <p class="text-[11px] text-textMuted truncate" x-text="u.email + ' • ' + u.role"></p>
                                                    <p class="text-[10px] font-mono text-textMuted mt-0.5"
                                                       x-text="(u.active_tokens_count || 0) + ' sesi aktif' + (u.last_active_at ? ' • ' + new Date(u.last_active_at).toLocaleString('id-ID') : '')"></p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <button type="button" x-show="(u.active_tokens_count || 0) > 0 || u.online" @click="forceLogoutMonitorUser(u.id, u.name)"
                                                        class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition">Putus</button>
                                                <button type="button" x-show="u.role !== 'superadmin'" @click="toggleMonitorUserStatus(u)"
                                                        class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition"
                                                        :class="u.status === 'suspended' ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100'"
                                                        x-text="u.status === 'suspended' ? 'Aktifkan' : 'Tangguhkan'"></button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!monitorSelected.users || monitorSelected.users.length === 0">
                                        <p class="py-5 text-center text-xs text-textMuted">Belum ada akun user platform tertaut.</p>
                                    </template>
                                </div>
                            </div>

                            <!-- Sesi Aktif Desa Ini -->
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-forest">Sesi Aktif Desa Ini (Web &amp; API)</h4>
                                    <span class="text-[11px] font-bold text-textMuted"
                                          x-text="((monitorData.active_sessions || []).filter(s => Number(s.tenant_id) === Number(monitorSelected.id)).length) + ' Sesi'"></span>
                                </div>
                                <div class="divide-y divide-emerald-50 rounded-box border border-emerald-100 bg-white max-h-60 overflow-y-auto px-3">
                                    <template x-for="sess in (monitorData.active_sessions || []).filter(s => Number(s.tenant_id) === Number(monitorSelected.id))" :key="sess.uid">
                                        <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="w-2 h-2 rounded-full shrink-0" :class="sess.is_online ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                                    <span class="font-bold text-forest" x-text="sess.user_name"></span>
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-mono bg-emerald-50 text-emerald-800 border border-emerald-200" x-text="sess.label"></span>
                                                </div>
                                                <p class="text-[10px] font-mono text-textMuted mt-0.5" x-text="(sess.ip_address ? 'IP: ' + sess.ip_address + ' • ' : '') + (sess.last_used_at ? new Date(sess.last_used_at).toLocaleString('id-ID') : '-')"></p>
                                            </div>
                                            <button type="button" @click="revokeActiveSession(sess)"
                                                    class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 shrink-0">Cabut</button>
                                        </div>
                                    </template>
                                    <template x-if="(monitorData.active_sessions || []).filter(s => Number(s.tenant_id) === Number(monitorSelected.id)).length === 0">
                                        <p class="py-5 text-center text-xs text-textMuted">Tidak ada sesi aktif untuk desa ini.</p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Aktivitas & Keamanan Desa Ini -->
                        <div class="space-y-2.5">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-forest">Log Aktivitas &amp; Keamanan Terbaru</h4>
                            <div class="divide-y divide-emerald-50 rounded-box border border-emerald-100 bg-white max-h-56 overflow-y-auto px-3">
                                <template x-for="a in (monitorData.activities || []).filter(act => Number(act.tenant_id) === Number(monitorSelected.id))" :key="a.id">
                                    <div class="py-2 flex items-start justify-between gap-2 text-xs">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold uppercase"
                                                      :class="a.severity === 'danger' ? 'bg-rose-100 text-rose-700' : (a.severity === 'warning' ? 'bg-amber-100 text-amber-800' : 'bg-softGreen text-forest')"
                                                      x-text="a.severity === 'danger' ? 'Kritis' : (a.severity === 'warning' ? 'Peringatan' : 'Info')"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold bg-emerald-50 text-emerald-800" x-text="a.action"></span>
                                            </div>
                                            <p class="text-textPrimary mt-0.5" x-text="a.description"></p>
                                            <p class="text-[10px] text-textMuted" x-text="a.user_name + (a.ip_address ? ' • ' + a.ip_address : '')"></p>
                                        </div>
                                        <span class="text-[10px] font-mono text-textMuted whitespace-nowrap shrink-0" x-text="a.created_at ? new Date(a.created_at).toLocaleString('id-ID') : '-'"></span>
                                    </div>
                                </template>
                                <template x-if="(monitorData.activities || []).filter(act => Number(act.tenant_id) === Number(monitorSelected.id)).length === 0">
                                    <p class="py-4 text-center text-xs text-textMuted">Belum ada aktivitas tercatat untuk desa ini.</p>
                                </template>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-emerald-100 flex justify-end">
                            <button type="button" @click="modalMonitorTenantOpen = false" class="px-5 py-2 rounded-box bg-forest text-lime font-bold text-xs hover:bg-forest-dark">Tutup</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>


    <!-- Custom Danger Confirmation Modal -->
    <div x-show="dangerConfirm.open" x-cloak @keydown.escape.window="dangerConfirm.open = false" class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div @click="dangerConfirm.open = false" class="fixed inset-0 bg-forest-dark/70 backdrop-blur-xs"></div>
        <div class="relative z-10 bg-white rounded-card border border-emerald-200 shadow-2xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-base font-black text-forest" x-text="dangerConfirm.title"></h4>
                    <p class="text-xs text-textMuted mt-1 leading-relaxed" x-text="dangerConfirm.message"></p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-emerald-100">
                <button type="button" @click="dangerConfirm.open = false" class="px-4 py-2 rounded-box border border-slate-200 text-xs font-bold text-textPrimary hover:bg-slate-50">Batal</button>
                <button type="button" @click="executeDangerConfirm()" class="px-4 py-2 rounded-box bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Anchored Action Popover (Table Actions) -->
    <div x-show="actionPopover.open" x-cloak
         @click.away="actionPopover.open = false"
         @keydown.escape.window="actionPopover.open = false"
         @scroll.window="actionPopover.open = false"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         :style="`position: fixed; top: ${actionPopover.top}px; left: ${actionPopover.left}px; width: 216px; z-index: 60;`"
         class="bg-white rounded-xl border border-emerald-200 shadow-xl py-1.5 text-xs overflow-hidden">
        <div x-show="actionPopover.title" class="px-3 py-1.5 border-b border-emerald-100 bg-bgMint/70">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-textMuted truncate" x-text="actionPopover.title"></p>
        </div>
        <div class="py-1">
            <template x-for="(item, idx) in actionPopover.items" :key="idx">
                <button type="button"
                        @click="runActionPopover(item)"
                        class="w-full px-3 py-2 text-left font-bold flex items-center gap-2 transition"
                        :class="item.danger ? 'text-rose-600 hover:bg-rose-50 border-t border-emerald-50 mt-1 pt-2' : 'text-forest hover:bg-softGreen'">
                    <i :data-lucide="item.icon || 'circle'" class="w-3.5 h-3.5 shrink-0"></i>
                    <span class="truncate" x-text="item.label"></span>
                </button>
            </template>
        </div>
    </div>

</div>

<!-- Alpine Logic -->
<script>
    function superAdminApp(initialTab) {
        return {
            currentTab: initialTab || 'dashboard',
            currentUserRole: '{{ strtolower($user->role ?? 'superadmin') }}',
            sidebarCollapsed: false,
            mobileSidebarOpen: false,
            globalSearch: '',
            featureFilter: 'all',
            searchVillage: '',
            villageFilterStatus: 'all',

            // Modals & State for 4 Core CRUD modules
            modalDetailDesa: false,
            selectedVillage: null,
            modalEditDesa: false,
            editVillageForm: {
                id: null,
                name: '',
                subdomain: '',
                district: '',
                regency: '',
                province: '',
                kades_name: '',
                contact_person: '',
                contact_phone: '',
                contact_email: '',
                address: '',
                custom_domain: '',
                status: 'active'
            },
            modalCreateTenant: false,
            newTenantForm: {
                name: '',
                subdomain: '',
                custom_domain: '',
                district: '',
                regency: '',
                province: '',
                address: '',
                kades_name: '',
                contact_person: '',
                contact_email: '',
                contact_phone: '',
                initial_plan_id: '',
                initial_duration: 12
            },

            // User CRUD State
            modalUserOpen: false,
            isEditingUser: false,
            userForm: {
                id: null,
                name: '',
                email: '',
                password: '',
                role: 'village_admin',
                tenant_id: ''
            },
            searchUser: '',
            userFilterRole: 'all',
            userFilterTenant: 'all',

            // Subscription CRUD State (Single Source of Truth)
            modalSubscriptionOpen: false,
            isEditingSubscription: false,
            subscriptionForm: {
                id: null,
                tenant_id: '',
                plan_id: '',
                duration_months: 12,
                status: 'active',
                starts_at: new Date().toISOString().split('T')[0],
                ends_at: new Date(Date.now() + 365*24*60*60*1000).toISOString().split('T')[0],
                auto_sync: true
            },
            modalDetailSubscriptionOpen: false,
            selectedSubscription: null,
            searchSubscription: '',
            subscriptionFilterStatus: 'all',
            subscriptionFilterPlan: 'all',
            subscriptionFilterTenant: 'all',

            modalConfirmAction: false,
            confirmActionType: 'approve',
            confirmActionTarget: null,
            confirmSubdomainInput: '',
            confirmRejectReason: '',
            modalEditProfil: false,
            modalUbahPassword: false,
            planModalOpen: false,
            isEditingPlan: false,
            previewWebsiteModal: false,
            modalDetailRegistration: false,
            selectedRegistration: null,

            // Tenant Plan Activation & Management Modals & State
            modalActivatePlan: false,
            modalManageUsers: false,
            modalDetailModules: false,
            selectedTenantForUsers: null,
            selectedTenantForModules: null,
            tenantPlanSearch: '',
            tenantPlanFilterStatus: 'all',
            tenantPlanFilterPlan: 'all',
            tenantPlanForm: {
                tenant_id: '',
                plan_id: '',
                duration_months: 12,
                status: 'active',
                starts_at: new Date().toISOString().split('T')[0],
                admin_name: '',
                admin_email: '',
                admin_password: ''
            },
            newUserForm: {
                name: '',
                email: '',
                role: 'village_admin',
                password: ''
            },

            planForm: {
                id: null,
                code: '',
                name: '',
                tier_tag: '',
                description: '',
                monthly_price: 350000,
                yearly_price: 3500000,
                sort_order: 1,
                is_active: true,
                is_popular: false
            },

            toast: { show: false, title: '', message: '', type: 'success' },

            // Pre-loaded from Blade
            villagesList: @json($tenants ?? []),
            registrationsList: @json($registrations ?? []),
            plansList: @json($plans ?? []),
            subscriptionsList: @json($subscriptions ?? []),
            usersList: @json($users ?? []),
            settings: @json($settings ?? []),
            monitorData: { summary: {}, tenants: [], activities: [], active_sessions: [] },
            monitorLoading: false,
            monitorTenantId: '',
            monitorSelected: null,
            monitorFeedTab: 'all',
            modalMonitorTenantOpen: false,
            analyticsData: { summary: {}, region_stats: [], plan_distribution: [], quota_consumption: [], traffic_history: [], top_actions: [], role_sessions: [] },
            analyticsLoading: false,
            actionPopover: { open: false, top: 0, left: 0, title: '', items: [], triggerEl: null },
            dangerConfirm: { open: false, title: '', message: '', onConfirm: null },
            activitiesList: @json($activities ?? []),
            activitiesMeta: { current_page: 1, last_page: 1, total: {{ count($activities ?? []) }} },
            activitySearch: '',
            activityCategory: 'all',
            activitiesLoading: false,
            failedJobsList: [],

            tabTitles: {
                dashboard: 'Dashboard Platform Overview',
                monitor: 'Kontrol Tenant &bull; Monitoring Aktivasi & User Desa',
                tenants: 'Master Platform &bull; Tenant Desa',
                villages: 'Master Platform &bull; Tenant Desa',
                users: 'Master Platform &bull; Pengguna Platform',
                plans: 'Master Platform &bull; Paket Layanan',
                subscriptions: 'Master Platform &bull; Langganan & Faktur',
                subscribe: 'Master Platform &bull; Langganan & Faktur',
                modules: 'Core SaaS &bull; Master Modul',
                contracts: 'Core SaaS &bull; Kontrak API',
                features: 'Core SaaS &bull; Katalog Fitur & Kuota',
                entitlements: 'Core SaaS &bull; Aktivasi & Manajemen Paket Tenant',
                developer: 'Core SaaS &bull; Review & Developer',
                registrations: 'Master Platform &bull; Permohonan Pendaftaran',
                analytics: 'Platform &bull; Statistik Platform',
                activities: 'Platform &bull; Aktivitas Sistem',
                settings: 'Pengaturan &bull; Pengaturan Platform',
                profile: 'Pengaturan &bull; Profil Super Admin'
            },

            init() {
                if (this.currentTab === 'monitor') this.loadTenantMonitor();
                else if (this.currentTab === 'analytics') this.loadAnalytics();
                else if (this.currentTab === 'activities') this.loadActivities(1);
                else if (this.currentTab === 'settings' && this.isSuperAdmin) this.loadFailedJobs();

                // Idle session timeout (45 menit tanpa aktivitas)
                let idleTimer = null;
                const resetIdle = () => {
                    if (idleTimer) clearTimeout(idleTimer);
                    idleTimer = setTimeout(() => {
                        this.showToast('Sesi Berakhir', 'Anda keluar otomatis karena tidak ada aktivitas selama 45 menit.', 'error');
                        setTimeout(() => this.logoutAdmin(), 1500);
                    }, 45 * 60 * 1000);
                };
                ['mousemove', 'keydown', 'click', 'scroll'].forEach(ev => window.addEventListener(ev, resetIdle, { passive: true }));
                resetIdle();
            },

            get pendingCount() {
                return (this.registrationsList || []).filter(r => r.status === 'pending').length;
            },

            get filteredVillages() {
                let list = this.villagesList || [];
                if (this.villageFilterStatus !== 'all') {
                    list = list.filter(v => v.status === this.villageFilterStatus);
                }
                if (this.searchVillage) {
                    const q = this.searchVillage.toLowerCase();
                    list = list.filter(v =>
                        (v.name && v.name.toLowerCase().includes(q)) ||
                        (v.code && v.code.toLowerCase().includes(q)) ||
                        (v.subdomain && v.subdomain.toLowerCase().includes(q)) ||
                        (v.contact_person && v.contact_person.toLowerCase().includes(q)) ||
                        (v.kades_name && v.kades_name.toLowerCase().includes(q)) ||
                        (v.district && v.district.toLowerCase().includes(q)) ||
                        (v.regency && v.regency.toLowerCase().includes(q))
                    );
                }
                return list;
            },

            get filteredUsers() {
                let list = this.usersList || [];
                if (this.userFilterRole !== 'all') {
                    if (this.userFilterRole === 'tenant') {
                        list = list.filter(u => u.role === 'tenant' || u.role === 'village_admin' || u.role === 'operator' || u.role === 'staff');
                    } else if (this.userFilterRole === 'admin') {
                        list = list.filter(u => u.role === 'admin');
                    } else if (this.userFilterRole === 'superadmin') {
                        list = list.filter(u => u.role === 'superadmin');
                    } else {
                        list = list.filter(u => u.role === this.userFilterRole);
                    }
                }
                if (this.userFilterTenant !== 'all') {
                    list = list.filter(u => Number(u.tenant_id) === Number(this.userFilterTenant));
                }
                if (this.searchUser) {
                    const q = this.searchUser.toLowerCase();
                    list = list.filter(u =>
                        (u.name && u.name.toLowerCase().includes(q)) ||
                        (u.email && u.email.toLowerCase().includes(q)) ||
                        (u.tenant && u.tenant.name && u.tenant.name.toLowerCase().includes(q))
                    );
                }
                return list;
            },

            get filteredMonitorTenants() {
                let list = this.monitorData.tenants || [];
                const q = (this.globalSearch || '').trim().toLowerCase();
                if (q) {
                    list = list.filter(t =>
                        (t.name && t.name.toLowerCase().includes(q)) ||
                        (t.kades_name && t.kades_name.toLowerCase().includes(q)) ||
                        (t.subdomain && t.subdomain.toLowerCase().includes(q)) ||
                        (t.plan_name && t.plan_name.toLowerCase().includes(q))
                    );
                }
                return list;
            },

            get filteredSubscriptions() {
                let list = this.subscriptionsList || [];
                if (this.subscriptionFilterStatus === 'expiring_soon') {
                    const nowTs = Date.now();
                    const in30Days = nowTs + (30 * 24 * 60 * 60 * 1000);
                    list = list.filter(s => {
                        if (!['active', 'trial'].includes(s.status) || !s.ends_at) return false;
                        const endTs = new Date(s.ends_at).getTime();
                        return endTs >= nowTs && endTs <= in30Days;
                    });
                } else if (this.subscriptionFilterStatus !== 'all') {
                    list = list.filter(s => s.status === this.subscriptionFilterStatus);
                }
                if (this.subscriptionFilterPlan !== 'all') {
                    list = list.filter(s => Number(s.plan_id) === Number(this.subscriptionFilterPlan));
                }
                if (this.subscriptionFilterTenant !== 'all') {
                    list = list.filter(s => Number(s.tenant_id) === Number(this.subscriptionFilterTenant));
                }
                if (this.searchSubscription) {
                    const q = this.searchSubscription.toLowerCase();
                    list = list.filter(s =>
                        String(s.id).includes(q) ||
                        (s.invoice_number && s.invoice_number.toLowerCase().includes(q)) ||
                        (s.tenant && s.tenant.name && s.tenant.name.toLowerCase().includes(q)) ||
                        (s.tenant && s.tenant.subdomain && s.tenant.subdomain.toLowerCase().includes(q)) ||
                        (s.plan && s.plan.name && s.plan.name.toLowerCase().includes(q)) ||
                        this.getSubscriptionUsers(s).some(u =>
                            (u.name && u.name.toLowerCase().includes(q)) ||
                            (u.email && u.email.toLowerCase().includes(q)) ||
                            (u.nomer && u.nomer.toLowerCase().includes(q))
                        )
                    );
                }
                return list;
            },

            get filteredTenantPlans() {
                let list = this.villagesList;
                if (this.tenantPlanFilterStatus !== 'all') {
                    if (this.tenantPlanFilterStatus === 'none') {
                        list = list.filter(v => !v.current_subscription || !v.current_subscription.plan);
                    } else {
                        list = list.filter(v => v.current_subscription && v.current_subscription.status === this.tenantPlanFilterStatus);
                    }
                }
                if (this.tenantPlanFilterPlan !== 'all') {
                    list = list.filter(v => v.current_subscription && Number(v.current_subscription.plan_id) === Number(this.tenantPlanFilterPlan));
                }
                if (this.tenantPlanSearch) {
                    const q = this.tenantPlanSearch.toLowerCase();
                    list = list.filter(v =>
                        (v.name && v.name.toLowerCase().includes(q)) ||
                        (v.code && v.code.toLowerCase().includes(q)) ||
                        (v.contact_person && v.contact_person.toLowerCase().includes(q)) ||
                        (v.contact_email && v.contact_email.toLowerCase().includes(q)) ||
                        (v.current_subscription && v.current_subscription.plan && v.current_subscription.plan.name.toLowerCase().includes(q))
                    );
                }
                return list;
            },

            switchTab(tab) {
                this.currentTab = tab;
                this.mobileSidebarOpen = false;
                window.history.pushState(null, '', '/admin/' + tab);
                if (tab === 'monitor') {
                    this.loadTenantMonitor();
                } else if (tab === 'analytics') {
                    this.loadAnalytics();
                } else if (tab === 'activities') {
                    this.loadActivities(1);
                } else if (tab === 'settings' && this.isSuperAdmin) {
                    this.loadFailedJobs();
                }
                this.$nextTick(() => lucide.createIcons());
            },

            confirmDanger(title, message, onConfirm) {
                this.dangerConfirm = { open: true, title, message, onConfirm };
                this.$nextTick(() => lucide.createIcons());
            },

            async executeDangerConfirm() {
                const fn = this.dangerConfirm.onConfirm;
                this.dangerConfirm.open = false;
                if (typeof fn === 'function') {
                    await fn();
                }
            },

            async loadActivities(page = 1) {
                this.activitiesLoading = true;
                try {
                    const params = new URLSearchParams({
                        page: String(page),
                        per_page: '20',
                        category: this.activityCategory || 'all',
                        search: this.activitySearch || (this.globalSearch || ''),
                    });
                    const res = await fetch('/api/v1/admin/activities?' + params.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success && json.data) {
                        this.activitiesList = json.data.data || [];
                        this.activitiesMeta = {
                            current_page: json.data.current_page || 1,
                            last_page: json.data.last_page || 1,
                            total: json.data.total || 0,
                        };
                    }
                } catch (e) {
                    console.error('Load activities error', e);
                } finally {
                    this.activitiesLoading = false;
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            async loadFailedJobs() {
                if (!this.isSuperAdmin) return;
                try {
                    const res = await fetch('/api/v1/admin/failed-jobs', {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.failedJobsList = json.data || [];
                    }
                } catch (e) {}
            },

            async retryFailedJob(id) {
                try {
                    const res = await fetch('/api/v1/admin/failed-jobs/' + id + '/retry', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.showToast('Job Dijalankan Ulang', json.message);
                        await this.loadFailedJobs();
                    }
                } catch (e) {}
            },

            async deleteFailedJob(id) {
                try {
                    const res = await fetch('/api/v1/admin/failed-jobs/' + id, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.showToast('Job Dihapus', json.message);
                        await this.loadFailedJobs();
                    }
                } catch (e) {}
            },

            async loadAnalytics() {
                this.analyticsLoading = true;
                try {
                    const res = await fetch('/api/v1/admin/analytics', {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.analyticsData = json.data;
                    }
                } catch (e) {
                    console.error('Analytics load error', e);
                } finally {
                    this.analyticsLoading = false;
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            async loadTenantMonitor() {
                this.monitorLoading = true;
                try {
                    const qs = this.monitorTenantId ? ('?tenant_id=' + encodeURIComponent(this.monitorTenantId)) : '';
                    const res = await fetch('/api/v1/admin/tenant-monitor' + qs, {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.monitorData = json.data;
                        if (!this.monitorSelected && json.data.tenants && json.data.tenants.length > 0) {
                            this.monitorSelected = json.data.tenants[0];
                        } else if (this.monitorSelected && json.data.tenants) {
                            const updated = json.data.tenants.find(t => t.id === this.monitorSelected.id);
                            if (updated) this.monitorSelected = updated;
                        }
                    }
                } catch (e) {
                    console.error('Monitor load error', e);
                } finally {
                    this.monitorLoading = false;
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            openActionPopover(event, items, title = '') {
                const btn = event.currentTarget;
                if (this.actionPopover.open && this.actionPopover.triggerEl === btn) {
                    this.actionPopover.open = false;
                    return;
                }
                const rect = btn.getBoundingClientRect();
                const popW = 216;
                const estH = (items.length * 36) + (title ? 34 : 12);
                const spaceBelow = window.innerHeight - rect.bottom;
                const top = spaceBelow < estH + 12 && rect.top > estH + 12
                    ? Math.max(12, rect.top - estH - 6)
                    : Math.min(window.innerHeight - estH - 12, rect.bottom + 6);
                const left = Math.max(12, Math.min(window.innerWidth - popW - 12, rect.right - popW));

                this.actionPopover = {
                    open: true,
                    top: Math.round(top),
                    left: Math.round(left),
                    title,
                    items,
                    triggerEl: btn,
                };
                this.$nextTick(() => lucide.createIcons());
            },

            runActionPopover(item) {
                this.actionPopover.open = false;
                if (item && typeof item.action === 'function') {
                    item.action();
                }
            },

            selectMonitorTenant(tenant) {
                this.monitorSelected = tenant;
                this.modalMonitorTenantOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            get isSuperAdmin() {
                return this.currentUserRole === 'superadmin';
            },

            get canAdminControl() {
                return this.currentUserRole === 'superadmin' || this.currentUserRole === 'admin';
            },

            get filteredMonitorActivities() {
                const list = this.monitorData.activities || [];
                if (this.monitorFeedTab === 'security') {
                    return list.filter(a => a.is_security);
                }
                return list;
            },

            async toggleMonitorUserStatus(user) {
                try {
                    const res = await fetch('/api/v1/admin/tenant-monitor/users/' + user.id + '/toggle-status', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.showToast('Keamanan Akun', json.message);
                        await this.loadTenantMonitor();
                    } else {
                        this.showToast('Gagal', json?.message || 'Tidak dapat mengubah status user.', 'error');
                    }
                } catch (e) {
                    this.showToast('Gagal', 'Tidak dapat mengubah status user.', 'error');
                }
            },

            async revokeActiveSession(sess) {
                if (sess.session_type === 'desa_web') {
                    try {
                        const res = await fetch('/api/v1/admin/tenant-monitor/sessions/' + sess.session_id + '/revoke', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                            }
                        });
                        const json = await res.json();
                        if (json && json.success) {
                            this.showToast('Sesi Web Dicabut', json.message);
                            await this.loadTenantMonitor();
                        } else {
                            this.showToast('Gagal', json?.message || 'Gagal mencabut sesi.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal', 'Tidak dapat mencabut sesi.', 'error');
                    }
                    return;
                }
                await this.forceLogoutMonitorUser(sess.user_id, sess.user_name);
            },

            async forceLogoutMonitorUser(userId, userName) {
                try {
                    const res = await fetch('/api/v1/admin/tenant-monitor/users/' + userId + '/force-logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.showToast('Sesi Diputus', json.message);
                        await this.loadTenantMonitor();
                    } else {
                        this.showToast('Gagal', json?.message || `Gagal memutus sesi ${userName}.`, 'error');
                    }
                } catch (e) {
                    this.showToast('Gagal', `Tidak dapat memutus sesi ${userName}.`, 'error');
                }
            },

            async forceLogoutMonitorTenant(tenant) {
                try {
                    const res = await fetch('/api/v1/admin/tenant-monitor/tenants/' + tenant.id + '/force-logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        }
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.showToast('Sesi Desa Diputus', json.message);
                        await this.loadTenantMonitor();
                    } else {
                        this.showToast('Gagal', json?.message || 'Gagal memutus sesi tenant.', 'error');
                    }
                } catch (e) {
                    this.showToast('Gagal', 'Tidak dapat memutus sesi tenant.', 'error');
                }
            },

            async toggleMonitorStatus(tenant) {
                const nextStatus = (tenant.status === 'active' || tenant.status === 'trial') ? 'suspended' : 'active';
                try {
                    const res = await fetch('/api/v1/admin/tenants/' + tenant.id + '/status', {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + (localStorage.getItem('sid_token') || '')
                        },
                        body: JSON.stringify({ status: nextStatus })
                    });
                    const json = await res.json();
                    if (json && json.success) {
                        this.showToast('Status Diperbarui', `${tenant.name} sekarang berstatus ${nextStatus.toUpperCase()}.`);
                        await this.loadTenantMonitor();
                    }
                } catch (e) {
                    this.showToast('Gagal', 'Tidak dapat memperbarui status tenant.', 'error');
                }
            },

            showToast(title, message, type = 'success') {
                this.toast = { show: true, title, message, type };
                setTimeout(() => { this.toast.show = false; }, 4000);
                this.$nextTick(() => lucide.createIcons());
            },

            openModalDetailDesa(village) {
                this.selectedVillage = village;
                this.modalDetailDesa = true;
                this.$nextTick(() => lucide.createIcons());
            },

            openModalEditDesa(village) {
                this.selectedVillage = village;
                this.editVillageForm = {
                    id: village.id,
                    name: village.name,
                    subdomain: village.subdomain || '',
                    custom_domain: village.custom_domain || '',
                    district: village.district || '',
                    regency: village.regency || '',
                    province: village.province || '',
                    kades_name: village.kades_name || '',
                    contact_person: village.contact_person || '',
                    contact_phone: village.contact_phone || '',
                    contact_email: village.contact_email || '',
                    address: village.address || '',
                    status: village.status || 'active'
                };
                this.modalEditDesa = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveEditDesa() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/tenants/${this.editVillageForm.id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(this.editVillageForm)
                    });
                    const resData = await res.json();
                    if (res.ok) {
                        const target = this.villagesList.find(v => v.id === this.editVillageForm.id);
                        if (target) {
                            Object.assign(target, this.editVillageForm);
                        }
                        this.showToast('Berhasil', 'Data tenant desa berhasil diperbarui.', 'success');
                        this.modalEditDesa = false;
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal memperbarui desa.', 'error');
                    }
                } catch(e) {
                    this.showToast('Gagal', e.message, 'error');
                }
            },

            openCreateTenantModal() {
                this.newTenantForm = {
                    name: '',
                    subdomain: '',
                    custom_domain: '',
                    district: '',
                    regency: '',
                    province: '',
                    address: '',
                    kades_name: '',
                    contact_person: '',
                    contact_email: '',
                    contact_phone: '',
                    initial_plan_id: (this.plansList.length ? this.plansList[0].id : ''),
                    initial_duration: 12
                };
                this.modalCreateTenant = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveNewTenant() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch('/api/v1/admin/tenants', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(this.newTenantForm)
                    });
                    const resData = await res.json();
                    if (res.ok && resData.data) {
                        this.villagesList.unshift(resData.data);
                        this.showToast('Tenant Diterbitkan', `Tenant untuk ${resData.data.name} berhasil dibuat.`, 'success');
                        this.modalCreateTenant = false;
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal membuat tenant.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            async deleteTenant(village) {
                if (!confirm(`Hapus tenant "${village.name}" (${village.subdomain || village.code}) beserta seluruh relasinya?`)) return;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/tenants/${village.id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
                    });
                    const resData = await res.json();
                    if (res.ok) {
                        this.villagesList = this.villagesList.filter(v => v.id !== village.id);
                        this.showToast('Tenant Dihapus', `Tenant ${village.name} berhasil dihapus.`, 'info');
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal menghapus tenant.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            // ==================== USER CRUD METHODS ====================
            openCreateUserModal() {
                this.isEditingUser = false;
                this.userForm = {
                    id: null,
                    nama_depan: '',
                    nama_belakang: '',
                    name: '',
                    email: '',
                    nomer: '',
                    password: '',
                    role: 'tenant',
                    status: 'active',
                    tenant_id: (this.villagesList.length ? this.villagesList[0].id : '')
                };
                this.modalUserOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            openEditUserModal(user) {
                this.isEditingUser = true;
                const nameParts = (user.name || '').trim().split(' ');
                let role = user.role || 'tenant';
                if (['village_admin', 'operator', 'staff'].includes(role)) {
                    role = 'tenant';
                }
                this.userForm = {
                    id: user.id_user || user.id,
                    nama_depan: user.nama_depan || nameParts[0] || '',
                    nama_belakang: user.nama_belakang || (nameParts.length > 1 ? nameParts.slice(1).join(' ') : ''),
                    name: user.name || '',
                    email: user.email || '',
                    nomer: user.nomer || user.phone || '',
                    password: '',
                    role: role,
                    status: user.status || 'active',
                    tenant_id: user.tenant_id || ''
                };
                this.modalUserOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveUser() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const isEdit = this.isEditingUser;
                    const url = isEdit ? `/api/v1/admin/users/${this.userForm.id}` : '/api/v1/admin/users';
                    const method = isEdit ? 'PUT' : 'POST';

                    const fullName = (this.userForm.nama_depan + ' ' + (this.userForm.nama_belakang || '')).trim() || this.userForm.name;
                    const isSuper = this.userForm.role === 'admin' || this.userForm.role === 'superadmin' || this.userForm.role === 'asisten';

                    const payload = {
                        name: fullName,
                        nama_depan: this.userForm.nama_depan,
                        nama_belakang: this.userForm.nama_belakang,
                        email: this.userForm.email,
                        nomer: this.userForm.nomer,
                        role: this.userForm.role,
                        status: this.userForm.status,
                        tenant_id: isSuper ? null : (this.userForm.tenant_id || null)
                    };
                    if (this.userForm.password) {
                        payload.password = this.userForm.password;
                    }

                    const res = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(payload)
                    });

                    const resData = await res.json();
                    if (res.ok && resData.data) {
                        if (isEdit) {
                            const idx = this.usersList.findIndex(u => u.id === this.userForm.id);
                            if (idx !== -1) this.usersList[idx] = resData.data;
                            this.showToast('Pengguna Diperbarui', `Akun ${resData.data.name} berhasil diperbarui.`, 'success');
                        } else {
                            this.usersList.unshift(resData.data);
                            this.showToast('Pengguna Dibuat', `Pengguna ${resData.data.name} berhasil ditambahkan.`, 'success');
                        }
                        this.modalUserOpen = false;
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal menyimpan pengguna.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            async deleteUser(user) {
                if (!confirm(`Hapus pengguna "${user.name}" (${user.email})?`)) return;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/users/${user.id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
                    });
                    const resData = await res.json();
                    if (res.ok) {
                        this.usersList = this.usersList.filter(u => u.id !== user.id);
                        this.showToast('Pengguna Dihapus', `Akun ${user.name} berhasil dihapus.`, 'info');
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal menghapus pengguna.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            // ==================== SUBSCRIPTION CRUD METHODS (SSOT) ====================
            openCreateSubscriptionModal() {
                this.isEditingSubscription = false;
                const defaultTenant = this.villagesList.length ? this.villagesList[0].id : '';
                const defaultPlan = this.plansList.length ? this.plansList[0].id : '';
                const today = new Date().toISOString().split('T')[0];
                const oneYearLater = new Date(Date.now() + 365*24*60*60*1000).toISOString().split('T')[0];

                this.subscriptionForm = {
                    id: null,
                    tenant_id: defaultTenant,
                    plan_id: defaultPlan,
                    duration_months: 12,
                    status: 'active',
                    starts_at: today,
                    ends_at: oneYearLater,
                    auto_sync: true
                };
                this.modalSubscriptionOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            openEditSubscriptionModal(sub) {
                this.isEditingSubscription = true;
                this.subscriptionForm = {
                    id: sub.id,
                    tenant_id: sub.tenant_id,
                    plan_id: sub.plan_id,
                    duration_months: 12,
                    status: sub.status,
                    starts_at: sub.starts_at ? String(sub.starts_at).substring(0, 10) : new Date().toISOString().split('T')[0],
                    ends_at: sub.ends_at ? String(sub.ends_at).substring(0, 10) : '',
                    auto_sync: true
                };
                this.modalSubscriptionOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            openDetailSubscriptionModal(sub) {
                this.selectedSubscription = sub;
                this.modalDetailSubscriptionOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveSubscription() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const isEdit = this.isEditingSubscription;
                    const url = isEdit ? `/api/v1/admin/subscriptions/${this.subscriptionForm.id}` : '/api/v1/admin/subscriptions';
                    const method = isEdit ? 'PUT' : 'POST';

                    const payload = {
                        tenant_id: this.subscriptionForm.tenant_id,
                        plan_id: this.subscriptionForm.plan_id,
                        duration_months: Number(this.subscriptionForm.duration_months) || 12,
                        status: this.subscriptionForm.status,
                        starts_at: this.subscriptionForm.starts_at,
                        ends_at: this.subscriptionForm.ends_at || null,
                        auto_sync: !!this.subscriptionForm.auto_sync
                    };

                    const res = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(payload)
                    });

                    const resData = await res.json();
                    if (res.ok && resData.data) {
                        if (isEdit) {
                            const idx = this.subscriptionsList.findIndex(s => s.id === this.subscriptionForm.id);
                            if (idx !== -1) this.subscriptionsList[idx] = resData.data;
                            this.showToast('Langganan Diperbarui', 'Perubahan langganan dan sinkronisasi modul berhasil.', 'success');
                        } else {
                            this.subscriptionsList.unshift(resData.data);
                            this.showToast('Langganan Diaktifkan', 'Kontrak langganan berhasil dicatat dan hak modul tersinkronkan (SSOT).', 'success');
                        }

                        // Also update tenant's current_subscription in villagesList
                        const tenantTarget = this.villagesList.find(v => v.id === resData.data.tenant_id);
                        if (tenantTarget && (resData.data.status === 'active' || resData.data.status === 'trial')) {
                            tenantTarget.current_subscription = resData.data;
                            tenantTarget.plan = resData.data.plan;
                        }

                        this.modalSubscriptionOpen = false;
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal menyimpan langganan.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            async cancelSubscription(sub) {
                if (!confirm(`Batalkan kontrak langganan #SUB-${sub.id} untuk ${sub.tenant ? sub.tenant.name : 'Desa'}? Modul akan dinonaktifkan.`)) return;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/subscriptions/${sub.id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
                    });
                    const resData = await res.json();
                    if (res.ok) {
                        sub.status = 'cancelled';
                        this.showToast('Dibatalkan', `Langganan #SUB-${sub.id} dibatalkan dan modul dinonaktifkan.`, 'info');
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal membatalkan langganan.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            openModalDetailRegistration(reg) {
                this.selectedRegistration = reg;
                this.modalDetailRegistration = true;
                this.$nextTick(() => lucide.createIcons());
            },

            openConfirmModal(type, target) {
                this.confirmActionType = type;
                this.confirmActionTarget = target;
                if (type === 'approve') {
                    this.confirmSubdomainInput = target.requested_subdomain || target.subdomain || target.village_name.toLowerCase().replace(/[^a-z0-9]/g, '');
                } else {
                    this.confirmRejectReason = '';
                }
                this.modalConfirmAction = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async executeConfirmAction() {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                if (this.confirmActionType === 'approve') {
                    try {
                        const res = await fetch(`/api/v1/admin/registrations/${this.confirmActionTarget.id}/approve`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({ subdomain: this.confirmSubdomainInput })
                        });
                        if (res.ok) {
                            this.confirmActionTarget.status = 'approved';
                            this.showToast('Persetujuan Berhasil', `Tenant untuk ${this.confirmActionTarget.village_name} telah aktif di subdomain ${this.confirmSubdomainInput}.desadigital.id`, 'success');
                            this.modalConfirmAction = false;
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    } catch(e) {
                        this.showToast('Gagal', e.message, 'error');
                    }
                } else {
                    try {
                        const res = await fetch(`/api/v1/admin/registrations/${this.confirmActionTarget.id}/reject`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({ reason: this.confirmRejectReason || 'Berkas tidak lengkap' })
                        });
                        if (res.ok) {
                            this.confirmActionTarget.status = 'rejected';
                            this.showToast('Ditolak', 'Permohonan pendaftaran telah berstatus ditolak.', 'info');
                            this.modalConfirmAction = false;
                        }
                    } catch(e) {
                        this.showToast('Gagal', e.message, 'error');
                    }
                }
            },

            async toggleVillageStatus(village) {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/villages/${village.id}/toggle-status`, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        }
                    });
                    if (res.ok) {
                        village.status = village.status === 'active' ? 'inactive' : 'active';
                        this.showToast('Status Diperbarui', `Status ${village.name} diubah menjadi ${village.status}`, 'success');
                    }
                } catch (e) {
                    this.showToast('Gagal', e.message, 'error');
                }
            },

            getPriceByDuration(plan, duration) {
                if (!plan || !plan.prices || !plan.prices.length) return 0;
                const p = plan.prices.find(pr => Number(pr.duration_months) === Number(duration));
                if (p) return Number(p.discount_price > 0 ? p.discount_price : p.price);
                if (duration === 12) {
                    const y = plan.prices.find(pr => pr.billing_cycle === 'yearly');
                    if (y) return Number(y.discount_price > 0 ? y.discount_price : y.price);
                }
                return 0;
            },

            getMonthlyPrice(plan) {
                return this.getPriceByDuration(plan, 6) || this.getPriceByDuration(plan, 1);
            },

            getYearlyPrice(plan) {
                return this.getPriceByDuration(plan, 12);
            },

            formatRupiah(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            },

            openCreatePlanModal() {
                this.isEditingPlan = false;
                this.planForm = {
                    id: null,
                    code: 'paket_desa_' + Math.floor(Math.random() * 900 + 100),
                    name: '',
                    tier_tag: 'Standar',
                    description: '',
                    sort_order: this.plansList.length + 1,
                    is_active: true,
                    is_popular: false,
                    is_custom_price: false,
                    custom_cta_text: 'Pilih Paket',
                    p12_orig: 4200000,
                    p12_disc: 2990000,
                    p6_orig: 2100000,
                    p6_disc: 1600000,
                    p3_orig: 1050000,
                    p3_disc: 850000,
                    modules: ['resident_management', 'family_management']
                };
                this.planModalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            openEditPlanModal(plan) {
                this.isEditingPlan = true;
                const p12 = (plan.prices || []).find(p => Number(p.duration_months) === 12) || (plan.prices || []).find(p => p.billing_cycle === 'yearly');
                const p6 = (plan.prices || []).find(p => Number(p.duration_months) === 6);
                const p3 = (plan.prices || []).find(p => Number(p.duration_months) === 3);

                const modCodes = (plan.modules || []).map(m => m.code || m.module_code);

                this.planForm = {
                    id: plan.id,
                    code: plan.code,
                    name: plan.name,
                    tier_tag: plan.tier_tag || '',
                    description: plan.description || '',
                    sort_order: plan.order || plan.sort_order || 1,
                    is_active: !!plan.is_active,
                    is_popular: !!plan.is_popular,
                    is_custom_price: !!plan.is_custom_price,
                    custom_cta_text: plan.custom_cta_text || 'Pilih Paket',
                    p12_orig: p12 ? Number(p12.original_price || p12.price) : 0,
                    p12_disc: p12 ? Number(p12.discount_price || p12.price) : 0,
                    p6_orig: p6 ? Number(p6.original_price || p6.price) : 0,
                    p6_disc: p6 ? Number(p6.discount_price || p6.price) : 0,
                    p3_orig: p3 ? Number(p3.original_price || p3.price) : 0,
                    p3_disc: p3 ? Number(p3.discount_price || p3.price) : 0,
                    modules: modCodes.length ? modCodes : ['resident_management']
                };
                this.planModalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async savePlan() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const isEdit = this.isEditingPlan;
                    const url = isEdit ? `/api/v1/admin/plans/${this.planForm.id}` : '/api/v1/admin/plans';
                    const method = isEdit ? 'PUT' : 'POST';

                    const calcDisc = (orig, disc) => (orig > disc && orig > 0) ? Math.round(((orig - disc) / orig) * 100) : 0;

                    const payload = {
                        name: this.planForm.name,
                        tier_tag: this.planForm.tier_tag,
                        description: this.planForm.description,
                        sort_order: Number(this.planForm.sort_order) || 1,
                        order: Number(this.planForm.sort_order) || 1,
                        is_active: !!this.planForm.is_active,
                        is_popular: !!this.planForm.is_popular,
                        is_custom_price: !!this.planForm.is_custom_price,
                        custom_cta_text: this.planForm.custom_cta_text,
                        prices: [
                            {
                                duration_months: 12,
                                billing_cycle: 'yearly',
                                original_price: Number(this.planForm.p12_orig) || 0,
                                price: Number(this.planForm.p12_disc) || Number(this.planForm.p12_orig) || 0,
                                discount_price: Number(this.planForm.p12_disc) || Number(this.planForm.p12_orig) || 0,
                                discount_percent: calcDisc(Number(this.planForm.p12_orig) || 0, Number(this.planForm.p12_disc) || 0)
                            },
                            {
                                duration_months: 6,
                                billing_cycle: 'monthly',
                                original_price: Number(this.planForm.p6_orig) || 0,
                                price: Number(this.planForm.p6_disc) || Number(this.planForm.p6_orig) || 0,
                                discount_price: Number(this.planForm.p6_disc) || Number(this.planForm.p6_orig) || 0,
                                discount_percent: calcDisc(Number(this.planForm.p6_orig) || 0, Number(this.planForm.p6_disc) || 0)
                            },
                            {
                                duration_months: 3,
                                billing_cycle: 'monthly',
                                original_price: Number(this.planForm.p3_orig) || 0,
                                price: Number(this.planForm.p3_disc) || Number(this.planForm.p3_orig) || 0,
                                discount_price: Number(this.planForm.p3_disc) || Number(this.planForm.p3_orig) || 0,
                                discount_percent: calcDisc(Number(this.planForm.p3_orig) || 0, Number(this.planForm.p3_disc) || 0)
                            }
                        ],
                        modules: this.planForm.modules
                    };

                    if (!isEdit) {
                        payload.code = this.planForm.code.toLowerCase().replace(/[^a-z0-9_]/g, '_');
                    }

                    const res = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(payload)
                    });

                    const resData = await res.json();
                    if (res.ok && resData.data) {
                        if (isEdit) {
                            const idx = this.plansList.findIndex(p => p.id === this.planForm.id);
                            if (idx !== -1) this.plansList[idx] = resData.data;
                            this.showToast('Paket Diperbarui', `Paket ${resData.data.name} berhasil disinkronkan ke website publik.`, 'success');
                        } else {
                            this.plansList.push(resData.data);
                            this.showToast('Paket Dibuat', `Paket ${resData.data.name} berhasil ditambahkan ke katalog & website publik.`, 'success');
                        }
                        this.planModalOpen = false;
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        this.showToast('Gagal', resData.message || 'Terjadi kesalahan.', 'error');
                    }
                } catch(e) {
                    this.showToast('Gagal', e.message, 'error');
                }
            },

            async deletePlan(plan) {
                if (!confirm(`Hapus atau arsipkan paket "${plan.name}"?`)) return;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/plans/${plan.id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token }
                    });
                    if (res.ok) {
                        this.plansList = this.plansList.filter(p => p.id !== plan.id);
                        this.showToast('Paket Dihapus', `Paket ${plan.name} berhasil dihapus.`, 'info');
                    }
                } catch(e) {
                    this.showToast('Gagal', e.message, 'error');
                }
            },

            async togglePlanStatus(plan) {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const newStatus = !plan.is_active;
                    const res = await fetch(`/api/v1/admin/plans/${plan.id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ is_active: newStatus })
                    });
                    if (res.ok) {
                        plan.is_active = newStatus;
                        this.showToast('Status Paket', `Paket ${plan.name} ${newStatus ? 'Aktif' : 'Disembunyikan'}`, 'success');
                    }
                } catch(e) {
                    this.showToast('Gagal', e.message, 'error');
                }
            },

            async reorderPlan(plan, direction) {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/plans/${plan.id}/reorder`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ direction: direction })
                    });
                    if (res.ok) {
                        this.showToast('Urutan Berhasil', 'Urutan paket berhasil diperbarui.', 'success');
                        setTimeout(() => window.location.reload(), 500);
                    }
                } catch(e) {
                    this.showToast('Gagal Reorder', e.message, 'error');
                }
            },

            // ==================== TENANT PLAN ACTIVATION & USER MANAGEMENT ====================
            formatDateRange(startsAt, endsAt) {
                if (!startsAt && !endsAt) return '-';
                const s = startsAt ? String(startsAt).substring(0, 10) : '-';
                const e = endsAt ? String(endsAt).substring(0, 10) : 'Selamanya';
                return `${s} s/d ${e}`;
            },

            getDaysRemainingClass(sub) {
                if (!sub || sub.status !== 'active') return 'text-slate-500';
                if (!sub.ends_at) return 'text-emerald-700 font-extrabold';
                const days = Math.ceil((new Date(sub.ends_at) - new Date()) / (1000 * 60 * 60 * 24));
                if (days < 0) return 'text-rose-600 font-extrabold';
                if (days <= 14) return 'text-amber-600 font-extrabold';
                return 'text-emerald-700 font-bold';
            },

            getDaysRemainingText(sub) {
                if (!sub) return '';
                if (sub.status === 'cancelled') return 'Langganan Dinonaktifkan';
                if (!sub.ends_at) return 'Aktif Permanen (Lifetime)';
                const days = Math.ceil((new Date(sub.ends_at) - new Date()) / (1000 * 60 * 60 * 24));
                if (days < 0) return `Kedaluwarsa ${Math.abs(days)} hari lalu`;
                if (days === 0) return 'Berakhir hari ini';
                return `${days} hari tersisa`;
            },

            getSubscriptionUsers(sub) {
                if (!sub) return [];
                const usersMap = new Map();
                const pushUser = (u) => {
                    if (!u || !u.id) return;
                    if (!usersMap.has(Number(u.id))) {
                        usersMap.set(Number(u.id), u);
                    }
                };

                if (sub.tenant?.user) pushUser(sub.tenant.user);
                if (Array.isArray(sub.tenant?.users)) {
                    sub.tenant.users.forEach(pushUser);
                }

                // Fallback dari usersList jika relasi belum tersarang atau baru ditambahkan
                const tenantId = Number(sub.tenant_id || sub.id_tenant || sub.tenant?.id || 0);
                const ownerUserId = Number(sub.tenant?.id_user || 0);
                if (Array.isArray(this.usersList)) {
                    this.usersList.forEach(u => {
                        if ((ownerUserId && Number(u.id_user || u.id) === ownerUserId) ||
                            (tenantId && Number(u.tenant_id) === tenantId)) {
                            pushUser(u);
                        }
                    });
                }

                return Array.from(usersMap.values());
            },

            getSubscriptionPrimaryUser(sub) {
                const list = this.getSubscriptionUsers(sub);
                if (!list.length) return null;
                const ownerId = Number(sub?.tenant?.id_user || 0);
                if (ownerId) {
                    const owner = list.find(u => Number(u.id_user || u.id) === ownerId);
                    if (owner) return owner;
                }
                return list[0];
            },

            getUserRoleLabel(role) {
                if (role === 'superadmin') return 'Super Admin';
                if (role === 'admin') return 'Admin';
                return 'Tenant';
            },

            getUserRoleClass(role) {
                if (role === 'superadmin') return 'bg-forest text-lime border border-lime/30';
                if (role === 'admin') return 'bg-emerald-600 text-white border border-emerald-700';
                return 'bg-emerald-100 text-emerald-800 border border-emerald-200';
            },

            openActivatePlanModal(tenant = null) {
                const defaultPlanId = this.plansList.length ? this.plansList[0].id : '';
                this.tenantPlanForm = {
                    tenant_id: tenant ? tenant.id : (this.villagesList[0]?.id || ''),
                    plan_id: (tenant && tenant.current_subscription ? tenant.current_subscription.plan_id : defaultPlanId),
                    duration_months: 12,
                    status: 'active',
                    starts_at: new Date().toISOString().split('T')[0],
                    admin_name: tenant?.contact_person || '',
                    admin_email: tenant?.contact_email || '',
                    admin_password: ''
                };
                this.modalActivatePlan = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveActivatePlan() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch('/api/v1/admin/tenant-plans', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(this.tenantPlanForm)
                    });

                    const resData = await res.json();
                    if (res.ok && resData.success) {
                        this.showToast('Paket Aktif', resData.message || 'Paket berhasil diaktifkan untuk desa.', 'success');
                        this.modalActivatePlan = false;
                        setTimeout(() => window.location.reload(), 800);
                    } else {
                        this.showToast('Gagal Aktivasi', resData.message || 'Gagal mengaktifkan paket.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            async deactivateTenantPlan(tenant) {
                if (!confirm(`Nonaktifkan langganan paket untuk Desa "${tenant.name}"? Modul non-core akan dinonaktifkan.`)) return;

                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/tenant-plans/${tenant.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        }
                    });

                    const resData = await res.json();
                    if (res.ok && resData.success) {
                        this.showToast('Dinonaktifkan', `Paket desa ${tenant.name} berhasil dinonaktifkan.`, 'info');
                        if (tenant.current_subscription) {
                            tenant.current_subscription.status = 'cancelled';
                        }
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal membatalkan paket.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            openManageUsersModal(tenant) {
                this.selectedTenantForUsers = tenant;
                this.newUserForm = {
                    name: '',
                    email: '',
                    role: 'village_admin',
                    password: ''
                };
                this.modalManageUsers = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async addTenantUser() {
                if (!this.selectedTenantForUsers) return;

                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/tenant-plans/${this.selectedTenantForUsers.id}/users`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify(this.newUserForm)
                    });

                    const resData = await res.json();
                    if (res.ok && resData.success) {
                        if (!this.selectedTenantForUsers.users) {
                            this.selectedTenantForUsers.users = [];
                        }
                        this.selectedTenantForUsers.users.push(resData.data);
                        this.selectedTenantForUsers.users_count = this.selectedTenantForUsers.users.length;
                        this.showToast('User Ditambahkan', `Pengguna ${resData.data.name} berhasil dihubungkan ke desa.`, 'success');
                        this.newUserForm = { name: '', email: '', role: 'village_admin', password: '' };
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        this.showToast('Gagal Tambah User', resData.message || 'Gagal menambahkan user.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            async removeTenantUser(user) {
                if (!confirm(`Lepaskan akun ${user.name} (${user.email}) dari desa ini?`)) return;

                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch(`/api/v1/admin/tenant-plans/${this.selectedTenantForUsers.id}/users/${user.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        }
                    });

                    const resData = await res.json();
                    if (res.ok && resData.success) {
                        this.selectedTenantForUsers.users = this.selectedTenantForUsers.users.filter(u => u.id !== user.id);
                        this.selectedTenantForUsers.users_count = this.selectedTenantForUsers.users.length;
                        this.showToast('User Dilepaskan', `Pengguna ${user.name} dilepaskan dari desa.`, 'info');
                    } else {
                        this.showToast('Gagal', resData.message || 'Gagal melepaskan user.', 'error');
                    }
                } catch(e) {
                    this.showToast('Error', e.message, 'error');
                }
            },

            openDetailModulesModal(tenant) {
                this.selectedTenantForModules = tenant;
                this.modalDetailModules = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveSettings() {
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch('/api/v1/admin/settings', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ settings: this.settings })
                    });
                    if (res.ok) {
                        this.showToast('Tersimpan', 'Pengaturan platform berhasil diperbarui.', 'success');
                    }
                } catch(e) {
                    this.showToast('Gagal', e.message, 'error');
                }
            },

            async logoutAdmin() {
                const token = localStorage.getItem('sid_admin_token');
                let redirectUrl = '{{ env('FRONTEND_URL', 'https://sistem-surat-desa-digital.vercel.app') }}';
                try {
                    const res = await fetch('/api/v1/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            ...(token ? { 'Authorization': 'Bearer ' + token } : {})
                        }
                    });
                    const resData = await res.json();
                    if (resData?.redirect_url) {
                        redirectUrl = resData.redirect_url;
                    }
                } catch(e) {}
                if (redirectUrl && !/^https?:\/\//i.test(redirectUrl)) {
                    redirectUrl = 'https://' + redirectUrl.replace(/^\/+/, '');
                }
                localStorage.removeItem('sid_admin_token');
                localStorage.removeItem('sid_admin_user');
                window.location.href = redirectUrl;
            }
        }
    }

    // Sisipkan token kredensial dari /api/v1/login pada permintaan API admin
    (() => {
        const originalFetch = window.fetch.bind(window);
        window.fetch = async (resource, init = {}) => {
            const url = typeof resource === 'string' ? resource : (resource?.url || '');
            if (url.includes('/api/v1/admin')) {
                const token = localStorage.getItem('sid_admin_token');
                const headers = new Headers(init.headers || {});
                if (token && !headers.has('Authorization')) {
                    headers.set('Authorization', 'Bearer ' + token);
                }
                init = { ...init, headers };
            }
            const response = await originalFetch(resource, init);
            if (response.status === 401 && url.includes('/api/v1/admin')) {
                localStorage.removeItem('sid_admin_token');
                localStorage.removeItem('sid_admin_user');
                window.location.reload();
            }
            return response;
        };
    })();

    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
@endsection
