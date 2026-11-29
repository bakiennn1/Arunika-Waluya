<section id="main" class="lg:col-span-7 h-full overflow-hidden border border-editorial-border bg-editorial-surface p-6 rounded-sm flex flex-col gap-6">
    <div class="flex items-center justify-between border-b border-editorial-border pb-4">
        <div class="flex items-center gap-3">
            <span class="font-mono text-xs text-editorial-accent font-bold"></span>
            <h2 class="font-editorial-heading font-semibold text-xl tracking-tight text-editorial-text">
                Antrean Pasien IGD Prioritas
            </h2>
        </div>
        <span class="font-mono text-xs text-editorial-muted uppercase tracking-wider">
            LIVE PRIORITY SORT
        </span>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-editorial-muted">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                </svg>
            </span>
            <input
                type="text"
                id="searchPatient"
                name="searchPatient"
                placeholder="Cari nama pasien, keluhan, atau kategori prioritas..."
                class="w-full bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm pl-10 pr-10 py-2.5 outline-none rounded-sm font-sans transition-colors placeholder:text-editorial-muted/40"
            >
            <button
                type="button"
                id="clearSearch"
                title="Bersihkan pencarian"
                class="absolute inset-y-0 right-2.5 flex items-center px-1 text-editorial-muted hover:text-editorial-text transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="flex flex-col gap-3 flex-1 min-h-0 overflow-y-auto pr-1" id="patientStream"></div>

    <div id="paginationControls" class="flex justify-center items-center gap-2 mt-auto pt-2 min-h-[30px]"></div>
</section>

<section id="addSection" class="lg:col-span-7 h-full overflow-hidden border hidden border-editorial-border bg-editorial-surface p-6 rounded-sm flex flex-col gap-6">
    <div class="flex items-center justify-between border-b border-editorial-border pb-4">
        <div class="flex items-center gap-3">
            <span class="font-mono text-xs text-editorial-accent font-bold"></span>
            <h2 class="font-editorial-heading font-semibold text-xl tracking-tight text-editorial-text">
                Detail Pasien
            </h2>
        </div>
        <button type="button" id="closeAdditionalData" title="Tutup detail" class="text-editorial-muted hover:text-editorial-text transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <button type="button" onclick="openEdit()" class="px-3 py-1.5 bg-editorial-yellow hover:bg-yellow-400 text-black font-mono text-[11px] uppercase tracking-wider rounded-sm transition-colors">
            Ubah
        </button>
        <select id="detailStatus" class="px-3 py-1.5 bg-editorial-elevated border border-editorial-border text-editorial-text font-mono text-[11px] uppercase tracking-wider rounded-sm transition-colors cursor-pointer">
            <option value="Waiting">Waiting</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
            <option value="Rujuk">Rujuk</option>
        </select>
        <button type="button" onclick="exportDetail()" class="px-3 py-1.5 bg-editorial-elevated hover:bg-editorial-border border border-editorial-border text-editorial-text font-mono text-[11px] uppercase tracking-wider rounded-sm transition-colors">
            Export PDF
        </button>
        <button type="button" onclick="deletePatient()" class="ml-auto px-3 py-1.5 bg-editorial-red hover:bg-red-500 text-white font-mono text-[11px] uppercase tracking-wider rounded-sm transition-colors">
            Hapus
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="p-3.5 bg-editorial-bg border border-editorial-border rounded-sm flex flex-col gap-1.5">
            <span class="font-mono text-[10px] uppercase tracking-wider text-editorial-muted">
                Keluhan & Gejala Utama
            </span>
            <p id="detailMainSymptom" class="text-xs text-editorial-text line-clamp-2  font-sans leading-relaxed">
                -
            </p>
        </div>

        <div class="p-3.5 bg-editorial-bg border border-editorial-border rounded-sm flex flex-col gap-1.5">
            <span class="font-mono text-[10px] uppercase tracking-wider text-editorial-muted">
                Riwayat Penyakit / Komorbid
            </span>
            <p id="detailComorbidities" class="text-xs text-editorial-text line-clamp-2 font-sans leading-relaxed">
                -
            </p>
        </div>
    </div>

    <div class="p-3.5 bg-editorial-bg border border-editorial-border rounded-sm flex flex-col gap-2.5 flex-1 min-h-0 overflow-y-auto">
        <div class="flex items-center justify-between">
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold">
                AI Clinical Assessment & First Aid
            </span>
            <span class="font-mono text-[10px] text-editorial-muted">
                DECISION SUPPORT
            </span>
        </div>

        <div class="flex flex-col gap-1">
            <span class="font-mono text-[10px] text-editorial-muted uppercase">Prediksi Kondisi</span>
            <p id="detailAiPrediction" class="text-xs text-editorial-text font-sans leading-relaxed">
                -
            </p>
        </div>

        <div class="flex flex-col gap-1 border-t border-editorial-border/60 pt-2">
            <span class="font-mono text-[10px] text-editorial-muted uppercase">Rekomendasi Pertolongan Pertama</span>
            <p id="detailFirstAid" class="text-xs text-editorial-text font-sans leading-relaxed">
                -
            </p>
        </div>
    </div>
</section>

<script src="src/js/priority.js"></script>
<script src="src/js/chart.js"></script>