let currentPage = 1;
let currentKeywords = [];
const perPage = 4;

function renderPatient(page = 1) {
    currentPage = page;

    fetch(`src/controllers/priority-controller.php?all=1`)
    .then(response => response.json()) 
    .then(res => {
        const container = document.getElementById("patientStream");
        const paginationContainer = document.getElementById("paginationControls");
        
        container.innerHTML = ""; 
        paginationContainer.innerHTML = "";

        let data = res.data;

        if (currentKeywords.length > 0 && currentKeywords[0] != "") {
            data = data.filter(p => {
                const text = `
                    ${p.name || ''}
                    ${p.main_symptom || ''}
                    ${p.triage_category || ''}
                `.toLowerCase();

                return currentKeywords.every(keyword => text.includes(keyword.toLowerCase()));
            })
        }

        const totalPages = Math.ceil(data.length / perPage);
        if (page > totalPages) {
            page = totalPages || 1;
            currentPage = page;
        }
        const pageData = data.slice((page - 1) * perPage, page * perPage);

        if(pageData.length === 0) {
            container.innerHTML = '<div class="text-center text-editorial-muted font-mono text-xs py-4">Belum ada antrean.</div>';
            return;
        }

        pageData.forEach(patient => {
            let border_l = "", border_k = "", text_k = "", text = "";
            let spo2_style = "text-editorial-text font-medium";

            switch (patient.triage_category) {
                case "Red":
                    border_l = "border-l-editorial-red";
                    border_k = "border-editorial-red/20 bg-editorial-red/10";
                    text_k = "text-editorial-red";
                    text = "K1 — MERAH";
                    spo2_style = "text-editorial-red font-bold";
                    break;
                case "Yellow":
                    border_l = "border-l-yellow-500";
                    border_k = "border-yellow-500/20 bg-yellow-500/10";
                    text_k = "text-yellow-500";
                    text = "K2 — KUNING";
                    break;
                case "Green":
                    border_l = "border-l-green-500";
                    border_k = "border-green-500/20 bg-green-500/10";
                    text_k = "text-green-500";
                    text = "K3 — HIJAU";
                    break;
                case "Black":
                    border_l = "border-l-editorial-border";
                    border_k = "border-editorial-border bg-editorial-elevated";
                    text_k = "text-editorial-muted";
                    text = "K4 — HITAM";
                    break;
            }

            const name = escapeHtml(patient.name);
            const age  = escapeHtml(patient.age);
            const ms   = escapeHtml(patient.main_symptom);
            const sy   = escapeHtml(patient.systolic_bp);
            const ds   = escapeHtml(patient.diastolic_bp);
            const sp   = escapeHtml(patient.spo2);
            const id   = escapeHtml(patient.id_patient);

            const card = `
            <div class="p-4 bg-editorial-bg border-l-2 ${border_l} border-t border-r border-b border-editorial-border rounded-sm flex flex-col xl:flex-row xl:items-center justify-between gap-4 transition-all hover:border-r-editorial-muted/40">
                <div class="flex flex-col gap-1.5 ">
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-0.5 ${border_k} ${text_k} font-mono text-[10px] font-bold border rounded-sm">
                            ${text}
                        </span>
                        <h3 class="font-editorial-heading font-semibold text-lg text-editorial-text">
                            ${name} <span class="text-xs text-editorial-muted font-normal">(${age} Th)</span>
                        </h3>
                    </div>
                    <p class="text-xs text-editorial-muted font-sans line-clamp-2 w-full">
                        ${ms}
                    </p>
                </div>

                <div class="flex flex-wrap xl:flex-nowrap items-center justify-between xl:justify-end gap-4 sm:gap-5 font-mono text-xs border-t xl:border-t-0 border-editorial-border/60 pt-3 xl:pt-0">
                    <div class="text-right">
                        <span class="text-[10px] text-editorial-muted block uppercase">Tensi</span>
                        <span class="text-editorial-text font-medium">${sy}/${ds}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-editorial-muted block uppercase">SpO₂</span>
                        <span class="${spo2_style}">${sp}%</span>
                    </div>
                    <button onclick='selectPatient(${JSON.stringify(patient)})' class="px-3 py-1.5 bg-editorial-elevated hover:bg-editorial-border text-editorial-text text-[11px] font-mono border border-editorial-border rounded-sm transition-colors ml-2 shrink-0">
                        MONITOR
                    </button>
                    <button onclick='showDetail(${id})' class="px-3 py-1.5 bg-editorial-elevated hover:bg-editorial-border text-editorial-text text-[11px] font-mono border border-editorial-border rounded-sm transition-colors ml-2 shrink-0">
                        DETAIL
                    </button>
                </div>
            </div>
            `;

            container.innerHTML += card;
        });

        if(totalPages > 1) {
            let btnHtml = `
                <button onclick="renderPatient(${page - 1})" ${page <= 1 ? 'disabled' : ''} class="px-3 py-1 bg-editorial-surface border border-editorial-border text-editorial-text text-xs font-mono rounded-sm disabled:opacity-50 hover:bg-editorial-elevated transition-colors">PREV</button>
                <span class="text-xs font-mono text-editorial-muted">Halaman ${page} dari ${totalPages}</span>
                <button onclick="renderPatient(${page + 1})" ${page >= totalPages ? 'disabled' : ''} class="px-3 py-1 bg-editorial-surface border border-editorial-border text-editorial-text text-xs font-mono rounded-sm disabled:opacity-50 hover:bg-editorial-elevated transition-colors">NEXT</button>
            `;
            paginationContainer.innerHTML = btnHtml;
        }
    }).catch(err => console.error("error - fetching queue_renderPatienr: ", err));
}

document.addEventListener("DOMContentLoaded", () => {

    renderPatient(1);

    const searchInput = document.getElementById("searchPatient");
    const clearInput  = document.getElementById("clearSearch");

    if(searchInput) {
        searchInput.addEventListener("input", (e) => {
            currentKeywords = e.target.value.toLowerCase().trim().split(/\s+/);
            renderPatient(1);
        });
    }

    if (clearInput) {
        clearInput.addEventListener("click", (e) => {
            if (searchInput) { 
                searchInput.value = "";
                searchInput.focus();
                currentKeywords = [];
                renderPatient(1);
            }
        });
    }

    setInterval(() => renderPatient(currentPage), 5000); 
});

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}