<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Perkembangan User - Portal Admin OPAC USU</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons (defer agar tidak menghambat render awal halaman) -->
    <script src="https://unpkg.com/@phosphor-icons/web" defer></script>

    <!-- Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .bg-usu-green { background-color: #006b3f; }
        .text-usu-green { color: #006b3f; }

        .mode-tab-btn {
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }
        .mode-tab-btn.is-active {
            background-color: #ffffff;
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
        }
        .mode-tab-btn:not(.is-active) {
            color: #64748b;
            font-weight: 500;
        }
        .mode-tab-btn:not(.is-active):hover {
            color: #0f172a;
        }

        .custom-dd-panel {
            animation: ddPopIn 0.16s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transform-origin: top right;
        }
        @keyframes ddPopIn {
            from { opacity: 0; transform: translateY(-5px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .custom-dd-trigger.is-open {
            border-color: #006b3f;
            box-shadow: 0 0 0 3px rgba(0, 107, 63, 0.12);
        }
        .custom-dd-trigger.is-open .dd-caret {
            transform: rotate(180deg);
            color: #006b3f;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen bg-slate-50 flex flex-col">

    @include('partials.admin_sidebar')

    <div class="w-full flex-grow flex flex-col min-w-0">
        <main class="flex-grow p-3 sm:p-6 lg:p-8 pb-10 sm:pb-14 flex flex-col gap-4 sm:gap-6">

            {{-- Header --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 sm:gap-4 bg-white border border-slate-200/80 p-4 sm:p-6 rounded-2xl sm:rounded-3xl shadow-sm">
                <div>
                    <h1 class="text-lg sm:text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2.5">
                        <i class="ph ph-chart-bar text-[#006b3f] text-2xl sm:text-3xl"></i>
                        <span>Perkembangan Per Akun</span>
                    </h1>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">Statistik kontribusi pustakawan dalam menambahkan cover dan ringkasan buku.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 flex items-center gap-2 text-amber-700 text-xs font-semibold flex-shrink-0">
                        <i class="ph ph-shield-check text-base"></i>
                        <span>Akses: idgroup 3</span>
                    </div>
                </div>
            </div>

            {{-- Summary Cards (tersinkronisasi otomatis dengan filter periode aktif) --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5">
                <div class="bg-white border border-slate-200/80 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex flex-col sm:flex-row items-center text-center sm:text-left gap-2 sm:gap-3 shadow-sm hover:border-[#006b3f]/30 transition">
                    <div class="w-11 h-11 rounded-xl bg-[#eaf6ef] text-[#006b3f] flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="ph ph-users-three"></i>
                    </div>
                    <div>
                        <span class="block text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider leading-tight">Total Pustakawan</span>
                        <h3 id="cardTotalUser" class="text-xl sm:text-2xl font-black text-[#006b3f] mt-0.5">{{ $totalUserTerdaftar }}</h3>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex flex-col sm:flex-row items-center text-center sm:text-left gap-2 sm:gap-3 shadow-sm hover:border-[#006b3f]/30 transition">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#006b3f] flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="ph ph-image"></i>
                    </div>
                    <div>
                        <span class="block text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider leading-tight">Total Cover Ditambah</span>
                        <h3 id="cardTotalCover" class="text-xl sm:text-2xl font-black text-[#006b3f] mt-0.5">0</h3>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex flex-col sm:flex-row items-center text-center sm:text-left gap-2 sm:gap-3 shadow-sm hover:border-[#006b3f]/30 transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="ph ph-file-text"></i>
                    </div>
                    <div>
                        <span class="block text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider leading-tight">Total Ringkasan Ditambah</span>
                        <h3 id="cardTotalRingkasan" class="text-xl sm:text-2xl font-black text-[#006b3f] mt-0.5">0</h3>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex flex-col sm:flex-row items-center text-center sm:text-left gap-2 sm:gap-3 shadow-sm hover:border-[#006b3f]/30 transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="ph ph-trophy"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[9px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider leading-tight">Top Kontributor</span>
                        <h3 id="cardTopUser" class="text-sm sm:text-base font-black text-[#006b3f] mt-0.5 truncate">-</h3>
                        <p id="cardTopSub" class="text-[10px] text-slate-400 font-medium truncate">Belum ada data</p>
                    </div>
                </div>
            </div>

            {{-- ================================================================ --}}
            {{-- PERINGKAT KONTRIBUSI PUSTAKAWAN                                  --}}
            {{-- ================================================================ --}}
            <section id="leaderboardCard" class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl shadow-sm p-5 sm:p-6">
                {{-- Header Row --}}
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-[#eaf6ef] text-[#006b3f] flex items-center justify-center text-xl flex-shrink-0">
                            <i class="ph ph-flag"></i>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">Peringkat Kontribusi Pustakawan</h2>
                            <p class="text-xs sm:text-[13px] text-slate-500 mt-0.5">Perbandingan jumlah cover dan ringkasan yang ditambahkan per akun.</p>
                        </div>
                    </div>

                    {{-- Summary Pills Top-Right --}}
                    <div class="flex flex-wrap items-center gap-2 self-start">
                        <span class="inline-flex items-center gap-1 bg-[#e9f7ef] border border-[#b7e4ca] text-[#006b3f] rounded-xl px-3.5 py-1.5 text-xs font-medium tabular-nums">
                            <span>Total Cover:</span>
                            <strong id="pillTotalCover" class="font-bold">0</strong>
                        </span>
                        <span class="inline-flex items-center gap-1 bg-[#fff8e1] border border-[#fde18a] text-[#b45309] rounded-xl px-3.5 py-1.5 text-xs font-medium tabular-nums">
                            <span>Ringkasan:</span>
                            <strong id="pillTotalRingkasan" class="font-bold">0</strong>
                        </span>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-b border-slate-100 my-4"></div>

                {{-- Toolbar Row: Legend + Mode Switcher + Period Dropdown + Sort Dropdown --}}
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3">
                    {{-- Legend --}}
                    <div class="flex items-center gap-4 text-xs font-medium text-slate-600">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full inline-block flex-shrink-0" style="background-color: #006b3f;"></span>
                            <span>Cover Buku</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full inline-block flex-shrink-0" style="background-color: #f5b700;"></span>
                            <span>Ringkasan Buku</span>
                        </div>
                    </div>

                    {{-- Controls --}}
                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Segmented Control: Hari | Bulan | Tahun --}}
                        <div class="inline-flex items-center bg-slate-100/90 p-1 rounded-xl border border-slate-200/70" role="tablist" aria-label="Filter rentang waktu">
                            <button type="button" data-mode="day" onclick="setPeriodMode('day')"
                                class="mode-tab-btn px-3 py-1 rounded-lg text-xs cursor-pointer border-none">
                                Hari
                            </button>
                            <button type="button" data-mode="month" onclick="setPeriodMode('month')"
                                class="mode-tab-btn px-3 py-1 rounded-lg text-xs cursor-pointer border-none">
                                Bulan
                            </button>
                            <button type="button" data-mode="year" onclick="setPeriodMode('year')"
                                class="mode-tab-btn is-active px-3 py-1 rounded-lg text-xs cursor-pointer border-none">
                                Tahun
                            </button>
                        </div>

                        {{-- Custom Period Value Dropdown --}}
                        <div class="relative" id="periodDropdownWrapper">
                            <button type="button" id="periodDropdownTrigger" onclick="toggleCustomMenu('period')"
                                aria-haspopup="listbox" aria-expanded="false"
                                class="custom-dd-trigger inline-flex items-center justify-between gap-2.5 bg-white border border-slate-200 hover:border-slate-300 rounded-xl px-3.5 py-1.5 text-xs font-semibold text-slate-700 cursor-pointer transition min-w-[104px]">
                                <span id="periodDropdownLabel" class="truncate">{{ date('Y') }}</span>
                                <i class="ph-bold ph-caret-down dd-caret text-slate-400 text-[11px] transition-transform duration-200 flex-shrink-0"></i>
                            </button>

                            <div id="periodDropdownMenu"
                                class="custom-dd-panel hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200/90 rounded-2xl shadow-xl shadow-slate-900/10 overflow-hidden z-40">
                                <div id="periodDropdownSearchWrap" class="hidden p-2 border-b border-slate-100">
                                    <div class="flex items-center gap-2 bg-slate-50 border border-slate-200/60 rounded-xl px-2.5 py-1.5">
                                        <i class="ph ph-magnifying-glass text-slate-400 text-xs"></i>
                                        <input type="text" id="periodDropdownSearch" placeholder="Cari periode..."
                                            oninput="filterPeriodMenu(this.value)"
                                            class="bg-transparent text-xs text-slate-700 placeholder-slate-400 outline-none w-full">
                                    </div>
                                </div>
                                <div id="periodDropdownOptions" class="py-1.5 max-h-60 overflow-y-auto custom-scrollbar" role="listbox"></div>
                            </div>
                        </div>

                        {{-- Custom Sort Dropdown --}}
                        <div class="relative" id="sortDropdownWrapper">
                            <button type="button" id="sortDropdownTrigger" onclick="toggleCustomMenu('sort')"
                                aria-haspopup="listbox" aria-expanded="false"
                                class="custom-dd-trigger inline-flex items-center justify-between gap-2.5 bg-white border border-slate-200 hover:border-slate-300 rounded-xl px-3.5 py-1.5 text-xs font-semibold text-slate-700 cursor-pointer transition min-w-[128px]">
                                <span id="sortDropdownLabel" class="truncate">Urut: Total</span>
                                <i class="ph-bold ph-caret-down dd-caret text-slate-400 text-[11px] transition-transform duration-200 flex-shrink-0"></i>
                            </button>

                            <div id="sortDropdownMenu"
                                class="custom-dd-panel hidden absolute right-0 mt-2 w-48 bg-white border border-slate-200/90 rounded-2xl shadow-xl shadow-slate-900/10 py-1.5 z-40"
                                role="listbox">
                                <div id="sortDropdownOptions"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Empty State --}}
                <div id="leaderboardEmpty" class="hidden flex-col items-center justify-center py-12 text-slate-400">
                    <i class="ph ph-users text-4xl mb-2 text-slate-300"></i>
                    <p class="text-sm font-medium">Belum ada akun pustakawan terdaftar.</p>
                </div>

                {{-- Ranking List (10 per page) --}}
                <div id="leaderboardList" class="divide-y divide-slate-100"></div>

                {{-- Pagination Row --}}
                <div id="leaderboardPagination" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 mt-2 border-t border-slate-100">
                    <p id="leaderboardPaginationInfo" class="text-xs text-slate-500 font-medium">Menampilkan 0 pustakawan</p>
                    <div id="leaderboardPaginationControls" class="flex items-center gap-1.5 flex-wrap"></div>
                </div>

                {{-- Footer Helper Strip --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-3.5 mt-3.5 border-t border-slate-100 text-xs">
                    <span class="text-slate-400">Klik nama atau baris pustakawan untuk melihat daftar buku yang ditambahkan.</span>
                    <span id="leaderboardPeriodFooter" class="text-slate-500 font-medium">Periode: Tahun {{ date('Y') }}</span>
                </div>
            </section>

            {{-- Catatan Metodologi --}}
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex gap-3 text-sm">
                <i class="ph ph-info text-blue-500 text-xl flex-shrink-0 mt-0.5"></i>
                <div class="text-blue-700 text-xs font-medium leading-relaxed">
                    <p class="font-bold mb-1">Catatan Metodologi</p>
                    <ul class="list-disc pl-4 space-y-1">
                        <li><strong>Filter Periode:</strong> Gunakan tab <strong>Hari</strong>, <strong>Bulan</strong>, atau <strong>Tahun</strong> beserta dropdown periode untuk memantau kinerja kontribusi secara spesifik.</li>
                        <li><strong>Cover:</strong> Dihitung berdasarkan buku unik yang memiliki foto cover di galeri buku.</li>
                        <li><strong>Ringkasan:</strong> Dihitung berdasarkan buku unik yang memiliki isi ringkasan buku.</li>
                    </ul>
                </div>
            </div>

        </main>

        @include('partials.admin_footer')
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL DETAIL DAFTAR BUKU PUSTAKAWAN                              --}}
    {{-- ================================================================ --}}
    <div id="userBooksModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/50 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="modalUserTitle">
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200 w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">
            {{-- Modal Header --}}
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
                <div class="flex items-center gap-3 min-w-0">
                    <div id="modalUserAvatar" class="w-10 h-10 rounded-xl bg-[#eaf6ef] text-[#006b3f] font-bold text-sm flex items-center justify-center flex-shrink-0">U</div>
                    <div class="min-w-0">
                        <h3 id="modalUserTitle" class="text-sm sm:text-base font-bold text-slate-900 truncate">-</h3>
                        <p id="modalUserSubtitle" class="text-xs text-slate-500 truncate">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeUserBooksModal()"
                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition cursor-pointer border-none flex-shrink-0"
                    aria-label="Tutup modal">
                    <i class="ph ph-x text-base"></i>
                </button>
            </div>

            {{-- Modal Meta Strip --}}
            <div class="px-5 py-2.5 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between gap-2 text-xs">
                <span id="modalPeriodBadge" class="font-semibold text-[#006b3f]">Periode: -</span>
                <span id="modalBooksCount" class="text-slate-500 font-medium">Memuat...</span>
            </div>

            {{-- Modal Body --}}
            <div id="modalBooksBody" class="p-4 sm:p-5 overflow-y-auto custom-scrollbar flex-grow space-y-2.5"></div>

            {{-- Modal Footer --}}
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50 flex justify-end">
                <button type="button" onclick="closeUserBooksModal()"
                    class="px-4 py-2 rounded-xl bg-slate-200/80 hover:bg-slate-300/80 text-slate-700 text-xs font-bold transition cursor-pointer border-none">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // =====================================================================
        // Data Ringkas dari Controller (Payload JSON Super Ringan)
        // =====================================================================
        const usersList       = @json($usersList);
        const allTimeCounts   = @json($allTimeCounts);
        const yearlyData      = @json($yearlyData);
        const monthlyData     = @json($monthlyData);
        const dailyData       = @json($dailyData);
        const userBooksApiUrl = @json(route('admin.perkembangan.user-books'));

        // Cache lokal di browser untuk modal daftar buku agar klik ulang instan
        const userBooksCache = new Map();

        let activeMode   = 'year';
        let activePeriod = '';
        let activeSort   = 'total';

        const LEADERBOARD_PER_PAGE = 10;
        let currentLeaderboardPage = 1;
        let currentSortedList = [];
        let currentPeriodText = '';

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function getDatasetForMode(mode) {
            if (mode === 'day') return dailyData;
            if (mode === 'month') return monthlyData;
            return yearlyData;
        }

        const SORT_OPTIONS = [
            { value: 'total',     label: 'Urut: Total',     shortLabel: 'Total',     icon: 'ph-stack' },
            { value: 'cover',     label: 'Urut: Cover',     shortLabel: 'Cover',     icon: 'ph-image' },
            { value: 'ringkasan', label: 'Urut: Ringkasan', shortLabel: 'Ringkasan', icon: 'ph-file-text' },
            { value: 'name',      label: 'Urut: Nama',      shortLabel: 'Nama (A–Z)', icon: 'ph-sort-ascending' },
        ];

        let periodMenuItems = [];
        let openMenuName = null; // 'period' | 'sort' | null

        function closeAllCustomMenus() {
            ['period', 'sort'].forEach(name => {
                const menu = document.getElementById(name + 'DropdownMenu');
                const trigger = document.getElementById(name + 'DropdownTrigger');
                if (menu) menu.classList.add('hidden');
                if (trigger) {
                    trigger.classList.remove('is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
            openMenuName = null;
        }

        function toggleCustomMenu(name) {
            if (openMenuName === name) {
                closeAllCustomMenus();
                return;
            }
            closeAllCustomMenus();
            const menu = document.getElementById(name + 'DropdownMenu');
            const trigger = document.getElementById(name + 'DropdownTrigger');
            if (!menu || !trigger) return;

            menu.classList.remove('hidden');
            trigger.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            openMenuName = name;

            if (name === 'period') {
                const searchInput = document.getElementById('periodDropdownSearch');
                const searchWrap = document.getElementById('periodDropdownSearchWrap');
                if (searchInput && searchWrap && !searchWrap.classList.contains('hidden')) {
                    searchInput.value = '';
                    filterPeriodMenu('');
                    setTimeout(() => searchInput.focus(), 40);
                }
            }
        }

        function renderPeriodOptions() {
            const container = document.getElementById('periodDropdownOptions');
            const searchWrap = document.getElementById('periodDropdownSearchWrap');
            const labelEl = document.getElementById('periodDropdownLabel');
            if (!container) return;

            if (searchWrap) {
                searchWrap.classList.toggle('hidden', periodMenuItems.length <= 6);
            }

            const activeItem = periodMenuItems.find(it => it.value === activePeriod);
            if (labelEl && activeItem) {
                labelEl.textContent = activeItem.label;
            }

            container.innerHTML = periodMenuItems.map(it => {
                const isSelected = it.value === activePeriod;
                return `
                    <button type="button" role="option" aria-selected="${isSelected ? 'true' : 'false'}"
                        data-search="${escapeHtml(it.label.toLowerCase())}"
                        onclick="selectPeriodOption('${escapeHtml(it.value).replace(/'/g, "\\'")}')"
                        class="period-dd-item w-[calc(100%-0.75rem)] mx-1.5 px-3 py-2 rounded-xl flex items-center justify-between gap-2 text-left text-xs transition cursor-pointer border-none ${isSelected ? 'bg-[#eaf6ef] text-[#006b3f] font-bold' : 'bg-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'}">
                        <span class="truncate">${escapeHtml(it.label)}</span>
                        ${isSelected ? '<i class="ph-bold ph-check text-[#006b3f] text-xs flex-shrink-0"></i>' : ''}
                    </button>
                `;
            }).join('');
        }

        function filterPeriodMenu(query) {
            const q = String(query || '').toLowerCase().trim();
            document.querySelectorAll('#periodDropdownOptions .period-dd-item').forEach(btn => {
                const hay = btn.dataset.search || '';
                btn.style.display = hay.includes(q) ? '' : 'none';
            });
        }

        function renderSortOptions() {
            const container = document.getElementById('sortDropdownOptions');
            const labelEl = document.getElementById('sortDropdownLabel');
            if (!container) return;

            const activeOpt = SORT_OPTIONS.find(o => o.value === activeSort) || SORT_OPTIONS[0];
            if (labelEl) labelEl.textContent = activeOpt.label;

            container.innerHTML = SORT_OPTIONS.map(opt => {
                const isSelected = opt.value === activeSort;
                return `
                    <button type="button" role="option" aria-selected="${isSelected ? 'true' : 'false'}"
                        onclick="selectSortOption('${opt.value}')"
                        class="w-[calc(100%-0.75rem)] mx-1.5 px-3 py-2 rounded-xl flex items-center justify-between gap-2 text-left text-xs transition cursor-pointer border-none ${isSelected ? 'bg-[#eaf6ef] text-[#006b3f] font-bold' : 'bg-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'}">
                        <span class="flex items-center gap-2 truncate">
                            <i class="ph ${opt.icon} text-sm ${isSelected ? 'text-[#006b3f]' : 'text-slate-400'}"></i>
                            <span>${escapeHtml(opt.shortLabel)}</span>
                        </span>
                        ${isSelected ? '<i class="ph-bold ph-check text-[#006b3f] text-xs flex-shrink-0"></i>' : ''}
                    </button>
                `;
            }).join('');
        }

        function populatePeriodSelect(mode) {
            const dataset = getDatasetForMode(mode);
            const keys = Object.keys(dataset);

            periodMenuItems = keys.map(k => ({
                value: k,
                label: dataset[k].label,
            }));

            if (mode === 'year') {
                periodMenuItems.push({ value: 'all', label: 'Semua Tahun' });
            }

            activePeriod = keys.length > 0 ? keys[0] : 'all';
            renderPeriodOptions();
        }

        function selectPeriodOption(val) {
            activePeriod = val;
            currentLeaderboardPage = 1;
            renderPeriodOptions();
            closeAllCustomMenus();
            refreshView();
        }

        function selectSortOption(val) {
            activeSort = val;
            currentLeaderboardPage = 1;
            renderSortOptions();
            closeAllCustomMenus();
            refreshView();
        }

        function setPeriodMode(mode) {
            activeMode = mode;
            closeAllCustomMenus();
            document.querySelectorAll('.mode-tab-btn').forEach(btn => {
                btn.classList.toggle('is-active', btn.dataset.mode === mode);
            });
            populatePeriodSelect(mode);
            currentLeaderboardPage = 1;
            refreshView();
        }

        // Gabungkan usersList + counts ringkas [cover, ringkasan] untuk periode aktif
        function getActiveUsersAndLabel() {
            let countsMap = {};
            let periodText = activePeriod || '-';

            if (activeMode === 'year' && activePeriod === 'all') {
                countsMap = allTimeCounts || {};
                periodText = 'Semua Waktu';
            } else {
                const bucket = getDatasetForMode(activeMode)[activePeriod];
                if (bucket) {
                    countsMap = bucket.counts || {};
                    periodText = bucket.period_text || bucket.label || activePeriod;
                }
            }

            const users = (Array.isArray(usersList) ? usersList : []).map(u => {
                const pair = countsMap[u.iduser] || countsMap[String(u.iduser)] || [0, 0];
                return {
                    iduser: u.iduser,
                    username: u.username,
                    nama_lengkap: u.nama_lengkap,
                    keterangan: u.keterangan,
                    jumlah_cover: parseInt(pair[0]) || 0,
                    jumlah_ringkasan: parseInt(pair[1]) || 0,
                };
            });

            return { users, periodText };
        }

        function sortUsers(list, sortKey) {
            const arr = [...list];
            arr.sort((a, b) => {
                const aTot = a.jumlah_cover + a.jumlah_ringkasan;
                const bTot = b.jumlah_cover + b.jumlah_ringkasan;

                if (sortKey === 'cover') {
                    if (b.jumlah_cover !== a.jumlah_cover) return b.jumlah_cover - a.jumlah_cover;
                    if (bTot !== aTot) return bTot - aTot;
                } else if (sortKey === 'ringkasan') {
                    if (b.jumlah_ringkasan !== a.jumlah_ringkasan) return b.jumlah_ringkasan - a.jumlah_ringkasan;
                    if (bTot !== aTot) return bTot - aTot;
                } else if (sortKey === 'name') {
                    return String(a.username || '').localeCompare(String(b.username || ''), 'id', { sensitivity: 'base' });
                } else {
                    if (bTot !== aTot) return bTot - aTot;
                    if (b.jumlah_cover !== a.jumlah_cover) return b.jumlah_cover - a.jumlah_cover;
                }
                return String(a.username || '').localeCompare(String(b.username || ''), 'id', { sensitivity: 'base' });
            });
            return arr;
        }

        function refreshView() {
            const { users, periodText } = getActiveUsersAndLabel();
            currentPeriodText = periodText;
            currentSortedList = sortUsers(users, activeSort);

            const totalUsers     = currentSortedList.length;
            let totalCover       = 0;
            let totalRingkasan   = 0;
            let topContributor   = null;
            let topTotal         = 0;

            for (const u of users) {
                totalCover += u.jumlah_cover;
                totalRingkasan += u.jumlah_ringkasan;
                const tot = u.jumlah_cover + u.jumlah_ringkasan;
                if (tot > topTotal) {
                    topTotal = tot;
                    topContributor = u;
                }
            }

            document.getElementById('pillTotalCover').textContent = totalCover.toLocaleString('id-ID');
            document.getElementById('pillTotalRingkasan').textContent = totalRingkasan.toLocaleString('id-ID');
            document.getElementById('leaderboardPeriodFooter').textContent = 'Periode: ' + periodText;

            document.getElementById('cardTotalUser').textContent = totalUsers.toLocaleString('id-ID');
            document.getElementById('cardTotalCover').textContent = totalCover.toLocaleString('id-ID');
            document.getElementById('cardTotalRingkasan').textContent = totalRingkasan.toLocaleString('id-ID');

            if (topContributor) {
                document.getElementById('cardTopUser').textContent = topContributor.username || '-';
                document.getElementById('cardTopSub').textContent = `${topContributor.jumlah_cover} cover · ${topContributor.jumlah_ringkasan} ringkasan`;
            } else {
                document.getElementById('cardTopUser').textContent = '-';
                document.getElementById('cardTopSub').textContent = 'Belum ada kontribusi';
            }

            renderLeaderboardPage(currentLeaderboardPage);
        }

        function goToLeaderboardPage(page) {
            const totalPages = Math.max(1, Math.ceil(currentSortedList.length / LEADERBOARD_PER_PAGE));
            currentLeaderboardPage = Math.min(Math.max(1, page), totalPages);
            renderLeaderboardPage(currentLeaderboardPage);
        }

        function renderLeaderboardPage(page = 1) {
            const listEl  = document.getElementById('leaderboardList');
            const emptyEl = document.getElementById('leaderboardEmpty');
            const pagWrap = document.getElementById('leaderboardPagination');
            const pagInfo = document.getElementById('leaderboardPaginationInfo');
            const pagCtrl = document.getElementById('leaderboardPaginationControls');

            const totalItems = currentSortedList.length;
            if (totalItems === 0) {
                listEl.innerHTML = '';
                emptyEl.classList.remove('hidden');
                emptyEl.classList.add('flex');
                pagWrap.classList.add('hidden');
                return;
            }

            emptyEl.classList.add('hidden');
            emptyEl.classList.remove('flex');
            pagWrap.classList.remove('hidden');

            const totalPages = Math.max(1, Math.ceil(totalItems / LEADERBOARD_PER_PAGE));
            currentLeaderboardPage = Math.min(Math.max(1, page), totalPages);

            const startIdx  = (currentLeaderboardPage - 1) * LEADERBOARD_PER_PAGE;
            const endIdx    = Math.min(startIdx + LEADERBOARD_PER_PAGE, totalItems);
            const pageItems = currentSortedList.slice(startIdx, endIdx);

            let maxVal = 0;
            for (const u of currentSortedList) {
                const t = u.jumlah_cover + u.jumlah_ringkasan;
                if (t > maxVal) maxVal = t;
            }

            let html = '';
            pageItems.forEach((u, idx) => {
                const rank      = startIdx + idx + 1;
                const cover     = u.jumlah_cover;
                const ringkasan = u.jumlah_ringkasan;
                const total     = cover + ringkasan;

                const isTopRank = (rank === 1 && total > 0 && activeSort !== 'name');
                const rankStyle = isTopRank
                    ? 'background-color: #fef3c7; color: #92400e;'
                    : 'background-color: #f1f5f9; color: #64748b;';

                let barInnerHtml = '';
                if (maxVal > 0 && total > 0) {
                    const displayTotalPct = Math.max((total / maxVal) * 100, 2.2);
                    const coverShare      = (cover / total) * 100;
                    const ringkasanShare  = (ringkasan / total) * 100;

                    barInnerHtml = `
                        <div class="h-full rounded-full overflow-hidden flex" style="width: ${displayTotalPct.toFixed(2)}%;">
                            ${cover > 0 ? `<div style="width: ${coverShare.toFixed(2)}%; background-color: #006b3f;" class="h-full"></div>` : ''}
                            ${ringkasan > 0 ? `<div style="width: ${ringkasanShare.toFixed(2)}%; background-color: #f5b700;" class="h-full"></div>` : ''}
                        </div>
                    `;
                }

                const coverCountClass     = cover > 0 ? 'font-bold text-[#007a47]' : 'font-semibold text-slate-400';
                const ringkasanCountClass = ringkasan > 0 ? 'font-bold text-[#d97706]' : 'font-semibold text-slate-400';

                html += `
                    <div
                        role="button"
                        tabindex="0"
                        onclick="openUserBooksModal(${Number(u.iduser) || 0}, '${escapeHtml(u.username || '').replace(/'/g, "\\'")}', '${escapeHtml(u.nama_lengkap || '').replace(/'/g, "\\'")}')"
                        onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}"
                        title="Klik untuk melihat daftar buku dari ${escapeHtml(u.username || '-')}"
                        class="group flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-4 py-3.5 px-2 -mx-2 rounded-xl hover:bg-slate-50/90 transition cursor-pointer"
                    >
                        <div class="flex items-center justify-between sm:justify-start gap-3 sm:w-44 flex-shrink-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0" style="${rankStyle}">
                                    ${rank}
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-slate-800 group-hover:text-[#006b3f] transition truncate">
                                        ${escapeHtml(u.username || '-')}
                                    </div>
                                    ${isTopRank ? `<div class="text-[11px] font-semibold text-[#007a47] leading-tight mt-0.5">Kontributor Utama</div>` : ''}
                                </div>
                            </div>

                            <div class="flex sm:hidden items-center gap-1.5 tabular-nums flex-shrink-0">
                                <span class="text-sm font-bold text-slate-900">${total.toLocaleString('id-ID')}</span>
                                <i class="ph ph-caret-right text-slate-400 text-sm"></i>
                            </div>
                        </div>

                        <div class="flex-1 min-w-0 sm:px-2">
                            <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden">
                                ${barInnerHtml}
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4 flex-shrink-0">
                            <div class="flex items-center gap-2 text-xs whitespace-nowrap tabular-nums">
                                <span><span class="${coverCountClass}">${cover.toLocaleString('id-ID')}</span> <span class="text-slate-400">cover</span></span>
                                <span class="text-slate-200">|</span>
                                <span><span class="${ringkasanCountClass}">${ringkasan.toLocaleString('id-ID')}</span> <span class="text-slate-400">ringkasan</span></span>
                            </div>

                            <div class="hidden sm:flex items-center justify-end gap-2.5 w-16 tabular-nums">
                                <span class="text-sm font-bold text-slate-900">${total.toLocaleString('id-ID')}</span>
                                <i class="ph ph-caret-right text-slate-300 group-hover:text-[#006b3f] group-hover:translate-x-0.5 transition text-sm"></i>
                            </div>
                        </div>
                    </div>
                `;
            });

            listEl.innerHTML = html;
            pagInfo.textContent = `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalItems} pustakawan`;

            const pages = [];
            for (let p = 1; p <= totalPages; p++) {
                if (p === 1 || p === totalPages || Math.abs(p - currentLeaderboardPage) <= 1) {
                    pages.push(p);
                } else if (pages[pages.length - 1] !== '...') {
                    pages.push('...');
                }
            }

            const prevDisabled = currentLeaderboardPage <= 1;
            const nextDisabled = currentLeaderboardPage >= totalPages;

            let ctrlHtml = `
                <button type="button" onclick="goToLeaderboardPage(${currentLeaderboardPage - 1})" ${prevDisabled ? 'disabled' : ''}
                    class="px-3 py-1.5 rounded-lg border text-xs font-medium transition ${prevDisabled ? 'border-slate-200/70 bg-slate-50 text-slate-300 cursor-not-allowed' : 'border-slate-200 bg-white text-slate-700 hover:border-[#006b3f] hover:text-[#006b3f] cursor-pointer'}">
                    Sebelumnya
                </button>
            `;

            pages.forEach(p => {
                if (p === '...') {
                    ctrlHtml += `<span class="px-1.5 text-xs text-slate-400 font-semibold">…</span>`;
                } else if (p === currentLeaderboardPage) {
                    ctrlHtml += `
                        <button type="button" aria-current="page"
                            class="min-w-[2rem] h-8 px-2.5 rounded-lg text-xs font-bold text-white cursor-default border-none shadow-xs" style="background-color: #006b3f;">
                            ${p}
                        </button>
                    `;
                } else {
                    ctrlHtml += `
                        <button type="button" onclick="goToLeaderboardPage(${p})"
                            class="min-w-[2rem] h-8 px-2.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:border-[#006b3f] hover:text-[#006b3f] transition cursor-pointer">
                            ${p}
                        </button>
                    `;
                }
            });

            ctrlHtml += `
                <button type="button" onclick="goToLeaderboardPage(${currentLeaderboardPage + 1})" ${nextDisabled ? 'disabled' : ''}
                    class="px-3 py-1.5 rounded-lg border text-xs font-medium transition ${nextDisabled ? 'border-slate-200/70 bg-slate-50 text-slate-300 cursor-not-allowed' : 'border-slate-200 bg-white text-slate-700 hover:border-[#006b3f] hover:text-[#006b3f] cursor-pointer'}">
                    Berikutnya
                </button>
            `;

            pagCtrl.innerHTML = ctrlHtml;
        }

        // =====================================================================
        // Modal Drill-Down Daftar Buku Pustakawan (dengan Cache Lokal Instan)
        // =====================================================================
        function renderModalBooks(books) {
            const bCount = document.getElementById('modalBooksCount');
            const body   = document.getElementById('modalBooksBody');

            bCount.textContent = `${books.length} buku ditemukan`;

            if (books.length === 0) {
                body.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-10 text-slate-400 text-center">
                        <i class="ph ph-books text-4xl text-slate-300 mb-2"></i>
                        <p class="text-sm font-semibold text-slate-600">Belum ada buku ditambahkan</p>
                        <p class="text-xs text-slate-400 mt-1">Tidak ada kontribusi cover atau ringkasan untuk akun ini pada periode ${escapeHtml(currentPeriodText)}.</p>
                    </div>
                `;
                return;
            }

            body.innerHTML = books.map(b => `
                <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-slate-200 hover:bg-slate-50/70 transition">
                    <div class="w-11 h-14 rounded-lg bg-slate-100 border border-slate-200/70 overflow-hidden flex items-center justify-center flex-shrink-0">
                        ${b.cover_url
                            ? `<img src="${escapeHtml(b.cover_url)}" alt="Cover" class="w-full h-full object-cover" loading="lazy">`
                            : `<i class="ph ph-book-open text-slate-400 text-lg"></i>`
                        }
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs sm:text-sm font-bold text-slate-800 line-clamp-1">${escapeHtml(b.judul_buku)}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 truncate">ID: ${escapeHtml(b.idmaster)} · No. Panggil: ${escapeHtml(b.nopanggil)} · ${escapeHtml(b.tgl_aktivitas)}</p>
                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                            ${b.has_cover
                                ? `<span class="inline-flex items-center gap-1 text-[10px] font-bold bg-[#eaf6ef] text-[#006b3f] px-2 py-0.5 rounded-md"><i class="ph ph-check"></i> Cover</span>`
                                : `<span class="inline-flex items-center text-[10px] font-medium bg-slate-100 text-slate-400 px-2 py-0.5 rounded-md">Tanpa Cover</span>`
                            }
                            ${b.has_ringkasan
                                ? `<span class="inline-flex items-center gap-1 text-[10px] font-bold bg-[#fff8e1] text-[#b45309] px-2 py-0.5 rounded-md"><i class="ph ph-check"></i> Ringkasan</span>`
                                : `<span class="inline-flex items-center text-[10px] font-medium bg-slate-100 text-slate-400 px-2 py-0.5 rounded-md">Tanpa Ringkasan</span>`
                            }
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <a href="${escapeHtml(b.edit_url)}" target="_blank" title="Edit Buku"
                            class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-[#eaf6ef] text-slate-600 hover:text-[#006b3f] flex items-center justify-center transition">
                            <i class="ph ph-pencil-simple text-sm"></i>
                        </a>
                        <a href="${escapeHtml(b.detail_url)}" target="_blank" title="Lihat di OPAC"
                            class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 flex items-center justify-center transition">
                            <i class="ph ph-arrow-square-out text-sm"></i>
                        </a>
                    </div>
                </div>
            `).join('');
        }

        async function openUserBooksModal(iduser, username, namaLengkap) {
            if (!iduser) return;

            const modal    = document.getElementById('userBooksModal');
            const avatar   = document.getElementById('modalUserAvatar');
            const title    = document.getElementById('modalUserTitle');
            const subtitle = document.getElementById('modalUserSubtitle');
            const pBadge   = document.getElementById('modalPeriodBadge');
            const bCount   = document.getElementById('modalBooksCount');
            const body     = document.getElementById('modalBooksBody');

            avatar.textContent   = (username ? username.charAt(0) : 'U').toUpperCase();
            title.textContent    = username || '-';
            subtitle.textContent = namaLengkap && namaLengkap !== username ? namaLengkap : 'Akun Pustakawan';
            pBadge.textContent   = 'Periode: ' + currentPeriodText;

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            const queryMode = (activeMode === 'year' && activePeriod === 'all') ? 'all' : activeMode;
            const cacheKey  = `${iduser}|${queryMode}|${activePeriod || 'all'}`;

            if (userBooksCache.has(cacheKey)) {
                renderModalBooks(userBooksCache.get(cacheKey));
                return;
            }

            bCount.textContent = 'Memuat daftar buku...';
            body.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                    <i class="ph ph-spinner-gap animate-spin text-3xl text-[#006b3f] mb-2"></i>
                    <p class="text-xs font-medium">Mengambil daftar buku dari database...</p>
                </div>
            `;

            try {
                const params = new URLSearchParams({
                    iduser: String(iduser),
                    mode: queryMode,
                    period: activePeriod || 'all',
                });

                const res = await fetch(`${userBooksApiUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });

                if (!res.ok) throw new Error('HTTP ' + res.status);
                const data = await res.json();
                const books = Array.isArray(data.books) ? data.books : [];

                userBooksCache.set(cacheKey, books);
                renderModalBooks(books);
            } catch (err) {
                bCount.textContent = 'Gagal memuat';
                body.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-10 text-rose-500 text-center">
                        <i class="ph ph-warning-circle text-3xl mb-2"></i>
                        <p class="text-xs font-semibold">Gagal mengambil daftar buku. Silakan coba lagi.</p>
                    </div>
                `;
            }
        }

        function closeUserBooksModal() {
            const modal = document.getElementById('userBooksModal');
            if (modal) modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        document.getElementById('userBooksModal')?.addEventListener('click', function (e) {
            if (e.target === this) closeUserBooksModal();
        });
        document.addEventListener('click', function (e) {
            if (!openMenuName) return;
            const pWrap = document.getElementById('periodDropdownWrapper');
            const sWrap = document.getElementById('sortDropdownWrapper');
            if ((pWrap && pWrap.contains(e.target)) || (sWrap && sWrap.contains(e.target))) {
                return;
            }
            closeAllCustomMenus();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllCustomMenus();
                closeUserBooksModal();
            }
        });

        // Jalankan segera tanpa menunggu resource eksternal (gambar/font/icon) selesai
        renderSortOptions();
        setPeriodMode('year');
    </script>
</body>
</html>
