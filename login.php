<?php
require "infra/auth.php";

if (auth_check()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name !== "" && auth_attempt($name, $password)) {
        header("Location: index.php");
        exit;
    }

    $error = "Nama dokter atau password tidak cocok.";
}

$accounts = auth_accounts();
$showSplash = $_SERVER["REQUEST_METHOD"] !== "POST";
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · Arunika Waluya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        editorial: {
                            bg: '#0E0E0C',
                            surface: '#141412',
                            elevated: '#1A1A18',
                            border: '#262624',
                            borderMuted: '#1F1F1D',
                            text: '#FAFAF8',
                            muted: '#8E8E88',
                            accent: '#1B4DFF',
                            accentHover: '#3362FF',
                            red: '#E63946',
                            yellow: '#FFB703',
                            green: '#2A9D8F'
                        }
                    },
                    fontFamily: {
                        display: ['"Space Grotesk"', 'sans-serif'],
                        sans: ['"Inter"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="src/vendor/select2/select2.min.css" rel="stylesheet" />
    <script src="src/vendor/jquery/jquery.min.js"></script>
    <script src="src/vendor/select2/select2.min.js"></script>
    <script>
        window.addEventListener("pageshow", function (event) {
            var nav = performance.getEntriesByType("navigation")[0];
            var isBack = event.persisted || (nav && nav.type === "back_forward");

            if (!isBack) {
                return;
            }

            fetch("infra/auth_status.php", { cache: "no-store" })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (data.logged_in) {
                        window.location.replace("index.php");
                    }
                });
        });
    </script>
    <style>
        body {
            background-color: #0E0E0C;
            color: #FAFAF8;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .font-editorial-heading {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.02em;
        }

        .select2-container--default .select2-selection--single {
            background-color: #0E0E0C !important;
            border: 1px solid #262624 !important;
            border-radius: 0.125rem !important;
            height: 42px !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #FAFAF8 !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 0.875rem !important;
            padding-left: 0.875rem !important;
            padding-right: 2.5rem !important;
            line-height: normal !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: rgba(142, 142, 136, 0.4) !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
            right: 0.75rem !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #8E8E88 transparent transparent transparent !important;
            border-style: solid !important;
            border-width: 5px 4px 0 4px !important;
            margin-top: -2px !important;
        }
        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #8E8E88 transparent !important;
            border-width: 0 4px 5px 4px !important;
        }
        .select2-dropdown {
            background-color: #141412 !important;
            border: 1px solid #262624 !important;
            border-radius: 0.125rem !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 0.875rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5) !important;
            margin-top: 6px !important;
        }
        .select2-search--dropdown .select2-search__field {
            background-color: #0E0E0C !important;
            border: 1px solid #262624 !important;
            color: #FAFAF8 !important;
            border-radius: 0.125rem !important;
            padding: 0.5rem 0.75rem !important;
            outline: none !important;
        }
        .select2-search--dropdown .select2-search__field:focus {
            border-color: #1B4DFF !important;
        }
        .select2-results__option {
            color: #FAFAF8 !important;
            padding: 0.5rem 0.875rem !important;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #1A1A18 !important;
            color: #FAFAF8 !important;
        }
        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: #1B4DFF !important;
            color: #ffffff !important;
        }
        .select2-container--default .select2-results__option--disabled {
            color: #8E8E88 !important;
            opacity: 0.5;
        }

        select {
            -webkit-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238E8E88' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.875rem center;
            background-size: 0.875rem;
        }
        
        body.splash-on { overflow: hidden; }

        #splash {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            cursor: pointer;
            outline: none;
            background:
                radial-gradient(600px circle at 50% 46%, rgba(250, 250, 248, 0.055), transparent 70%),
                #0E0E0C;
            transition: opacity .4s ease, filter .4s ease, transform .4s cubic-bezier(.22, 1, .36, 1);
        }

        #splash.leaving {
            opacity: 0;
            filter: blur(6px);
            transform: scale(1.02);
            pointer-events: none;
        }

        .sp-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
            width: 100%;
            text-align: center;
        }

        .sp-cross { width: 40px; height: 40px; color: #E63946; overflow: visible; }
        .sp-cross path {
            fill: none; stroke: currentColor; stroke-width: 5; stroke-linecap: round;
            stroke-dasharray: 100; stroke-dashoffset: 0;
            animation: spDraw 1s cubic-bezier(.22, 1, .36, 1) both;
        }
        .sp-cross path:nth-child(2) { animation-delay: .25s; }

        .sp-title {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: clamp(40px, 9vw, 92px);
            line-height: 1.05;
            letter-spacing: -0.025em;
            color: #FAFAF8;
        }

        .sp-title span {
            display: inline-block;
            animation: spLetter .8s cubic-bezier(.22, 1, .36, 1) both;
            animation-delay: calc(.55s + var(--i) * 0.055s);
        }

        .sp-ecg { width: min(900px, 92vw); height: auto; overflow: visible; margin-top: 6px; }
        .sp-ecg path { fill: none; stroke-linejoin: round; stroke-linecap: round; }
        .sp-ecg .base {
            stroke: #FFB703; stroke-width: 1.6; opacity: .55;
            stroke-dasharray: 100; stroke-dashoffset: 0;
            animation: spDraw 2s cubic-bezier(.45, .05, .35, 1) .3s both;
        }
        .sp-ecg .scan {
            stroke: #FFD166; stroke-width: 2.4;
            stroke-dasharray: 7 93; stroke-dashoffset: 0;
            filter: drop-shadow(0 0 6px rgba(255, 183, 3, .9));
            opacity: 0;
            animation: spScan 2.6s linear 2.3s infinite, spScanIn .3s ease 2.3s forwards;
        }

        .sp-sub {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: #8E8E88;
            animation: spFade .8s ease 1.6s both;
        }

        .sp-hint {
            margin-top: 14px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            letter-spacing: .12em;
            color: #FAFAF8;
            animation: spFade .8s ease 2.3s both, spBlink 2.4s ease-in-out 3.1s infinite;
        }

        @keyframes spDraw   { from { stroke-dashoffset: 100; } }
        @keyframes spScan   { from { stroke-dashoffset: 0; } to { stroke-dashoffset: -100; } }
        @keyframes spScanIn { to { opacity: 1; } }
        @keyframes spLetter { from { opacity: 0; transform: translateY(.4em); filter: blur(10px); } }
        @keyframes spFade   { from { opacity: 0; transform: translateY(6px); } }
        @keyframes spBlink  { 50% { opacity: .35; } }

        .login-wrap { transition: opacity .45s ease .06s, transform .45s cubic-bezier(.22, 1, .36, 1) .06s; }
        body.splash-on .login-wrap { opacity: 0; transform: translateY(10px); }

        body.logging-in .login-wrap { opacity: 0; transform: translateY(-8px) scale(.985); transition-delay: 0s; transition-duration: .35s; }
        #med-bg { transition: opacity .35s ease; }
        body.logging-in #med-bg { opacity: 0; }

        #med-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .med-glow {
            position: absolute;
            width: 46vmax; height: 46vmax;
            border-radius: 50%;
            filter: blur(70px);
            animation: medBreathe 9s ease-in-out infinite;
        }
        .med-glow.g1 { top: -18vmax; left: -14vmax; background: radial-gradient(circle, rgba(142, 142, 136, .16), transparent 70%); }

        .med-plus {
            position: absolute;
            left: var(--x);
            bottom: -48px;
            width: var(--s);
            height: var(--s);
            opacity: 0;
            animation: medFloat var(--t) linear infinite;
            animation-delay: var(--d);
        }
        .med-plus::before, .med-plus::after {
            content: "";
            position: absolute;
            background: rgba(142, 142, 136, .5);
            border-radius: 2px;
        }
        .med-plus::before { left: 36%; right: 36%; top: 0; bottom: 0; }
        .med-plus::after  { top: 36%; bottom: 36%; left: 0; right: 0; }
        .med-plus.blue::before, .med-plus.blue::after { background: rgba(51, 98, 255, .4); }


        @keyframes medBreathe { 0%, 100% { transform: scale(1); opacity: .8; } 50% { transform: scale(1.12); opacity: 1; } }
        @keyframes medFloat   { 0% { transform: translateY(0) rotate(0deg); opacity: 0; }
                                10% { opacity: 1; } 85% { opacity: 1; }
                                100% { transform: translateY(-112vh) rotate(90deg); opacity: 0; } }

        .login-wrap { position: relative; z-index: 10; }

        @media (prefers-reduced-motion: reduce) {
            #med-bg *, #splash *, .login-wrap { animation: none !important; transition: none !important; }
            .med-plus { opacity: .5; bottom: auto; top: var(--y, 50%); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-6 py-12<?= $showSplash ? ' splash-on' : '' ?>">
    <noscript><style>#splash { display: none !important; } body.splash-on .login-wrap { opacity: 1 !important; transform: none !important; }</style></noscript>
    <div id="med-bg" aria-hidden="true">
        <div class="med-glow g1"></div>
        <?php
        $pluses = [
            [ 5, 22, 26,  0,  ""],     [11, 14, 32, -9,  "blue"], [ 18, 30, 38, -20, ""],
            [27, 12, 30, -4,  ""],     [73, 16, 34, -14, "blue"], [ 82, 28, 28, -2,  ""],
            [90, 14, 36, -23, ""],     [95, 20, 30, -11, "blue"], [ 46, 10, 40, -30, ""],
            [58, 12, 33, -17, ""],
        ];
        foreach ($pluses as $i => $p): ?>
        <span class="med-plus <?= $p[4] ?>" style="--x:<?= $p[0] ?>%;--s:<?= $p[1] ?>px;--t:<?= $p[2] ?>s;--d:<?= $p[3] ?>s;--y:<?= 12 + $i * 8 ?>%"></span>
        <?php endforeach; ?>
    </div>

    <?php if ($showSplash): ?>
    <div id="splash" role="button" tabindex="0" aria-label="Arunika Waluya. Klik untuk masuk ke halaman login">
        <div class="sp-inner">
            <svg class="sp-cross" viewBox="0 0 48 48" aria-hidden="true">
                <path d="M24 6v36" pathLength="100"/>
                <path d="M6 24h36" pathLength="100"/>
            </svg>
            <p class="sp-title" aria-hidden="true"><span style="--i:0">A</span><span style="--i:1">r</span><span style="--i:2">u</span><span style="--i:3">n</span><span style="--i:4">i</span><span style="--i:5">k</span><span style="--i:6">a</span><span style="--i:7">&nbsp;</span><span style="--i:8">W</span><span style="--i:9">a</span><span style="--i:10">l</span><span style="--i:11">u</span><span style="--i:12">y</span><span style="--i:13">a</span></p>
            <svg class="sp-ecg" viewBox="0 0 1000 100" aria-hidden="true">
                <path class="base" pathLength="100" d="M0 50 H330 L350 50 L362 38 L374 50 H410 L424 56 L440 8 L458 92 L472 40 L482 50 H540 L556 50 L574 30 L592 50 H1000"/>
                <path class="scan" pathLength="100" d="M0 50 H330 L350 50 L362 38 L374 50 H410 L424 56 L440 8 L458 92 L472 40 L482 50 H540 L556 50 L574 30 L592 50 H1000"/>
            </svg>
            <p class="sp-sub">Instalasi Gawat Darurat</p>
            <p class="sp-hint">Klik untuk masuk</p>
        </div>
    </div>
    <?php endif; ?>
    <div class="login-wrap w-full max-w-sm flex flex-col gap-6">
        <div class="flex flex-col gap-2">
            <span class="font-mono text-[10px] uppercase tracking-[0.3em] text-editorial-muted">Arunika Waluya · IGD</span>
            <h1 class="font-editorial-heading text-3xl font-semibold tracking-tight text-editorial-text">Masuk ke Sistem</h1>
            <p class="text-xs leading-relaxed text-editorial-muted">Identitas dokter dan password diperlukan untuk membuka telemetri dan antrean pasien.</p>
        </div>

        <form method="post" class="border border-editorial-border bg-editorial-surface rounded-sm p-5 flex flex-col gap-6">
            <?php if ($error !== ""): ?>
            <div class="border border-editorial-red/30 bg-editorial-red/10 text-editorial-red font-mono text-[11px] px-3 py-2.5 rounded-sm">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-mono text-[11px] uppercase tracking-wider text-editorial-muted">Nama Dokter</label>
                <select id="name" name="name" required class="w-full bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text text-sm px-3.5 py-2.5 pr-10 outline-none rounded-sm font-sans transition-colors">
                    <option value="" disabled selected>Pilih dokter</option>
                    <?php foreach ($accounts as $account): ?>
                    <option value="<?= htmlspecialchars($account['name']) ?>"><?= htmlspecialchars($account['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-mono text-[11px] uppercase tracking-wider text-editorial-muted">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••" class="w-full bg-editorial-bg border border-editorial-border focus:border-editorial-accent text-editorial-text font-mono text-sm px-3.5 py-2.5 outline-none rounded-sm transition-colors placeholder:text-editorial-muted/40">
            </div>

            <button type="submit" class="w-full h-11 bg-editorial-accent hover:bg-editorial-accentHover text-white font-mono text-xs font-semibold uppercase tracking-wider rounded-sm transition-colors">
                Masuk
            </button>
        </form>

        <p class="font-mono text-[10px] text-editorial-muted text-center">Sesi aktif tersimpan di browser selama halaman terbuka.</p>
    </div>

    <script>
        $(document).ready(function() {
            $('#name').select2({
                placeholder: "Pilih dokter",
                width: "100%"
            });
        });

        (function () {
            var splash = document.getElementById("splash");
            if (!splash) { return; }
            var done = false;

            function enter() {
                if (done) { return; }
                done = true;
                splash.classList.add("leaving");             
                document.body.classList.remove("splash-on"); 
                setTimeout(function () { splash.remove(); }, 450);
            }

            splash.addEventListener("click", enter);
            splash.addEventListener("keydown", function (e) {
                if (e.key === "Enter" || e.key === " " || e.key === "Escape") {
                    e.preventDefault();
                    enter();
                }
            });
            splash.focus({ preventScroll: true });
        })();

        (function () {
            var form = document.querySelector("form");
            if (!form) { return; }

            try { sessionStorage.removeItem("aw_enter"); } catch (e) {}

            var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            var sending = false;

            form.addEventListener("submit", function (e) {
                if (sending || reduce) { return; }
                e.preventDefault();
                sending = true;
                try { sessionStorage.setItem("aw_enter", String(Date.now())); } catch (err) {}
                document.body.classList.add("logging-in");
                setTimeout(function () { form.submit(); }, 330);
            });

            window.addEventListener("pageshow", function () {
                sending = false;
                document.body.classList.remove("logging-in");
            });
        })();
    </script>
</body>
</html>
