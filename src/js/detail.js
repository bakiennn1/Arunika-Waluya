let main = document.getElementById("main");
let adds = document.getElementById("addSection");
let logs  = document.getElementById("logSection");
let id = 0;
let detailData = null;
let detailLogs = [];
let detailName = "";

function setTextIfChanged(elId, value) {
    const el = document.getElementById(elId);
    const v = value ?? "";
    if (el && el.innerText !== v) el.innerText = v;
}

function showDetail(idPatient) {
    fetch(`src/controllers/detail-controller.php?id=${idPatient}`)
    .then(response => response.json())
    .then(res => {
        const data  = res.main_data;
        const logss = res.log_data;
        const name  = res.name;

        id = idPatient;
        detailData = data;
        detailLogs = logss;
        detailName = name;

        document.getElementById("detailStatus").value = data.status || "Waiting";
        console.log(id)

        main.classList.add("hidden");
        adds.classList.remove("hidden");
        logs.classList.remove("hidden");
        
        document.getElementById("detailMainSymptom").innerText = data.main_symptom;
        document.getElementById("detailComorbidities").innerText = data.comorbidities;
        document.getElementById("detailAiPrediction").innerText = data.ai_prediction;
        document.getElementById("detailFirstAid").innerText = data.first_aid_recommendation;
        document.getElementById("logTableBody").innerHTML = "";

        logss.forEach(l => {
            let bg = "";
            let br = "";
            let tx = "";
            let ps = "";

            if (data.triage_category == "Red") {
                bg = "bg-editorial-red/10"
                br = "border-editorial-red/20";
                tx = "text-editorial-red";
                ps = "Kritis";
            } else if (data.triage_category == "Yellow") {
                bg = "bg-editorial-yellow/10";
                br = "border-editorial-yellow/20";
                tx = "text-editorial-yellow";
                ps = "Perlu Penanganan";
            } else if (data.triage_category == "Green") {
                bg = "bg-editorial-green/10";
                br = "border-editorial-green/20";
                tx = "text-editorial-green";
                ps = "Baik";
            } else if (data.triage_category == "Black") {
                bg = "border-l-editorial-border";
                br = "border-editorial-border bg-editorial-elevated";
                tx = "text-editorial-muted";
                ps = "Wafat";
            }

            const cardLog = `
            <tr class="hover:bg-editorial-surface/80 transition-colors">
                <td class="py-3.5 px-4 font-mono text-editorial-muted whitespace-nowrap">
                    ${l.time}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 ${bg} border ${br} ${tx} font-mono text-[10px] font-bold uppercase">
                        ${ps}
                    </span>
                </td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.temperature}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-red font-bold text-right whitespace-nowrap">${l.spo2}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.systolic_bp}/${l.diastolic_bp}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.heart_rate}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.respiratory_rate} x/mnt</td>
            </tr>`;

            document.getElementById("logTableBody").innerHTML += cardLog;
        });

        if (currentPatient != data.id_patient) {
            selectPatient(data);
        }

    }).catch(err => console.error("error - fetching queue_showDetail:", err));
}   

document.getElementById("closeAdditionalData").addEventListener("click", (e) => {
    main.classList.remove("hidden");
    adds.classList.add("hidden");
    logs.classList.add("hidden");
    currentVitals = null;
    currentPatient = null;
    clearCharts();
})

async function openEdit() {
    if (!detailData) return;

    const konfirmasi = await Swal.fire({
        title: "Ubah data pasien?",
        text: "Kamu akan mengedit data pasien ini.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#1B4DFF",
        cancelButtonColor: "#262624",
        confirmButtonText: "Ya, ubah",
        cancelButtonText: "Batal",
    });
    if (!konfirmasi.isConfirmed) return;

    try {
        const res = await fetch(`src/controllers/detail-controller.php?id=${detailData.id_patient}`);
        const json = await res.json();
        if (json.main_data) latest = json.main_data;
    } catch (err) {
        console.error("gagal ambil data terbaru untuk form ubah:", err);
    }
    detailData = latest;

    const live = (currentVitals && currentVitals.idPatient == latest.id_patient) ? currentVitals : latest;

    const setVal = (elId, v) => { document.getElementById(elId).value = v ?? ""; };

    setVal("editId", latest.id_patient);
    setVal("editName", latest.name);
    setVal("editAge", latest.age);
    setVal("editGender", latest.id_gender);
    setVal("editSymptom", latest.main_symptom);
    setVal("editComorbid", latest.comorbidities);
    setVal("editTemp", live.temperature != null ? Number(live.temperature).toFixed(1) : "");
    setVal("editSpo2", live.spo2);
    setVal("editSys", live.systolic_bp);
    setVal("editDia", live.diastolic_bp);
    setVal("editHr", live.heart_rate);
    setVal("editRr", live.respiratory_rate);

    const modal = document.getElementById("editModal");
    const content = document.getElementById("editModalContent");

    modal.classList.remove("hidden");
    setTimeout(() => {
        modal.classList.remove("opacity-0");
        content.classList.remove("scale-95");
        content.classList.add("scale-100");
    }, 10);
}

