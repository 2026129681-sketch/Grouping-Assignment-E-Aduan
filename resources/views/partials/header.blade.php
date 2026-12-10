    <!-- Top Official University Accent Strip -->
    <div class="h-1.5 w-full bg-gradient-to-r from-purple-950 via-purple-700 to-amber-400 no-print"></div>

    <!-- ===================================================================== -->
    <!-- STICKY TOP PORTAL HEADER                                              -->
    <!-- ===================================================================== -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-[#130f26]/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/80 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 group">
                <div class="w-10 h-10 rounded-xl shadow-md shrink-0 overflow-hidden bg-purple-950 flex items-center justify-center border border-amber-400/40">
                    <svg viewBox="0 0 200 200" class="w-full h-full">
                        <rect width="200" height="200" rx="44" fill="#3b0764"/>
                        <path d="M100 26 L160 50 L160 102 C160 142 133 166 100 178 C67 166 40 142 40 102 L40 50 Z" fill="none" stroke="#fbbf24" stroke-width="10" stroke-linejoin="round"/>
                        <path d="M74 96 L94 116 L130 76" fill="none" stroke="#ffffff" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-sm sm:text-base tracking-tight text-purple-950 dark:text-white truncate">e-Aduan UiTM</span>
                    </div>
                    <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 truncate">Sistem Aduan Fasiliti &amp; Kolej Kediaman</p>
                </div>
            </a>

            @if (!auth()->check())
                <!-- Public Landing Anchor Links (Before Login) -->
                <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600 dark:text-slate-300">
                    <a href="#semak-pantas" class="hover:text-purple-700 dark:hover:text-amber-400 transition-colors">Semak Status</a>
                    <a href="#kategori-aduan" class="hover:text-purple-700 dark:hover:text-amber-400 transition-colors">Kategori Fasiliti</a>
                    <a href="#soalan-lazim-ai" class="hover:text-purple-700 dark:hover:text-amber-400 transition-colors flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Soalan Lazim &amp; AI
                    </a>
                </nav>
            @elseif (!auth()->user()->isUnitWorker())
                <!-- Logged-in Workspace Navigation -->
                <nav class="hidden md:flex items-center gap-1 h-full">
                    @php
                    $navItems = auth()->user()->isAdmin()
                        ? [
                            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Semakan Aduan & SLA', 'icon' => 'fa-clipboard-check'],
                            ['route' => 'admin.units', 'match' => 'admin.units', 'label' => 'Aduan Mengikut Unit', 'icon' => 'fa-helmet-safety'],
                            ['route' => 'admin.users', 'match' => 'admin.users', 'label' => 'Pengguna & Juruteknik', 'icon' => 'fa-users-gear'],
                        ]
                        : [
                            ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dashboard Utama', 'icon' => 'fa-house'],
                            ['route' => 'complaints.create', 'match' => 'complaints.create', 'label' => 'Buat Aduan Baharu', 'icon' => 'fa-circle-plus'],
                            ['route' => 'complaints.index', 'match' => 'complaints.index', 'label' => 'Senarai Aduan Saya', 'icon' => 'fa-list-check'],
                            ['route' => 'profile', 'match' => 'profile', 'label' => 'Profil Saya', 'icon' => 'fa-user-gear'],
                        ];
                @endphp
                @foreach ($navItems as $item)
                    @php
                        $cls = request()->routeIs($item['match'])
                            ? 'h-full px-3.5 border-b-2 border-purple-700 dark:border-amber-400 text-xs font-extrabold text-purple-800 dark:text-amber-400 flex items-center gap-2'
                            : 'h-full px-3.5 border-b-2 border-transparent text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-purple-700 dark:hover:text-amber-400 flex items-center gap-2';
                    @endphp
                    <a href="{{ route($item['route']) }}" class="{{ $cls }}">
                        <i class="fa-solid {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                </nav>
            @endif

            <!-- Right Controls -->
            <div class="flex items-center gap-2 shrink-0">
                @if (auth()->check())
                    <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700">
                        <div class="w-7 h-7 rounded-lg bg-purple-800 text-amber-300 font-extrabold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <p class="text-xs font-extrabold truncate max-w-[140px]">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] font-mono text-slate-500 dark:text-slate-400">{{ auth()->user()->matric_no }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-extrabold flex items-center gap-1.5 transition-all">
                            <i class="fa-solid fa-power-off"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                @else
                    <button type="button" onclick="openLoginModal()" class="px-4 py-2 rounded-xl bg-purple-800 hover:bg-purple-700 text-white text-xs font-extrabold shadow-md shadow-purple-900/25 flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-right-to-bracket text-amber-300"></i>
                        <span>Log Masuk</span>
                    </button>
                @endif

                <button type="button" onclick="toggleTheme()" class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-all" aria-label="Tukar Tema">
                    <i id="theme-icon" class="fa-solid fa-moon text-xs"></i>
                </button>
            </div>
        </div>
    </header>
