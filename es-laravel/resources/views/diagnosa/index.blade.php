@extends('layouts.app')

@section('title', 'Diagnosa Mandiri CTS & LBP — ErgoPakar WFH')

@section('content')
<form id="diagnosa-form" action="{{ route('diagnosa.store') }}" method="POST" novalidate data-loading-submit class="space-y-6">
    @csrf

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-4 border-b border-[#E4E0D5]">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1A2228]">
                Diagnosa Gejala &amp; Evaluasi Ergonomi WFH
            </h1>
            <p class="mt-1 text-sm text-[#48575B] max-w-[68ch]">
                Isi identitas singkat dan tingkat keyakinan pada tiap gejala untuk menghitung risiko Carpal Tunnel Syndrome (CTS) dan Low Back Pain (LBP) secara langsung.
            </p>
        </div>

        <div class="shrink-0 flex flex-wrap items-center gap-2">
            <button type="submit" id="btn-submit-primary" data-loading-text="Menghitung & Menyimpan..." class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Simpan &amp; Hitung Diagnosa
            </button>
        </div>
    </div>

    <!-- Numbered Consultation Progression -->
    <nav aria-label="Tahapan Konsultasi" class="clinical-panel px-4 py-2.5 flex flex-wrap items-center gap-2 sm:gap-4 text-xs">
        <a href="#tahap-1-profil" class="inline-flex items-center gap-2 font-semibold text-[#0F3D3E] hover:underline">
            <span class="font-mono tabular-nums inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#0F5C5E] text-white text-[11px]">1</span>
            <span>Profil Pekerja</span>
        </a>
        <span class="text-[#9CA3AF]" aria-hidden="true">→</span>
        <a href="#tahap-2-gejala" class="inline-flex items-center gap-2 font-semibold text-[#0F3D3E] hover:underline">
            <span class="font-mono tabular-nums inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#0F5C5E] text-white text-[11px]">2</span>
            <span>Penilaian Gejala (<span class="font-mono">{{ $gejalaList->count() }}</span> Item)</span>
        </a>
        <span class="text-[#9CA3AF]" aria-hidden="true">→</span>
        <a href="#tahap-3-aturan" class="inline-flex items-center gap-2 font-semibold text-[#0F3D3E] hover:underline">
            <span class="font-mono tabular-nums inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#0F5C5E] text-white text-[11px]">3</span>
            <span>Kontribusi Aturan CF &amp; Simpan Hasil</span>
        </a>
    </nav>

    <!-- Live CF Calibration Panel -->
    <section aria-label="Kalibrasi Certainty Factor Langsung" class="clinical-panel p-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-4">
            <div>
                <h2 class="text-sm font-bold text-[#1A2228]">
                    Kalibrasi Keyakinan Certainty Factor (0.00 – 1.00)
                </h2>
                <div id="live-dominant-summary" class="mt-0.5 text-xs font-medium text-[#48575B]">
                    Pilih gejala di bawah untuk melihat simulasi skor CF secara otomatis.
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" data-preset="kasus1" class="btn-secondary py-1 px-2.5 text-xs">
                    Simulasi Kasus 1 (CTS)
                </button>
                <button type="button" data-preset="kasus2" class="btn-secondary py-1 px-2.5 text-xs">
                    Simulasi Kasus 2 (LBP)
                </button>
                <button type="button" id="btn-reset-answers" class="btn-secondary py-1 px-2.5 text-xs">
                    Reset
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($gangguanList as $gangguan)
                <div class="rounded-lg border border-[#E4E0D5] bg-[#FAF8F3] p-4" data-gauge-gangguan="{{ $gangguan->id }}">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2.5">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="code-badge shrink-0">{{ $gangguan->kode }}</span>
                            <span class="font-bold text-sm text-[#1A2228] leading-snug">{{ $gangguan->nama }}</span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="font-mono tabular-nums text-lg font-bold text-[#1A2228]" data-gauge-pct="{{ $gangguan->id }}">0.00%</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border bg-[#EEF2F6] text-[#334155] border-[#CBD5E1]" data-gauge-risk="{{ $gangguan->id }}">
                                Tidak Terindikasi
                            </span>
                        </div>
                    </div>

                    <div class="cf-calibration-track" aria-hidden="true">
                        <div class="cf-calibration-tick" style="left: 40%;"></div>
                        <div class="cf-calibration-tick" style="left: 70%;"></div>
                        <div class="cf-calibration-tick" style="left: 85%;"></div>
                        <div class="cf-calibration-fill bg-[#64748B]" data-gauge-bar="{{ $gangguan->id }}" style="width: 0%;"></div>
                    </div>

                    <div class="relative h-5 mt-1 font-mono tabular-nums text-[11px] text-[#48575B]">
                        <span class="absolute left-0 top-0">0.00</span>
                        <span class="absolute top-0 -translate-x-1/2" style="left: 40%;">0.40</span>
                        <span class="absolute top-0 -translate-x-1/2" style="left: 70%;">0.70</span>
                        <span class="absolute top-0 -translate-x-1/2" style="left: 85%;">0.85</span>
                        <span class="absolute right-0 top-0">1.00</span>
                    </div>
                    <div class="mt-0.5 text-[11px] text-[#48575B]">
                        Ambang: Sedang (0.40) · Tinggi (0.70) · Sangat Tinggi (0.85)
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Identitas Pekerja -->
    <section id="tahap-1-profil" class="clinical-panel p-5">
        <h2 class="text-base font-bold text-[#1A2228] mb-3">1. Profil Pekerja WFH</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="nama_pekerja" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Nama Pekerja <span class="text-[#B91C1C]">*</span>
                </label>
                <input id="nama_pekerja" name="nama_pekerja" type="text" required
                    value="{{ old('nama_pekerja') }}"
                    placeholder="Contoh: Budi Santoso"
                    class="clinical-input @error('nama_pekerja') border-[#B91C1C] @enderror">
                <p id="nama-pekerja-client-error" class="hidden mt-1 text-xs font-medium text-[#B91C1C]">
                    Nama pekerja wajib diisi sebelum menyimpan diagnosa.
                </p>
                @error('nama_pekerja')
                    <p class="mt-1 text-xs text-[#B91C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="peran_pekerjaan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Peran / Bidang Pekerjaan
                </label>
                <input id="peran_pekerjaan" name="peran_pekerjaan" type="text"
                    value="{{ old('peran_pekerjaan') }}"
                    placeholder="Contoh: Programmer"
                    class="clinical-input">
            </div>

            <div>
                <label for="durasi_wfh_jam" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Durasi Kerja WFH (Jam/Hari)
                </label>
                <input id="durasi_wfh_jam" name="durasi_wfh_jam" type="number" step="0.5" min="0.5" max="24"
                    value="{{ old('durasi_wfh_jam', '8') }}"
                    placeholder="8"
                    class="clinical-input font-mono tabular-nums">
            </div>

            <div>
                <label for="catatan_keluhan" class="block text-xs font-semibold text-[#1A2228] mb-1">
                    Catatan Keluhan / Kondisi Meja Kerja
                </label>
                <input id="catatan_keluhan" name="catatan_keluhan" type="text"
                    value="{{ old('catatan_keluhan') }}"
                    placeholder="Contoh: Kursi tanpa lumbar"
                    class="clinical-input">
            </div>
        </div>
    </section>

    <!-- Main Assessment + Live Rule Trace -->
    <div id="tahap-2-gejala" class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-8">
            @include('partials.symptom-rows', [
                'gejalaList' => $gejalaList,
                'skalaList' => $skalaList,
                'stepPrefix' => '2. ',
            ])
        </div>

        <aside id="tahap-3-aturan" class="xl:col-span-4 space-y-4 xl:sticky xl:top-6">
            <div class="clinical-panel p-5">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#E4E0D5]">
                    <h2 class="text-base font-bold text-[#1A2228]">3. Kontribusi Aturan CF</h2>
                    <span id="live-active-rule-count" class="font-mono tabular-nums text-xs text-[#0F5C5E] font-semibold">0/{{ collect($rulesPayload)->sum(fn($g) => count($g['aturan'])) }} aktif</span>
                </div>

                <div id="live-trace-container" class="mt-3 space-y-3 text-xs">
                    <p class="text-[#48575B]">Memuat daftar aturan aktif...</p>
                </div>

                <div id="live-recommendation-box" class="hidden mt-4 rounded-md border border-[#D1DFDD] bg-[#F3EFE6] p-3.5 text-xs leading-relaxed text-[#1A2228]">
                    <div class="font-bold text-[#0F3D3E] mb-1">Saran Penanganan Awal</div>
                    <p id="live-recommendation-text"></p>
                </div>

                <div class="mt-4 pt-4 border-t border-[#E4E0D5]">
                    <button type="submit" data-loading-text="Menghitung & Menyimpan..." class="btn-primary w-full">
                        Simpan Hasil Diagnosa ke Riwayat
                    </button>
                </div>
            </div>
        </aside>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const rulesPayload = @json($rulesPayload);
        const presets = @json($presets);

        function combineCf(cfOld, cfNew) {
            if (cfOld >= 0 && cfNew >= 0) return cfOld + cfNew * (1 - cfOld);
            if (cfOld < 0 && cfNew < 0) return cfOld + cfNew * (1 + cfOld);
            const denom = 1 - Math.min(Math.abs(cfOld), Math.abs(cfNew));
            return denom > 0 ? (cfOld + cfNew) / denom : 0;
        }

        function classifyRisk(cf) {
            if (cf <= 0) return { label: 'Tidak Terindikasi', bar: '#64748B', badge: 'bg-[#EEF2F6] text-[#334155] border-[#CBD5E1]' };
            if (cf < 0.4) return { label: 'Risiko Rendah', bar: '#15803D', badge: 'bg-[#ECFDF5] text-[#166534] border-[#A7F3D0]' };
            if (cf < 0.7) return { label: 'Risiko Sedang', bar: '#B45309', badge: 'bg-[#FEF3C7] text-[#92400E] border-[#FCD34D]' };
            if (cf < 0.85) return { label: 'Risiko Tinggi', bar: '#C2410C', badge: 'bg-[#FFEDD5] text-[#9A3412] border-[#FDBA74]' };
            return { label: 'Risiko Sangat Tinggi', bar: '#B91C1C', badge: 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]' };
        }

        function getSelectedAnswersByGejalaId() {
            const answers = {};
            document.querySelectorAll('input[data-gejala-input]:checked').forEach(function (el) {
                answers[el.dataset.gejalaInput] = parseFloat(el.value) || 0;
            });
            return answers;
        }

        function updateLiveCalculation() {
            const answers = getSelectedAnswersByGejalaId();
            const results = [];

            rulesPayload.forEach(function (gangguan) {
                let running = 0;
                const activeSteps = [];

                gangguan.aturan.forEach(function (rule, idx) {
                    const cfUser = answers[String(rule.gejala_id)] || 0;
                    const cfGejala = rule.cf_pakar * cfUser;
                    const cfOld = idx === 0 ? 0 : running;
                    const cfCombine = idx === 0 ? cfGejala : combineCf(cfOld, cfGejala);
                    running = cfCombine;

                    if (cfUser > 0) {
                        activeSteps.push({
                            kode: rule.kode,
                            kode_gejala: rule.kode_gejala,
                            cf_pakar: rule.cf_pakar,
                            cf_user: cfUser,
                            cf_gejala: cfGejala,
                            cf_combine: cfCombine,
                        });
                    }
                });

                const pct = Math.max(0, running) * 100;
                const risk = classifyRisk(running);

                const pctEl = document.querySelector('[data-gauge-pct="' + gangguan.id + '"]');
                const riskEl = document.querySelector('[data-gauge-risk="' + gangguan.id + '"]');
                const barEl = document.querySelector('[data-gauge-bar="' + gangguan.id + '"]');

                if (pctEl) pctEl.textContent = pct.toFixed(2) + '%';
                if (riskEl) {
                    riskEl.textContent = risk.label;
                    riskEl.className = 'inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border ' + risk.badge;
                }
                if (barEl) {
                    barEl.style.width = Math.min(100, pct).toFixed(2) + '%';
                    barEl.style.backgroundColor = risk.bar;
                }

                results.push({ gangguan, cf: running, pct, risk, activeSteps });
            });

            results.sort((a, b) => b.cf - a.cf);
            const summaryEl = document.getElementById('live-dominant-summary');
            const traceEl = document.getElementById('live-trace-container');
            const countEl = document.getElementById('live-active-rule-count');
            const recBox = document.getElementById('live-recommendation-box');
            const recText = document.getElementById('live-recommendation-text');

            const totalRulesCount = rulesPayload.reduce((sum, g) => sum + g.aturan.length, 0);
            const activeRulesCount = results.reduce((sum, r) => sum + r.activeSteps.length, 0);
            if (countEl) {
                countEl.textContent = activeRulesCount + '/' + totalRulesCount + ' aktif';
            }

            const top = results[0];
            if (!top || top.cf <= 0) {
                summaryEl.textContent = 'Belum ada indikasi gangguan aktif (semua jawaban masih "Tidak").';
                let restHtml = '<p class="text-[#48575B]">Pilih tingkat keyakinan pada gejala untuk mengaktifkan kalkulasi aturan di bawah:</p>';
                rulesPayload.forEach(function (g) {
                    const firstCode = g.aturan[0]?.kode || '-';
                    const lastCode = g.aturan[g.aturan.length - 1]?.kode || '-';
                    restHtml += '<div class="rounded-md border border-[#E4E0D5] bg-[#FAF8F3] p-3">';
                    restHtml += '<div class="flex items-center justify-between gap-2 font-semibold text-[#1A2228] mb-1.5">';
                    restHtml += '<span><span class="code-badge mr-1">' + g.kode + '</span> ' + g.nama + '</span>';
                    restHtml += '<span class="font-mono tabular-nums text-[#48575B]">' + firstCode + '–' + lastCode + '</span>';
                    restHtml += '</div>';
                    restHtml += '<div class="flex flex-wrap gap-1">';
                    g.aturan.forEach(function (r) {
                        restHtml += '<span class="inline-flex items-center gap-1 rounded border border-[#E4E0D5] bg-white px-1.5 py-0.5 font-mono text-[11px] text-[#48575B]">' + r.kode + '·' + r.kode_gejala + '</span>';
                    });
                    restHtml += '</div></div>';
                });
                traceEl.innerHTML = restHtml;
                recBox.classList.add('hidden');
                return;
            }

            summaryEl.innerHTML = 'Indikasi Dominan Sementara: <strong class="text-[#0F3D3E]">' + top.gangguan.nama + '</strong> (<span class="font-mono tabular-nums">' + top.pct.toFixed(2) + '%</span> · ' + top.risk.label + ')';

            let html = '';
            results.forEach(function (res) {
                html += '<div class="rounded-md border border-[#E4E0D5] bg-[#FAF8F3] p-3">';
                html += '<div class="flex items-center justify-between gap-2 font-semibold text-[#1A2228] mb-2">';
                html += '<span><span class="code-badge mr-1">' + res.gangguan.kode + '</span> ' + res.gangguan.nama + '</span>';
                html += '<span class="font-mono tabular-nums">' + res.cf.toFixed(4) + '</span>';
                html += '</div>';

                if (res.activeSteps.length === 0) {
                    html += '<div class="text-[#48575B]">Tidak ada gejala pemicu yang dipilih untuk gangguan ini.</div>';
                } else {
                    html += '<div class="space-y-1.5">';
                    res.activeSteps.forEach(function (s) {
                        html += '<div class="flex items-center justify-between gap-2 py-1 border-t border-[#E4E0D5] font-mono tabular-nums">';
                        html += '<span class="text-[#1A2228]">' + s.kode + ' · ' + s.kode_gejala + ' <span class="text-[#48575B]">(' + s.cf_pakar.toFixed(2) + '×' + s.cf_user.toFixed(1) + ')</span></span>';
                        html += '<span class="font-semibold text-[#0F5C5E]">' + s.cf_combine.toFixed(4) + '</span>';
                        html += '</div>';
                    });
                    html += '</div>';
                }
                html += '</div>';
            });

            traceEl.innerHTML = html;
            recText.textContent = top.gangguan.saran_penanganan;
            recBox.classList.remove('hidden');
        }

        // Symptom filtering & category tabs
        let activeCategory = 'all';
        const searchInput = document.getElementById('symptom-filter-input');
        const emptyFilter = document.getElementById('symptom-empty-filter');

        function applySymptomFilter() {
            const term = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;
            document.querySelectorAll('.symptom-row').forEach(function (row) {
                const matchCat = activeCategory === 'all' || row.dataset.kategori === activeCategory;
                const matchTerm = term === '' || row.dataset.search.includes(term);
                const visible = matchCat && matchTerm;
                row.classList.toggle('hidden', !visible);
                if (visible) visibleCount++;
            });
            if (emptyFilter) {
                emptyFilter.classList.toggle('hidden', visibleCount > 0);
            }
        }

        document.querySelectorAll('.cat-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeCategory = btn.dataset.categoryTab;
                document.querySelectorAll('.cat-tab').forEach(function (other) {
                    const isSelf = other === btn;
                    other.setAttribute('aria-selected', isSelf ? 'true' : 'false');
                    other.className = isSelf
                        ? 'cat-tab px-3 py-1.5 rounded-md text-xs font-semibold bg-[#0F5C5E] text-white border border-[#0F5C5E]'
                        : 'cat-tab px-3 py-1.5 rounded-md text-xs font-semibold bg-[#FAF8F3] text-[#1A2228] border border-[#CCC6B6] hover:bg-[#EFECE3]';
                });
                applySymptomFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applySymptomFilter);
        }

        document.querySelectorAll('input[data-gejala-input]').forEach(function (radio) {
            radio.addEventListener('change', updateLiveCalculation);
        });

        // Quick preset simulation loaders
        document.querySelectorAll('button[data-preset]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const p = presets[btn.dataset.preset];
                if (!p) return;
                document.getElementById('nama_pekerja').value = p.nama_pekerja;
                document.getElementById('peran_pekerjaan').value = p.peran_pekerjaan;
                document.getElementById('durasi_wfh_jam').value = p.durasi_wfh_jam;
                document.getElementById('catatan_keluhan').value = p.catatan_keluhan;

                document.querySelectorAll('input[data-gejala-input]').forEach(function (radio) {
                    const val = p.answers[radio.dataset.kode] ?? 0;
                    if (parseFloat(radio.value) === parseFloat(val)) {
                        radio.checked = true;
                    }
                });
                updateLiveCalculation();
            });
        });

        const resetBtn = document.getElementById('btn-reset-answers');
        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                document.getElementById('nama_pekerja').value = '';
                document.getElementById('peran_pekerjaan').value = '';
                document.getElementById('durasi_wfh_jam').value = '8';
                document.getElementById('catatan_keluhan').value = '';
                document.querySelectorAll('input[data-gejala-input][value="0.00"]').forEach(function (radio) {
                    radio.checked = true;
                });
                updateLiveCalculation();
            });
        }

        const diagnosaForm = document.getElementById('diagnosa-form');
        const namaInput = document.getElementById('nama_pekerja');
        const namaErr = document.getElementById('nama-pekerja-client-error');
        if (diagnosaForm && namaInput) {
            diagnosaForm.addEventListener('submit', function (event) {
                if (!namaInput.value.trim()) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    namaInput.classList.add('border-[#B91C1C]');
                    if (namaErr) namaErr.classList.remove('hidden');
                    namaInput.focus();
                    namaInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    diagnosaForm.querySelectorAll('button[type="submit"]').forEach(function (b) {
                        b.disabled = false;
                        if (b.dataset.originalText) b.textContent = b.dataset.originalText;
                    });
                }
            }, true);
            namaInput.addEventListener('input', function () {
                if (namaInput.value.trim()) {
                    namaInput.classList.remove('border-[#B91C1C]');
                    if (namaErr) namaErr.classList.add('hidden');
                }
            });
        }

        updateLiveCalculation();
    })();
</script>
@endpush
