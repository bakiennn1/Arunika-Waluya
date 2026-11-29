<section class="lg:col-span-5 h-full border border-editorial-border bg-editorial-surface p-6 rounded-sm flex flex-col gap-6">
    <div class="flex items-center justify-between border-b border-editorial-border pb-4">
        <div class="flex items-center gap-3">
            <span class="font-mono text-xs text-editorial-accent font-bold"></span>
            <h2 class="font-editorial-heading font-semibold text-xl tracking-tight text-editorial-text">Telemetri & Real-Time</h2>
        </div>
    </div>

    <div class="border border-editorial-border p-4 rounded-sm bg-editorial-bg flex flex-wrap justify-between items-center gap-4">
        <div class="flex items-center gap-6">
            <div>
                <span class="text-[10px] text-editorial-muted block uppercase font-mono">Nama Pasien</span>
                <span id="monitorName" class="text-editorial-text font-semibold text-lg font-editorial-heading">-</span>
            </div>
        </div>

        <div class="flex items-center gap-2 ml-auto">
            <button id="btnCritical" type="button" onclick="simulateCondition('critical')" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer">
                Kritis
            </button>
            <button id="btnDarurat" type="button" onclick="simulateCondition('darurat')" class="px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer">
                Darurat
            </button>
            <button id="btnImproving" type="button" onclick="simulateCondition('improving')" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer">
                Membaik
            </button>
            <button id="btnWafat" type="button" onclick="simulateCondition('dead')" class="px-3 py-1.5 bg-black hover:bg-black border-editorial-muted/40 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer">
                Wafat
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div class="border border-editorial-border p-3 rounded-sm bg-editorial-bg">
            <span class="text-[10px] text-editorial-muted block uppercase font-mono">Suhu (°C)</span>
            <span id="monitorTemp" class="text-editorial-text font-mono text-xl">-</span>
        </div>
        <div class="border border-editorial-border p-3 rounded-sm bg-editorial-bg">
            <span class="text-[10px] text-editorial-muted block uppercase font-mono">SpO₂ (%)</span>
            <span id="monitorSpo2" class="text-editorial-red font-mono text-xl font-bold">-</span>
        </div>
        <div class="border border-editorial-border p-3 rounded-sm bg-editorial-bg">
            <span class="text-[10px] text-editorial-muted block uppercase font-mono">Tensi (mmHg)</span>
            <span id="monitorBp" class="text-editorial-text font-mono text-xl">-</span>
        </div>
        <div class="border border-editorial-border p-3 rounded-sm bg-editorial-bg">
            <span class="text-[10px] text-editorial-muted block uppercase font-mono">Nadi / Napas</span>
            <span id="monitorHrRr" class="text-editorial-text font-mono text-xl">-</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 flex-1">
        <div class="border border-editorial-border rounded-sm p-3 bg-editorial-bg flex flex-col justify-between gap-2">
            <span class="font-mono text-[10px] text-editorial-muted uppercase text-center">Oksigen & Jantung</span>
            <div class="relative w-full h-40 my-auto">
                <canvas id="chartVital1"></canvas>
            </div>
        </div>
        <div class="border border-editorial-border rounded-sm p-3 bg-editorial-bg flex flex-col justify-between gap-2">
            <span class="font-mono text-[10px] text-editorial-muted uppercase text-center">Tensi & Suhu</span>
            <div class="relative w-full h-40 my-auto">
                <canvas id="chartVital2"></canvas>
            </div>
        </div>
    </div>
</section>