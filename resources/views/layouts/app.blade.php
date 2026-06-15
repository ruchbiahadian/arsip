<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Arsip') — BPRS HIK Parahyangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            900: '#1A3A5C'
                        },
                        teal: {
                            900: '#0D7A8A',
                            700: '#0a6a7a'
                        },
                    }
                }
            }
        }
    </script>
    {{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}
    @livewireStyles
    <style>
        [x-cloak] {
            display: none !important
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
            overflow: hidden;
            margin-bottom: 1px;
            color: #a8ccd9;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .09);
            color: #fff
        }

        .nav-item.active {
            background: rgba(255, 255, 255, .18);
            color: #fff;
            font-weight: 600
        }

        .nav-item.inactive {
            color: #a8ccd9
        }

        .nav-sub .nav-item {
            font-size: 11.5px;
            padding: 6px 10px
        }

        .nav-sub {
            padding-left: 10px
        }

        .card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #f0f2f5;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05)
        }

        .btn-primary {
            background: #0D7A8A;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: background .15s;
            display: inline-flex;
            align-items: center;
            gap: 6px
        }

        .btn-primary:hover {
            background: #0a6a7a
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: background .15s;
            display: inline-flex;
            align-items: center;
            gap: 6px
        }

        .btn-secondary:hover {
            background: #e5e7eb
        }

        .btn-danger {
            background: #ef4444;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer
        }

        .btn-danger:hover {
            background: #dc2626
        }

        .form-input {
            display: block;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            font-size: 13px;
            transition: border-color .15s, box-shadow .15s
        }

        .form-input:focus {
            outline: none;
            border-color: #0D7A8A;
            box-shadow: 0 0 0 3px rgba(13, 122, 138, .15)
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 4px
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600
        }
    </style>
</head>

