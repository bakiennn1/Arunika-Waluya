<section class="border-b border-editorial-border bg-editorial-surface">
    <div class="max-w-[1600px] mx-auto px-6 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        
        <div class="flex flex-wrap items-center gap-6 text-xs font-mono">
            <div class="flex items-center gap-2">
                <span class="text-editorial-muted">TOTAL TRIAGE:</span>
                <span class="text-editorial-text font-bold" id="statTotal">0</span>
            </div>
            <div class="h-3 w-[1px] bg-editorial-border"></div>
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-editorial-red"></span>
                <span class="text-editorial-muted">K1 MERAH:</span>
                <span class="text-editorial-red font-bold" id="statRed">0</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-editorial-yellow"></span>
                <span class="text-editorial-muted">K2 KUNING:</span>
                <span class="text-editorial-yellow font-bold" id="statYellow">0</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-editorial-green"></span>
                <span class="text-editorial-muted">K3 HIJAU:</span>
                <span class="text-editorial-green font-bold" id="statGreen">0</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-editorial-black border border-editorial-muted/40"></span>
                <span class="text-editorial-muted">K4 HITAM:</span>
                <span class="text-editorial-text font-bold" id="statBlack">0</span>
            </div>  
        </div>

        <button id="btnOpenModal" class="shrink-0 flex items-center justify-center gap-2 px-4 py-1.5 bg-editorial-accent hover:bg-editorial-accentHover text-white font-mono text-xs font-semibold uppercase tracking-wider rounded-sm transition-colors border border-editorial-accentHover shadow-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Data
        </button>

    </div>

</section>

<script type="module" src="src/js/btn-tambah.js"></script>
<script type="module" src="src/js/triase-calculate.js"></script>