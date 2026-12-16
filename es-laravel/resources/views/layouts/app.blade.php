<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ErgoPakar WFH — Deteksi Dini CTS & LBP')</title>
    @if (app()->environment('production') && file_exists(public_path('build/manifest.json')))
        @php
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
        @endphp
        @if ($cssFile && file_exists(public_path('build/' . $cssFile)))
            <style>{!! file_get_contents(public_path('build/' . $cssFile)) !!}</style>
        @endif
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn-primary">
        Lewati ke konten utama
    </a>

    <!-- Mobile Top Header -->
    <header class="lg:hidden flex items-center justify-between px-4 py-3 bg-[#0F3D3E] text-[#FAF8F3] border-b border-[#0A2B2C] no-print">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-[#16595A] text-[#FAF8F3]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
            </span>
            <div>
                <div class="font-bold text-base leading-tight tracking-tight">ErgoPakar WFH</div>
                <div class="text-xs text-[#A7C7C4]">Sistem Pakar CF · CTS &amp; LBP</div>
            </div>
        </div>
        <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="sidebar-nav"
            class="inline-flex items-center gap-1.5 rounded-md border border-[#246567] bg-[#16595A] px-3 py-1.5 text-sm font-semibold text-[#FAF8F3]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            Menu
        </button>
    </header>

    <!-- Persistent Navigation Rail -->
    <aside id="sidebar-nav"
        class="hidden lg:flex lg:w-64 lg:shrink-0 flex-col justify-between bg-[#0F3D3E] text-[#E6F0EF] border-r border-[#0B2C2D] px-4 py-6 no-print">
        <div>
            <div class="hidden lg:flex items-start gap-3 px-2 pb-5 border-b border-[#1A5152]">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-[#16595A] border border-[#286B6D] text-[#FAF8F3]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-3-3v6m-7 4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <div>
                    <div class="font-bold text-[1.05rem] leading-snug tracking-tight text-[#FAF8F3]">ErgoPakar WFH</div>
                    <div class="text-xs text-[#9CC1BE] leading-snug mt-0.5">Deteksi Dini CTS &amp; LBP</div>
                </div>
            </div>

            <nav aria-label="Navigasi Utama" class="mt-5 space-y-6">
                <div>
                    <div class="px-2.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#90B7B4]">
                        Layanan Klinis
                    </div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('diagnosa.index') }}"
                               class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm font-medium {{ request()->routeIs('diagnosa.*') ? 'bg-[#16595A] text-white border border-[#2B7678]' : 'text-[#D4E6E4] hover:bg-[#144B4C] border border-transparent' }}">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                    Diagnosa Mandiri
                                </span>
                                <span class="font-mono text-[11px] px-1.5 py-0.5 rounded bg-[#0A2D2E] text-[#A8D5D2]">CF</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('konsultasi.index') }}"
                               class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm font-medium {{ request()->routeIs('konsultasi.*') ? 'bg-[#16595A] text-white border border-[#2B7678]' : 'text-[#D4E6E4] hover:bg-[#144B4C] border border-transparent' }}">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Riwayat Konsultasi
                                </span>
                                <span class="font-mono tabular-nums text-[11px] px-1.5 py-0.5 rounded bg-[#0A2D2E] text-[#A8D5D2]">{{ $navCounts['konsultasi'] ?? 0 }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <div class="px-2.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#90B7B4]">
                        Kelola Basis Pengetahuan
                    </div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('gangguan.index') }}"
                               class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm font-medium {{ request()->routeIs('gangguan.*') ? 'bg-[#16595A] text-white border border-[#2B7678]' : 'text-[#D4E6E4] hover:bg-[#144B4C] border border-transparent' }}">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                    Data Gangguan
                                </span>
                                <span class="font-mono tabular-nums text-[11px] px-1.5 py-0.5 rounded bg-[#0A2D2E] text-[#A8D5D2]">{{ $navCounts['gangguan'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gejala.index') }}"
                               class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm font-medium {{ request()->routeIs('gejala.*') ? 'bg-[#16595A] text-white border border-[#2B7678]' : 'text-[#D4E6E4] hover:bg-[#144B4C] border border-transparent' }}">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                    </svg>
                                    Gejala &amp; Risiko
                                </span>
                                <span class="font-mono tabular-nums text-[11px] px-1.5 py-0.5 rounded bg-[#0A2D2E] text-[#A8D5D2]">{{ $navCounts['gejala'] ?? 0 }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('aturan.index') }}"
                               class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm font-medium {{ request()->routeIs('aturan.*') ? 'bg-[#16595A] text-white border border-[#2B7678]' : 'text-[#D4E6E4] hover:bg-[#144B4C] border border-transparent' }}">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                                    </svg>
                                    Basis Aturan (CF)
                                </span>
                                <span class="font-mono tabular-nums text-[11px] px-1.5 py-0.5 rounded bg-[#0A2D2E] text-[#A8D5D2]">{{ $navCounts['aturan'] ?? 0 }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <div class="px-2.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#90B7B4]">
                        Referensi
                    </div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('panduan.index') }}"
                               class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm font-medium {{ request()->routeIs('panduan.*') ? 'bg-[#16595A] text-white border border-[#2B7678]' : 'text-[#D4E6E4] hover:bg-[#144B4C] border border-transparent' }}">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                                    </svg>
                                    Panduan Metode CF
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="mt-8 pt-4 border-t border-[#1A5152] px-2 text-xs text-[#9DC2BF] space-y-1">
            <div class="font-semibold text-[#E6F0EF]">Metode Certainty Factor</div>
            <div>Skala CF User: <span class="font-mono">0.00 – 1.00</span></div>
            <div>Rentang Risiko: <span class="font-mono">5 Tingkat</span></div>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 min-w-0 flex flex-col">
        <main id="main-content" class="flex-1 px-4 py-6 sm:px-7 lg:px-9 lg:py-8 max-w-[1380px] w-full mx-auto">
            @if (session('status'))
                <div role="status" class="mb-5 flex items-start justify-between gap-3 rounded-lg border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm text-[#14532D]">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 shrink-0 text-[#15803D] mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="font-medium">{{ session('status') }}</span>
                    </div>
                    <button type="button" onclick="this.closest('[role=status]').remove()" class="text-[#166534] hover:text-[#052E16] text-xs font-semibold px-1.5 py-0.5 rounded">
                        Tutup
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-lg border border-[#FCA5A5] bg-[#FEF2F2] px-4 py-3 text-sm text-[#991B1B]">
                    <div class="font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                        Periksa kembali isian formulir berikut:
                    </div>
                    <ul class="mt-1.5 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Accessible Native Delete Confirmation Dialog -->
    <dialog id="confirm-delete-dialog" class="m-auto rounded-lg border border-[#E4E0D5] bg-white p-0 shadow-xl max-w-md w-[calc(100%-2rem)] backdrop:bg-slate-900/45">
        <div class="p-6">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#B91C1C]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#1A2228]">Konfirmasi Penghapusan Data</h2>
                    <p id="confirm-delete-message" class="mt-1.5 text-sm text-[#48575B] leading-relaxed">
                        Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button" id="confirm-delete-cancel" class="btn-secondary">Batal</button>
                <button type="button" id="confirm-delete-submit" class="inline-flex items-center justify-center rounded-md bg-[#B91C1C] px-4 py-2 text-sm font-semibold text-white hover:bg-[#991B1B]">
                    Ya, Hapus Data
                </button>
            </div>
        </div>
    </dialog>

    <script>
        (function () {
            const toggle = document.getElementById('mobile-nav-toggle');
            const sidebar = document.getElementById('sidebar-nav');
            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    const isHidden = sidebar.classList.contains('hidden');
                    sidebar.classList.toggle('hidden', !isHidden);
                    sidebar.classList.toggle('flex', isHidden);
                    toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                });
            }

            const dialog = document.getElementById('confirm-delete-dialog');
            const msgEl = document.getElementById('confirm-delete-message');
            const cancelBtn = document.getElementById('confirm-delete-cancel');
            const submitBtn = document.getElementById('confirm-delete-submit');
            let pendingForm = null;

            document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }
                    event.preventDefault();
                    pendingForm = form;
                    msgEl.textContent = form.dataset.confirmDelete || 'Apakah Anda yakin ingin menghapus data ini?';
                    if (dialog && typeof dialog.showModal === 'function') {
                        dialog.showModal();
                    }
                });
            });

            if (cancelBtn && dialog) {
                cancelBtn.addEventListener('click', function () {
                    pendingForm = null;
                    dialog.close();
                });
            }

            if (submitBtn && dialog) {
                submitBtn.addEventListener('click', function () {
                    if (pendingForm) {
                        pendingForm.dataset.confirmed = 'true';
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Menghapus...';
                        pendingForm.submit();
                    }
                });
            }

            document.querySelectorAll('form[data-loading-submit]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        const loadingText = btn.dataset.loadingText || 'Menyimpan...';
                        btn.dataset.originalText = btn.textContent;
                        btn.textContent = loadingText;
                    }
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