function closeEdit() {
    const modal = document.getElementById("editModal");
    const content = document.getElementById("editModalContent");

    modal.classList.add("opacity-0");
    content.classList.remove("scale-100");
    content.classList.add("scale-95");

    setTimeout(() => modal.classList.add("hidden"), 300);
}

document.getElementById("btnCloseEditModal").addEventListener("click", closeEdit);

document.getElementById("editModal").addEventListener("click", (e) => {
    if (e.target === document.getElementById("editModal")) {
        closeEdit();
    }
});

document.getElementById("editForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const payload = {
        patient_id: parseInt(document.getElementById("editId").value, 10),
        name: document.getElementById("editName").value.trim(),
        age: parseInt(document.getElementById("editAge").value, 10),
        gender: parseInt(document.getElementById("editGender").value, 10),
        main_symptom: document.getElementById("editSymptom").value.trim(),
        comorbidities: document.getElementById("editComorbid").value.trim(),
        temperature: parseFloat(document.getElementById("editTemp").value),
        spo2: parseInt(document.getElementById("editSpo2").value, 10),
        systolic_bp: parseInt(document.getElementById("editSys").value, 10),
        diastolic_bp: parseInt(document.getElementById("editDia").value, 10),
        heart_rate: parseInt(document.getElementById("editHr").value, 10),
        respiratory_rate: parseInt(document.getElementById("editRr").value, 10),
    };

    const submitBtn = document.querySelector("#editForm button[type=submit]");
    if (submitBtn) submitBtn.disabled = true;

    try {
        const response = await fetch("src/controllers/edit-controller.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload),
        });

        const result = await response.json();

        if (result.status === "berhasil") {
            await Swal.fire({
                title: "Berhasil",
                text: result.pesan,
                icon: "success",
                confirmButtonText: "OK",
            });

            closeEdit();
            applyPatientUpdate(payload);
            showDetail(detailData.id_patient);
            renderPatient(currentPage);
        } else {
            Swal.fire({
                title: "Gagal",
                text: result.pesan,
                icon: "error",
                confirmButtonText: "OK",
            });
        }
    } catch (error) {
        Swal.fire({
            title: "Gagal",
            text: "Tidak dapat terhubung ke server.",
            icon: "error",
            confirmButtonText: "OK",
        });
    } finally {
        if (submitBtn) submitBtn.disabled = false;
    }
});

function deletePatient() {
    if (!detailData) return;

    Swal.fire({
        title: "Yakin ingin menghapus?",
        text: "Seluruh data dan riwayat pasien akan dihapus permanen.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#E63946",
        cancelButtonColor: "#262624",
        confirmButtonText: "Ya, hapus",
        cancelButtonText: "Batal",
    }).then((result) => {
        if (!result.isConfirmed) return;

        fetch("src/controllers/delete-controller.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ patient_id: detailData.id_patient }),
        })
        .then(response => response.json())
        .then((result) => {
            if (result.status === "berhasil") {
                Swal.fire({
                    title: "Terhapus",
                    text: result.pesan,
                    icon: "success",
                    confirmButtonText: "OK",
                }).then(() => {
                    document.getElementById("closeAdditionalData").click();
                    renderPatient(currentPage);
                });
            } else {
                Swal.fire({
                    title: "Gagal",
                    text: result.pesan,
                    icon: "error",
                    confirmButtonText: "OK",
                });
            }
        })
        .catch(() => {
            Swal.fire({
                title: "Gagal",
                text: "Tidak dapat terhubung ke server.",
                icon: "error",
                confirmButtonText: "OK",
            });
        });
    });
}

document.getElementById("detailStatus").addEventListener("change", (e) => {
    if (!detailData) return;

    fetch("src/controllers/status-controller.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ patient_id: detailData.id_patient, status: e.target.value }),
    })
    .then(response => response.json())
    .then((result) => {
        if (result.status === "berhasil") {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "success",
                title: "Status diperbarui",
                timer: 1800,
                showConfirmButton: false,
            });
        } else {
            Swal.fire({ title: "Gagal", text: result.pesan, icon: "error", confirmButtonText: "OK" });
        }
    })
    .catch(() => {
        Swal.fire({ title: "Gagal", text: "Tidak dapat terhubung ke server.", icon: "error", confirmButtonText: "OK" });
    });
});

