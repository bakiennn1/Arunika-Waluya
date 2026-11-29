<?php
require "infra/auth.php";
auth_require();
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arunika Waluya</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                    if (!data.logged_in) {
                        window.location.replace("login.php");
                    }
                });
        });
    </script>

    <script>
        (function () {
            var fetchAsli = window.fetch;

            window.fetch = function () {
                return fetchAsli.apply(this, arguments).then(function (response) {
                    if (response.status === 401) {
                        window.location.replace("login.php");
                        return Promise.reject(new Error("sesi berakhir"));
                    }

                    return response;
                });
            };
        })();
    </script>

    <style>
        body {
            background-color: #0E0E0C;
            color: #FAFAF8;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        html.light body {
            background-color: #FAFAF8;
            color: #0E0E0C;
        }

        html.light .bg-editorial-bg {
            background-color: #FAFAF8;
        }

        html.light .bg-editorial-surface {
            background-color: #FFFFFF;
        }

        html.light .bg-editorial-elevated {
            background-color: #F2F2EE;
        }

        html.light .border-editorial-border {
            border-color: #E2E2DC;
        }

        html.light .text-editorial-text {
            color: #0E0E0C;
        }

        html.light .text-editorial-muted {
            color: #666660;
        }

        .font-editorial-heading {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.02em;
        }

        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-track {
            background: #0E0E0C;
        }
        html.light ::-webkit-scrollbar-track {
            background: #FAFAF8;
        }
        ::-webkit-scrollbar-thumb {
            background: #262624;
            border-radius: 2px;
        }
        html.light ::-webkit-scrollbar-thumb {
            background: #D4D4CE;
        }
    </style>
    <style>
        html.aw-enter::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: #0E0E0C;
            pointer-events: none;
            animation: awVeil .8s cubic-bezier(.22, 1, .36, 1) .08s both;
        }
        @keyframes awVeil { to { opacity: 0; visibility: hidden; } }
        @media (prefers-reduced-motion: reduce) { html.aw-enter::before { display: none; } }
    </style>
    <script>
        (function () {
            try {
                var t = parseInt(sessionStorage.getItem("aw_enter"), 10);
                sessionStorage.removeItem("aw_enter");
                if (t && Date.now() - t < 15000) {
                    document.documentElement.classList.add("aw-enter");
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <?php
        include "src/views/layouts/header.php";
        include "src/views/layouts/subnav.php";
        // include "src/views/layouts/menu.php";
        include "src/views/layouts/content.php";
        include "src/views/layouts/footer.php";
    ?>
</body>
</html>

