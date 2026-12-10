<!DOCTYPE html>
<html lang="ms" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>@yield('title', 'e-Aduan UiTM') | e-Aduan UiTM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        .uitm-hero-pattern {
            background-color: #2e1065;
            background-image:
                radial-gradient(circle at 12% 20%, rgba(251, 191, 36, 0.22) 0%, transparent 42%),
                radial-gradient(circle at 88% 78%, rgba(139, 92, 246, 0.35) 0%, transparent 48%),
                linear-gradient(135deg, #2e1065 0%, #4c1d95 55%, #1e1b4b 100%);
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; color: #000 !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-[#0d0a1a] dark:text-slate-100 min-h-screen flex flex-col">

    @include('partials.header')

    @yield('content')

    @if (session('toast'))
        <div id="app-toast" class="fixed bottom-5 right-5 z-50 px-4 py-3 rounded-2xl shadow-2xl text-xs font-extrabold flex items-center gap-2 bg-purple-900 text-white border border-amber-400/30 no-print">
            <i class="fa-solid fa-circle-check text-amber-300"></i>
            <span>{{ session('toast') }}</span>
        </div>
        <script>setTimeout(() => { const t = document.getElementById('app-toast'); if (t) t.remove(); }, 3500);</script>
    @endif

    <script>
        function openLoginModal() {
            const m = document.getElementById('login-modal');
            if (m) m.classList.remove('hidden');
        }
        function closeLoginModal() {
            const m = document.getElementById('login-modal');
            if (m) m.classList.add('hidden');
        }
        function switchAuthMode(mode) {
            const lf = document.getElementById('login-form');
            const rf = document.getElementById('register-form');
            if (!lf || !rf) return;
            lf.classList.toggle('hidden', mode !== 'login');
            rf.classList.toggle('hidden', mode === 'login');
        }
        function selectLoginRole(role) {
            const roleInp = document.getElementById('login-role');
            if (!roleInp) return;
            roleInp.value = role;
            ['student', 'staff', 'admin'].forEach(r => {
                const btn = document.getElementById('role-card-' + r);
                if (!btn) return;
                btn.className = (r === role)
                    ? 'p-3 rounded-2xl border-2 border-purple-700 bg-purple-700/10 text-purple-800 font-extrabold text-xs flex flex-col items-center gap-1'
                    : 'p-3 rounded-2xl border-2 border-slate-200 dark:border-slate-800 text-slate-500 font-bold text-xs flex flex-col items-center gap-1';
            });
            const unitBox = document.getElementById('admin-unit-login-box');
            const lbl = document.getElementById('login-matric-label');
            if (role === 'admin') {
                if (unitBox) unitBox.classList.remove('hidden');
                if (lbl) lbl.textContent = '2. ID Pentadbir / Staf Unit *';
            } else {
                if (unitBox) unitBox.classList.add('hidden');
                if (lbl) lbl.textContent = role === 'staff' ? '2. No. Staf UiTM *' : '2. No. Matrik Pelajar *';
            }
        }
        function onAdminUnitSelectChange() {
            const map = { all: 'ADM001', elektrik: 'ELK001', hvac: 'HVC001', ict: 'ICT001', sivil: 'SVL001' };
            const u = document.getElementById('login-admin-unit').value;
            document.getElementById('login-matric').value = map[u] || 'ADM001';
            document.getElementById('login-password').value = 'admin123';
        }
        function quickFillDemo(role, matric, pass, unit) {
            switchAuthMode('login');
            selectLoginRole(role);
            if (role === 'admin' && unit) {
                document.getElementById('login-admin-unit').value = unit;
            }
            document.getElementById('login-matric').value = matric;
            document.getElementById('login-password').value = pass;
        }
        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
    @stack('scripts')
</body>
</html>
