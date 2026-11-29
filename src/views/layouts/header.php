<?php $user = $_SESSION["user"] ?? null; ?>
<header class="border-b border-editorial-border bg-editorial-bg sticky top-0 z-50">
        <div class="max-w-[1600px] mx-auto px-6 h-16 flex items-center justify-between">

            <div class="flex items-center gap-4">
                <span class="font-editorial-heading font-bold tracking-tight text-xl text-editorial-text">
                    ARUNIKA WALUYA
                </span>
            </div>
            
            <div class="flex items-center gap-6 font-mono text-xs">

                <div class="text-editorial-text" id="liveClock">
                    --:--:-- WIB
                </div>
                <div class="h-4 w-[1px] bg-editorial-border hidden sm:block"></div>
                <div class="hidden sm:flex items-center gap-2 text-editorial-muted">
                    <span class="text-editorial-text font-medium"><?= "dr. " . htmlspecialchars($user["name"] ?? "NAMA DOKTER") ?></span>
                </div>
                <a href="logout.php" class="px-2.5 py-1 bg-editorial-elevated hover:bg-editorial-border border border-editorial-border text-editorial-muted hover:text-editorial-text font-mono text-[10px] uppercase tracking-wider rounded-sm transition-colors">
                    Keluar
                </a>
            </div>
        </div>
    </header>

    <script type="module" src="src/js/live-clock.js"></script>