<body class="h-full" x-data="{ sidebarOpen: true }">
    <div class="flex h-full">

        {{-- SIDEBAR --}}
        <aside class="hidden lg:flex flex-col shrink-0 transition-all duration-200 overflow-hidden"
            :style="sidebarOpen
                ?
                'width:260px;background:#1A3A5C' :
                'width:56px;background:#1A3A5C'">

            <div class="flex items-center gap-3 px-4 py-4 border-b border-white/10" style="min-height:60px">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 text-white font-bold text-xs"
                    style="background:#0D7A8A">HK</div>
                <div x-show="sidebarOpen" class="overflow-hidden">
                    <p class="font-bold text-sm text-white leading-tight">BPRS HIK</p>
                    <p class="text-xs" style="color:#9ECFDA">Sistem Arsip</p>
                </div>
            </div>

            <nav class="flex-1 px-2 py-3 overflow-y-auto space-y-0.5">

                <a href="{{ route('dashboard') }}"
                    class="nav-item {{ request()->routeIs('dashboard') ? 'active' : 'inactive' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span x-show="sidebarOpen">Dashboard</span>
                </a>

                {{-- Parameter --}}
                <div x-data="{ open: {{ request()->routeIs('parameter.*') ? 'true' : 'false' }} }">
                    <button @click="open=!open" class="nav-item inactive w-full">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span x-show="sidebarOpen" class="flex-1 text-left">Parameter Setup</span>
                        <svg x-show="sidebarOpen" class="w-3 h-3" :class="open ? 'rotate-180' : ''" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                        </svg>
                    </button>
                    <div x-show="open && sidebarOpen" x-cloak class="nav-sub space-y-0.5">
                        @can('parameter.view')
                            <a href="{{ route('parameter.kode-fungsi') }}"
                                class="nav-item {{ request()->routeIs('parameter.kode-fungsi') ? 'active' : 'inactive' }}">Kode
                                Fungsi (DKA)</a>
                            <a href="{{ route('parameter.kode-sub-fungsi') }}"
                                class="nav-item {{ request()->routeIs('parameter.kode-sub-fungsi') ? 'active' : 'inactive' }}">Sub-Fungsi</a>
                            <a href="{{ route('parameter.kode-cabang') }}"
                                class="nav-item {{ request()->routeIs('parameter.kode-cabang') ? 'active' : 'inactive' }}">Kode
                                Cabang</a>
                            <a href="{{ route('parameter.unit-kerja') }}"
                                class="nav-item {{ request()->routeIs('parameter.unit-kerja') ? 'active' : 'inactive' }}">Unit
                                Kerja</a>
                            <a href="{{ route('parameter.jra') }}"
                                class="nav-item {{ request()->routeIs('parameter.jra') ? 'active' : 'inactive' }}">JRA
                                Master</a>
                            <a href="{{ route('parameter.tingkat-kerahasiaan') }}"
                                class="nav-item {{ request()->routeIs('parameter.tingkat-kerahasiaan') ? 'active' : 'inactive' }}">Kerahasiaan</a>
                        @endcan
                    </div>
                </div>

                {{-- User --}}
                @can('user.view')
                    <div x-data="{ open: {{ request()->routeIs('users.*', 'roles.*', 'audit-log') ? 'true' : 'false' }} }">
                        <button @click="open=!open" class="nav-item inactive w-full">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-show="sidebarOpen" class="flex-1 text-left">User Management</span>
                            <svg x-show="sidebarOpen" class="w-3 h-3" :class="open ? 'rotate-180' : ''" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                            </svg>
                        </button>
                        <div x-show="open && sidebarOpen" x-cloak class="nav-sub space-y-0.5">
                            <a href="{{ route('users.index') }}"
                                class="nav-item {{ request()->routeIs('users.*') ? 'active' : 'inactive' }}">Daftar
                                User</a>
                            <a href="{{ route('roles.index') }}"
                                class="nav-item {{ request()->routeIs('roles.*') ? 'active' : 'inactive' }}">Role &
                                Permission</a>
                            <a href="{{ route('audit-log') }}"
                                class="nav-item {{ request()->routeIs('audit-log') ? 'active' : 'inactive' }}">Audit
                                Log</a>
                        </div>
                    </div>
                @endcan

                {{-- Divider --}}
                <div x-show="sidebarOpen" class="my-2 border-t border-white/10 pt-2">
                    <p class="text-xs px-2 pb-1 font-semibold uppercase tracking-wider" style="color:#6ba3bb">Modul
                        Arsip</p>
                </div>

                @can('arsip.view')
                    <a href="{{ route('arsip.index') }}"
                        class="nav-item {{ request()->routeIs('arsip.index', 'arsip.create', 'arsip.show', 'arsip.edit', 'arsip.fuka') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M1</span>
                        <span x-show="sidebarOpen">Klasifikasi & Kode</span>
                    </a>
                @endcan
                @can('penerimaan.view')
                    <a href="{{ route('arsip.penerimaan') }}"
                        class="nav-item {{ request()->routeIs('arsip.penerimaan*') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M2</span>
                        <span x-show="sidebarOpen">Penerimaan & Catat</span>
                    </a>
                @endcan
                @can('penyimpanan.view')
                    <a href="{{ route('arsip.penyimpanan.index') }}"
                        class="nav-item {{ request()->routeIs('arsip.penyimpanan.*') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M3</span>
                        <span x-show="sidebarOpen">Penyimpanan</span>
                    </a>
                @endcan
                @can('retensi.view')
                    <a href="{{ route('arsip.retensi.index') }}"
                        class="nav-item {{ request()->routeIs('arsip.retensi.*') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M4</span>
                        <span x-show="sidebarOpen">Retensi (JRA)</span>
                    </a>
                @endcan
                @can('peminjaman.view')
                    <a href="{{ route('arsip.peminjaman.index') }}"
                        class="nav-item {{ request()->routeIs('arsip.peminjaman.*') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M5</span>
                        <span x-show="sidebarOpen">Peminjaman</span>
                    </a>
                @endcan
                @can('digitalisasi.view')
                    <a href="{{ route('arsip.digitalisasi.index') }}"
                        class="nav-item {{ request()->routeIs('arsip.digitalisasi.*') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M6</span>
                        <span x-show="sidebarOpen">Digitalisasi</span>
                    </a>
                @endcan
                @can('pemusnahan.view')
                    <a href="{{ route('arsip.pemusnahan.index') }}"
                        class="nav-item {{ request()->routeIs('arsip.pemusnahan.*') ? 'active' : 'inactive' }}">
                        <span class="w-5 h-5 shrink-0 rounded text-xs font-bold flex items-center justify-center"
                            style="background:rgba(255,255,255,.15)">M7</span>
                        <span x-show="sidebarOpen">Pemusnahan</span>
                    </a>
                @endcan

                {{-- Laporan --}}
                <div x-show="sidebarOpen" class="my-2 border-t border-white/10 pt-2">
                    <p class="text-xs px-2 pb-1 font-semibold uppercase tracking-wider" style="color:#6ba3bb">Laporan
                    </p>
                </div>
                @can('laporan.view')
                    <a href="{{ route('laporan.index') }}"
                        class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : 'inactive' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span x-show="sidebarOpen">Laporan & Export</span>
                    </a>
                @endcan
            </nav>

            <div class="border-t border-white/10 p-3 flex items-center gap-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-white text-xs font-bold"
                    style="background:#0D7A8A">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div x-show="sidebarOpen" class="overflow-hidden flex-1">
                    <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs truncate" style="color:#9ECFDA">{{ auth()->user()->role_nama }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" x-show="sidebarOpen">@csrf
                    <button type="submit" style="color:#9ECFDA" class="hover:text-white transition-colors"
                        title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <header class="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen=!sidebarOpen"
                        class="hidden lg:block text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-sm font-semibold" style="color:#1A3A5C">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-gray-400">@yield('page-subtitle', '')</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open=!open" class="relative text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if (auth()->user()->notifikasiBelumDibaca()->count() > 0)
                                <span
                                    class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">{{ auth()->user()->notifikasiBelumDibaca()->count() }}</span>
                            @endif
                        </button>
                        <div x-show="open" x-cloak @click.outside="open=false"
                            class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b bg-gray-50"><span
                                    class="font-semibold text-sm text-gray-700">Notifikasi</span></div>
                            <div class="max-h-64 overflow-y-auto divide-y">
                                @forelse(auth()->user()->notifikasi()->latest()->limit(8)->get() as $notif)
                                    <div
                                        class="px-4 py-3 hover:bg-gray-50 {{ $notif->is_dibaca ? 'opacity-60' : '' }}">
                                        <p class="text-xs font-medium text-gray-800">{{ $notif->judul }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $notif->pesan }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-gray-400">Tidak ada notifikasi</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <span
                        class="text-xs text-gray-400 hidden md:block">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </header>

            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                    class="mx-4 mt-3 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mx-4 mt-3 px-4 py-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <main class="flex-1 overflow-y-auto p-4">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>

</html>
