    <!-- LOGIN & REGISTER MODAL -->
    <div id="login-modal" class="{!! $openLogin ? '' : 'hidden' !!} fixed inset-0 z-50 bg-slate-950/75 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#161229] rounded-3xl border border-slate-200 dark:border-slate-800 max-w-md w-full p-6 sm:p-7 shadow-2xl relative max-h-[92vh] overflow-y-auto">
            <button type="button" onclick="closeLoginModal()" class="absolute top-4 right-4 w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-rose-500 flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="text-center space-y-1.5 mb-5">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-purple-900 text-amber-300 flex items-center justify-center text-xl"><i class="fa-solid fa-shield-halved"></i></div>
                <h2 class="text-lg font-extrabold">Log Masuk Portal e-Aduan UiTM</h2>
                <p class="text-xs text-slate-500">Pilih kategori pengguna dan masukkan maklumat akaun anda</p>
            </div>

            <div class="grid grid-cols-2 gap-1.5 p-1 rounded-2xl bg-slate-100 dark:bg-slate-950 mb-4 border border-slate-200 dark:border-slate-800">
                <button id="tab-login-btn" type="button" onclick="switchAuthMode('login')" class="py-2 rounded-xl text-xs font-extrabold bg-white dark:bg-[#1e1938] text-purple-800 dark:text-amber-400">Log Masuk</button>
                <button id="tab-register-btn" type="button" onclick="switchAuthMode('register')" class="py-2 rounded-xl text-xs font-bold text-slate-500">Daftar Baharu</button>
            </div>

            @if ($authError)
                <div class="mb-4 p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-500 text-xs font-bold">{{ $authError }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-2">1. Pilih Kategori Pengguna *</label>
                    <input type="hidden" id="login-role" name="login_role" value="student">
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" id="role-card-student" onclick="selectLoginRole('student')" class="p-3 rounded-2xl border-2 border-purple-700 bg-purple-700/10 text-purple-800 font-extrabold text-xs flex flex-col items-center gap-1">
                            <i class="fa-solid fa-user-graduate text-base"></i><span>Student</span>
                        </button>
                        <button type="button" id="role-card-staff" onclick="selectLoginRole('staff')" class="p-3 rounded-2xl border-2 border-slate-200 dark:border-slate-800 text-slate-500 font-bold text-xs flex flex-col items-center gap-1">
                            <i class="fa-solid fa-chalkboard-user text-base"></i><span>Staff</span>
                        </button>
                        <button type="button" id="role-card-admin" onclick="selectLoginRole('admin')" class="p-3 rounded-2xl border-2 border-slate-200 dark:border-slate-800 text-slate-500 font-bold text-xs flex flex-col items-center gap-1">
                            <i class="fa-solid fa-user-shield text-base"></i><span>Admin</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label id="login-matric-label" class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">2. No. Matrik Pelajar *</label>
                    <input id="login-matric" name="login_matric" type="text" required placeholder="Contoh: 2024881920" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-mono font-bold">
                </div>

                <div id="admin-unit-login-box" class="hidden">
                    <label class="block text-[11px] font-extrabold uppercase text-purple-700 dark:text-amber-400 mb-1">Pilih Unit Pentadbir / Teknikal *</label>
                    <select id="login-admin-unit" name="login_admin_unit" onchange="onAdminUnitSelectChange()" class="w-full px-3.5 py-2.5 rounded-xl bg-purple-50 dark:bg-slate-950 border border-purple-300 dark:border-purple-700 text-xs font-extrabold">
                        <option value="all">Ketua Pentadbir Fasiliti (Semua Unit)</option>
                        <option value="elektrik">Unit Elektrik &amp; Pencahayaan (En. Hafiz)</option>
                        <option value="hvac">Unit HVAC &amp; Penyaman Udara (En. Zulkifli)</option>
                        <option value="ict">Unit ICT, Rangkaian &amp; AV (Pn. Farah)</option>
                        <option value="sivil">Unit Sivil, Paip &amp; Perabot (En. Rosdi)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">3. Kata Laluan *</label>
                    <input id="login-password" name="login_password" type="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                </div>

                <button type="submit" class="w-full py-3 rounded-2xl bg-purple-800 hover:bg-purple-700 text-white font-extrabold text-xs shadow-lg">Log Masuk ke Sistem</button>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 text-center">Isi Pantas Akaun Demo:</p>
                    <div class="grid grid-cols-3 gap-1.5 text-[11px]">
                        <button type="button" onclick="quickFillDemo('student','2024881920','uitm123')" class="py-1.5 px-2 rounded-xl bg-purple-500/10 text-purple-700 font-bold">Student Demo</button>
                        <button type="button" onclick="quickFillDemo('staff','STF90412','uitm123')" class="py-1.5 px-2 rounded-xl bg-amber-500/15 text-amber-700 font-bold">Staff Demo</button>
                        <button type="button" onclick="quickFillDemo('admin','ADM001','admin123','all')" class="py-1.5 px-2 rounded-xl bg-emerald-500/15 text-emerald-700 font-bold">Admin Induk</button>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 text-[10px]">
                        <button type="button" onclick="quickFillDemo('admin','ELK001','admin123','elektrik')" class="py-1.5 px-2 rounded-lg bg-slate-100 dark:bg-slate-800 font-bold">Unit Elektrik</button>
                        <button type="button" onclick="quickFillDemo('admin','HVC001','admin123','hvac')" class="py-1.5 px-2 rounded-lg bg-slate-100 dark:bg-slate-800 font-bold">Unit HVAC</button>
                        <button type="button" onclick="quickFillDemo('admin','ICT001','admin123','ict')" class="py-1.5 px-2 rounded-lg bg-slate-100 dark:bg-slate-800 font-bold">Unit ICT</button>
                        <button type="button" onclick="quickFillDemo('admin','SVL001','admin123','sivil')" class="py-1.5 px-2 rounded-lg bg-slate-100 dark:bg-slate-800 font-bold">Unit Sivil</button>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('register') }}" id="register-form" class="hidden space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Peranan Akaun</label>
                    <select name="reg_role" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold">
                        <option value="student">Student UiTM</option>
                        <option value="staff">Staff UiTM</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">No. Matrik / No. Staf</label>
                    <input name="reg_matric" type="text" required placeholder="Contoh: 2025112233" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-mono font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Nama Penuh</label>
                    <input name="reg_name" type="text" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">No. Telefon</label>
                    <input name="reg_phone" type="tel" required placeholder="012-3456789" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Kata Laluan</label>
                    <input name="reg_password" type="password" required minlength="4" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs">Daftar &amp; Masuk Portal</button>
            </form>
        </div>
    </div>

@if (session('auth_mode') === 'register')
<script>window.addEventListener('DOMContentLoaded', () => switchAuthMode('register'));</script>
@endif