function exportDetail() {
    if (!detailData) return;

    const d = detailData;
    const logRows = detailLogs.map(l => `
        <tr>
            <td>${l.time}</td>
            <td>${l.temperature}</td>
            <td>${l.spo2}</td>
            <td>${l.systolic_bp}/${l.diastolic_bp}</td>
            <td>${l.heart_rate}</td>
            <td>${l.respiratory_rate}</td>
            <td>${l.triage_category}</td>
        </tr>`).join("");

    const content = `
    <div style="font-family: 'Segoe UI', Arial, sans-serif; color: #111; padding: 16px;">
        <style>
            h1 { font-size: 20px; margin: 0; }
            .sub { color: #555; font-size: 12px; margin-top: 4px; }
            .head { border-bottom: 2px solid #111; padding-bottom: 12px; margin-bottom: 20px; }
            h2 { font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 8px; }
            table { width: 100%; border-collapse: collapse; font-size: 12px; }
            th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
            th { background: #eee; }
            .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; font-size: 13px; }
            .sign { display: flex; justify-content: flex-end; margin-top: 48px; font-size: 12px; }
            .sign div { text-align: center; width: 200px; }
            .sign .line { border-top: 1px solid #111; margin-top: 40px; padding-top: 6px; }
        </style>

        <div class="head">
            <h1>ARUNIKA WALUYA &mdash; Instalasi Gawat Darurat</h1>
            <div class="sub">Ringkasan Data Pasien &amp; Riwayat Tanda-Tanda Vital</div>
        </div>

        <h2>Identitas Pasien</h2>
        <div class="grid">
            <div>Nama: <strong>${d.name}</strong></div>
            <div>Usia: <strong>${d.age} tahun</strong></div>
            <div>Jenis Kelamin: <strong>${d.id_gender == 2 ? "Perempuan" : "Laki-laki"}</strong></div>
            <div>Status: <strong>${d.status || "Waiting"}</strong></div>
            <div>Triase: <strong>${d.triage_category || "-"}</strong></div>
        </div>

        <h2>Keluhan &amp; Riwayat</h2>
        <div class="grid">
            <div>Keluhan Utama: ${d.main_symptom || "-"}</div>
            <div>Komorbid: ${d.comorbidities || "-"}</div>
        </div>

        <h2>Riwayat Tanda-Tanda Vital</h2>
        <table>
            <thead>
                <tr><th>Waktu</th><th>Suhu</th><th>SpO2</th><th>Tensi</th><th>Nadi</th><th>Napas</th><th>Triase</th></tr>
            </thead>
            <tbody>${logRows || '<tr><td colspan="7">Belum ada data</td></tr>'}</tbody>
        </table>

        <div class="sign">
            <div>Dokter Pemeriksa<div class="line">( dr. ${detailName} )</div></div>
        </div>
    </div>`;

    const opt = {
        margin:       10,
        filename:     `Ringkasan_Pasien_${d.name.replace(/\s+/g, '_')}.pdf`,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(content).save();
}

setInterval(() => {
    if (!id || logs.classList.contains("hidden")) return;

    fetch(`src/controllers/detail-controller.php?id=${id}`)
    .then(response => response.json())
    .then(res => {
        const data = res.main_data;
        const logss = res.log_data;
        if (!data) return;

        detailData = data;
        detailLogs = logss;

        console.log(logs);

        setTextIfChanged("detailMainSymptom", data.main_symptom);
        setTextIfChanged("detailComorbidities", data.comorbidities);
        setTextIfChanged("detailAiPrediction", data.ai_prediction);
        setTextIfChanged("detailFirstAid", data.first_aid_recommendation);

        document.getElementById("logTableBody").innerHTML = logss.map(l => {
            let bg = "";
            let br = "";
            let tx = "";
            let ps = "";

            if (l.triage_category == "Red") {
                bg = "bg-editorial-red/10;"
                br = "border-editorial-red/20"
                tx = "text-editorial-red"
                ps = "Kritis"
            } else if (l.triage_category == "Yellow") {
                bg = "bg-editorial-yellow/10;"
                br = "border-editorial-yellow/20";
                tx = "text-editorial-yellow"
                ps = "Perlu Penanganan"
            } else if (l.triage_category == "Green") {
                bg = "bg-editorial-green/10;"
                br = "border-editorial-green/20";
                tx = "text-editorial-green"
                ps = "Baik"
            } else if (l.triage_category == "Black") {
                bg = "border-l-editorial-border";
                br = "border-editorial-border bg-editorial-elevated";
                tx = "text-editorial-muted";
                ps = "Wafat"
            }

            return `
            <tr class="hover:bg-editorial-surface/80 transition-colors">
                <td class="py-3.5 px-4 font-mono text-editorial-muted whitespace-nowrap">
                    ${l.time}
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 ${bg} border ${br} ${tx} font-mono text-[10px] font-bold uppercase rounded-sm">
                        ${ps}
                    </span>
                </td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.temperature}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-red font-bold text-right whitespace-nowrap">${l.spo2}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.systolic_bp}/${l.diastolic_bp}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.heart_rate}</td>
                <td class="py-3.5 px-4 font-mono text-editorial-text text-right whitespace-nowrap">${l.respiratory_rate} x/mnt</td>
            </tr>`;
        }).join("");
    }).catch(err => console.error("error - fetching log pasien:", err));
}, 1000);