<section id="logSection" class="border hidden border-editorial-border bg-editorial-surface p-6 rounded-sm flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-editorial-border pb-4">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="font-editorial-heading font-semibold text-xl tracking-tight text-editorial-text">
                    Log &amp; Riwayat Kondisi Pasien
                </h2>
            </div>
        </div>
    </div>

    <div class="border border-editorial-border rounded-sm bg-editorial-bg overflow-hidden">
        <div class="overflow-x-auto max-h-80 overflow-y-auto">
            <table class="w-full table-fixed text-left border-collapse">
                <thead class="bg-editorial-elevated border-b border-editorial-border sticky top-0 z-10">
                    <tr class="font-mono text-[10px] uppercase tracking-wider text-editorial-muted">
                        <th class="py-3 px-4 font-medium">Waktu</th>
                        <th class="py-3 px-4 font-medium">Kondisi</th>
                        <th class="py-3 px-4 font-medium text-right">Suhu</th>
                        <th class="py-3 px-4 font-medium text-right">SpO₂</th>
                        <th class="py-3 px-4 font-medium text-right">Tensi (mmHg)</th>
                        <th class="py-3 px-4 font-medium text-right">Nadi</th>
                        <th class="py-3 px-4 font-medium text-right">Napas</th>
                    </tr>
                </thead>
                <tbody id="logTableBody" class="divide-y divide-editorial-border/60 text-xs">   </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs font-mono text-editorial-muted">
        <span>Riwayat vital sign diperbarui secara kronologis berdasarkan pasien yang dipilih.</span>
        <!-- <div id="logPagination" class="flex items-center gap-2">
            <button type="button" disabled class="px-3 py-1 bg-editorial-bg border border-editorial-border text-editorial-muted text-[11px] rounded-sm disabled:opacity-40">
                PREV
            </button>
            <span class="text-[11px] text-editorial-muted">Halaman 1</span>
            <button type="button" disabled class="px-3 py-1 bg-editorial-bg border border-editorial-border text-editorial-muted text-[11px] rounded-sm disabled:opacity-40">
                NEXT
            </button>
        </div> -->
    </div>
</section>

<script src="src/js/detail.js"></script>
