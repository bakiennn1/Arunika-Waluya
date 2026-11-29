let chart1 = null;
let chart2 = null;
let currentVitals = null;
let simulationInterval = null;
let activeSimulationType = null;
let currentPatient = null;

function initCharts() {
    const canvas1 = document.getElementById('chartVital1');
    const canvas2 = document.getElementById('chartVital2');

    if (!canvas1 || !canvas2) return false;
    if (typeof Chart === 'undefined') {
        console.warn("Library Chart.js belum dimuat!");
        return false;
    }

    const legendSpacing = {
    id: 'legendSpacing',
        beforeInit(chart) {
            const originalFit = chart.legend.fit;
            chart.legend.fit = function fit() {
                originalFit.bind(chart.legend)();
                this.height += 30;  
            };
        }
    };

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        animation: { duration: 300, easing: 'easeOutQuad' },
        layout: {
            padding: { top: 8, right: 8, left: 4 }  
        },
        datasets: {
            line: { clip: false }                   
        },
        plugins: {
            legend: {
                labels: {
                    color: '#9ca3af',
                    font: { family: 'monospace', size: 9 },
                    boxWidth: 10,
                    padding: 12
                }
            }
        },
        scales: {
            x: { display: false, offset: false },  
            y: { ticks: { color: '#6b7280', font: { size: 9 } }, grid: { color: 'rgba(255,255,255,0.05)' } }
        }
    };

    if (!chart1) {
        chart1 = new Chart(canvas1.getContext('2d'), {
            type: 'line',
            plugins: [legendSpacing],
            data: {
                labels: [],
                datasets: [
                    { label: 'SpO2 (%)', data: [], borderColor: '#ef4444', borderWidth: 2, tension: 0.4, pointRadius: 3 },
                    { label: 'Nadi (BPM)', data: [], borderColor: '#22c55e', borderWidth: 2, tension: 0.4, pointRadius: 3 }
                ]
            },
            options: { ...commonOptions, scales: { ...commonOptions.scales, y: { ...commonOptions.scales.y, min: 0, max: 200 } } }
        });
    }

    if (!chart2) {
        chart2 = new Chart(canvas2.getContext('2d'), {
            type: 'line',
            plugins: [legendSpacing],
            data: {
                labels: [],
                datasets: [
                    { label: 'Sistolik', data: [], borderColor: '#eab308', borderDash: [5, 5], borderWidth: 1.5, tension: 0.4, pointRadius: 3 },
                    { label: 'Diastolik', data: [], borderColor: '#a855f7', borderDash: [5, 5], borderWidth: 1.5, tension: 0.4, pointRadius: 3 },
                    { label: 'Suhu (°C)', data: [], borderColor: '#3b82f6', borderWidth: 2, tension: 0.4, pointRadius: 3 }
                ]
            },
            options: { ...commonOptions, scales: { ...commonOptions.scales, y: { ...commonOptions.scales.y, min: 0, max: 200 } } }
        });
    }

    return true;
}

document.addEventListener("DOMContentLoaded", function() {
    initCharts();
});

function updateDisplayAndChart(vitals, labelPoint = "Now") {
    document.getElementById("monitorTemp").innerText = vitals.temperature.toFixed(1) + " °C";
    document.getElementById("monitorSpo2").innerText = vitals.spo2 + " %";
    document.getElementById("monitorBp").innerText = vitals.systolic_bp + "/" + vitals.diastolic_bp;
    document.getElementById("monitorHrRr").innerText = vitals.heart_rate + " / " + vitals.respiratory_rate;

    if (!initCharts()) return;

    if (chart1.data.labels.length >= 10) {
        chart1.data.labels.shift();
        chart1.data.datasets.forEach(ds => ds.data.shift());
        
        chart2.data.labels.shift();
        chart2.data.datasets.forEach(ds => ds.data.shift());
    }

    chart1.data.labels.push(labelPoint);
    chart1.data.datasets[0].data.push(vitals.spo2);
    chart1.data.datasets[1].data.push(vitals.heart_rate);
    chart1.update();

    chart2.data.labels.push(labelPoint);
    chart2.data.datasets[0].data.push(vitals.systolic_bp);
    chart2.data.datasets[1].data.push(vitals.diastolic_bp);
    chart2.data.datasets[2].data.push(vitals.temperature);
    chart2.update();
}

function resetButtonsUI() {
    const btnCritical = document.getElementById("btnCritical");
    const btnImproving = document.getElementById("btnImproving");
    const btnWafat     = document.getElementById("btnWafat");
    const btnDarurat   = document.getElementById("btnDarurat");

    if (btnCritical) {
        btnCritical.innerText = "Kritis";
        btnCritical.className = "px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer";
    }
    if (btnImproving) {
        btnImproving.innerText = "Membaik";
        btnImproving.className = "px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer";
    }
    if (btnDarurat) {
        btnDarurat.innerText = "Darurat";
        btnDarurat.className = "px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer";
    }
    if (btnWafat) {
        btnWafat.innerText = "Wafat";
        btnWafat.className = "px-3 py-1.5 bg-black hover:bg-black border-editorial-muted/40 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer";
    }
}

function stopSimulation() {
    if (simulationInterval) {
        clearInterval(simulationInterval);
        simulationInterval = null;
    }
    activeSimulationType = null;
    resetButtonsUI();
}

window.selectPatient = function(patientData) {
    currentPatient = patientData.id_patient

    stopSimulation();

    currentVitals = {
        idPatient: patientData.id_patient,
        age: patientData.age,
        temperature: parseFloat(patientData.temperature),
        spo2: parseInt(patientData.spo2),
        systolic_bp: parseInt(patientData.systolic_bp),
        diastolic_bp: parseInt(patientData.diastolic_bp),
        heart_rate: parseInt(patientData.heart_rate),
        respiratory_rate: parseInt(patientData.respiratory_rate || 20),
        main_symptom: patientData.main_symptom,
        comorbidities: patientData.comorbidities,
        ai_prediction: patientData.ai_prediction,
        first_aid_recommendation: patientData.first_aid_recommendation
    };

    document.getElementById("monitorName").innerText = patientData.name;

    if (initCharts()) {
        chart1.data.labels = ["Awal"];
        chart1.data.datasets[0].data = [currentVitals.spo2];
        chart1.data.datasets[1].data = [currentVitals.heart_rate];
        chart1.update();

        chart2.data.labels = ["Awal"];
        chart2.data.datasets[0].data = [currentVitals.systolic_bp];
        chart2.data.datasets[1].data = [currentVitals.diastolic_bp];
        chart2.data.datasets[2].data = [currentVitals.temperature];
        chart2.update();
    }

    updateDisplayAndChart(currentVitals, "Now");
};

window.applyPatientUpdate = function(p) {
    if (!currentVitals || currentVitals.idPatient != p.patient_id) return;

    Object.assign(currentVitals, {
        age: p.age,
        temperature: p.temperature,
        spo2: p.spo2,
        systolic_bp: p.systolic_bp,
        diastolic_bp: p.diastolic_bp,
        heart_rate: p.heart_rate,
        respiratory_rate: p.respiratory_rate,
        main_symptom: p.main_symptom,
        comorbidities: p.comorbidities
    });

    document.getElementById("monitorName").innerText = p.name;
    updateDisplayAndChart(currentVitals, new Date().toLocaleTimeString());
};

window.simulateCondition = function(type) {
    let counter = 0;
    const btnCritical = document.getElementById("btnCritical");
    const btnImproving = document.getElementById("btnImproving");
    const btnWafat     = document.getElementById("btnWafat");
    const btnDarurat   = document.getElementById("btnDarurat");

    if (!currentVitals) {
        Swal.fire({
            title: "Peringatan",
            text: "Pilih pasien terlebih dahulu!",
            icon: "warning",
            confirmButtonText: "OK",
        })
        return;
    }

    if (activeSimulationType === type) {
        stopSimulation();
        return;
    }

    stopSimulation();

    activeSimulationType = type;

    if (type === 'critical' && btnCritical) {
        btnCritical.innerText = "Pause (Kritis)";
        btnCritical.className = "px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer animate-pulse";
    } else if (type === 'improving' && btnImproving) {
        btnImproving.innerText = "Pause (Membaik)";
        btnImproving.className = "px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer animate-pulse";
    } else if (type === "dead" && btnWafat) {
        btnWafat.innerText = "Pause (Wafat)";
        btnWafat.className = "px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer animate-pulse";
    } else if (type === "darurat" && btnDarurat) {
        btnDarurat.innerText = "Pause (Darurat)";
        btnDarurat.className = "px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-mono text-xs uppercase rounded-sm transition cursor-pointer animate-pulse";
    }

    let alarmAudioCtx = null;
    let alarmOscillator = null;
    let alarmInterval = null;

    function playAlarmBeep() {
        try {
            if (!alarmAudioCtx) {
                alarmAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (alarmAudioCtx.state === 'suspended') {
                alarmAudioCtx.resume();
            }
            alarmOscillator = alarmAudioCtx.createOscillator();
            const gainNode = alarmAudioCtx.createGain();
            alarmOscillator.type = 'sawtooth';
            alarmOscillator.frequency.setValueAtTime(880, alarmAudioCtx.currentTime); 
            gainNode.gain.setValueAtTime(0.3, alarmAudioCtx.currentTime);
            alarmOscillator.connect(gainNode);
            gainNode.connect(alarmAudioCtx.destination);
            alarmOscillator.start();
            setTimeout(() => {
                try { alarmOscillator.stop(); } catch(e){}
            }, 300);
        } catch(e) {
            console.log("AudioContext error:", e);
        }
    }

    function triggerCriticalAlert(patientName) {
        playAlarmBeep();
        alarmInterval = setInterval(playAlarmBeep, 800);

        const soundTimeout = setTimeout(() => {
            if (alarmInterval) clearInterval(alarmInterval);
            if (alarmAudioCtx) {
                try { alarmAudioCtx.close(); } catch(e){}
                alarmAudioCtx = null;
            }
        }, 5000);

        Swal.fire({
            title: "Peringatan",
            text: `Pasien ${patientName} dalam kondisi Kritis! Segera berikan penanganan.`,
            icon: "error",
            confirmButtonText: "Ok",
            confirmButtonColor: "#E63946",
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then(() => {
            clearTimeout(soundTimeout);
            if (alarmInterval) clearInterval(alarmInterval);
            if (alarmAudioCtx) {
                try { alarmAudioCtx.close(); } catch(e){}
                alarmAudioCtx = null;
            }
        });
    }

    simulationInterval = setInterval(async () => {
        const timeLabel = new Date().toLocaleTimeString();

        if (type === 'critical') {
            currentVitals.temperature = Math.min(41.5, +(currentVitals.temperature + 0.4).toFixed(1));
            currentVitals.spo2 = Math.max(65, currentVitals.spo2 - 3);
            currentVitals.systolic_bp = Math.min(200, currentVitals.systolic_bp + 8);
            currentVitals.diastolic_bp = Math.min(135, currentVitals.diastolic_bp + 6);
            currentVitals.heart_rate = Math.min(180, currentVitals.heart_rate + 8);
            currentVitals.respiratory_rate = Math.min(42, currentVitals.respiratory_rate + 3);
        } else if (type === "darurat") {
            const t = { temperature: 38.0, spo2: 92, systolic_bp: 145, diastolic_bp: 95, heart_rate: 110, respiratory_rate: 22 };
            const toward = (cur, tgt, step) => Math.abs(cur - tgt) <= step ? tgt : (cur > tgt ? cur - step : cur + step);
            const dekat = Math.abs(currentVitals.temperature - t.temperature) < 0.15
                && Math.abs(currentVitals.spo2 - t.spo2) <= 1
                && Math.abs(currentVitals.systolic_bp - t.systolic_bp) <= 3;
            if (dekat) {
                currentVitals.temperature = +(t.temperature + (Math.random() * 0.2 - 0.1)).toFixed(1);
                currentVitals.spo2 = t.spo2 + Math.round(Math.random() * 2 - 1);
                currentVitals.systolic_bp = t.systolic_bp + Math.round(Math.random() * 6 - 3);
                currentVitals.diastolic_bp = t.diastolic_bp + Math.round(Math.random() * 4 - 2);
                currentVitals.heart_rate = t.heart_rate + Math.round(Math.random() * 6 - 3);
                currentVitals.respiratory_rate = t.respiratory_rate + Math.round(Math.random() * 2 - 1);
            } else {
                currentVitals.temperature = +toward(currentVitals.temperature, t.temperature, 0.3).toFixed(1);
                currentVitals.spo2 = toward(currentVitals.spo2, t.spo2, 2);
                currentVitals.systolic_bp = toward(currentVitals.systolic_bp, t.systolic_bp, 6);
                currentVitals.diastolic_bp = toward(currentVitals.diastolic_bp, t.diastolic_bp, 4);
                currentVitals.heart_rate = toward(currentVitals.heart_rate, t.heart_rate, 6);
                currentVitals.respiratory_rate = toward(currentVitals.respiratory_rate, t.respiratory_rate, 2);
            }
        } else if (type === 'improving') {
            currentVitals.temperature = currentVitals.temperature > 36.8 
                ? Math.max(36.8, +(currentVitals.temperature - 0.3).toFixed(1)) 
                : Math.min(36.8, +(currentVitals.temperature + 0.2).toFixed(1));
                
            currentVitals.spo2 = Math.min(99, currentVitals.spo2 + 2);
            
            currentVitals.systolic_bp = currentVitals.systolic_bp > 120 
                ? Math.max(120, currentVitals.systolic_bp - 6) 
                : Math.min(120, currentVitals.systolic_bp + 5);
                
            currentVitals.diastolic_bp = currentVitals.diastolic_bp > 80 
                ? Math.max(80, currentVitals.diastolic_bp - 4) 
                : Math.min(80, currentVitals.diastolic_bp + 3);
                
            currentVitals.heart_rate = currentVitals.heart_rate > 78 
                ? Math.max(78, currentVitals.heart_rate - 6) 
                : Math.min(78, currentVitals.heart_rate + 4);
                
            currentVitals.respiratory_rate = currentVitals.respiratory_rate > 18 
                ? Math.max(18, currentVitals.respiratory_rate - 3) 
                : Math.min(18, currentVitals.respiratory_rate + 2);
        } else if (type === "dead") {
            currentVitals.spo2 = Math.max(0, currentVitals.spo2 - 20);
            currentVitals.heart_rate = Math.max(0, currentVitals.heart_rate - 25);
            currentVitals.systolic_bp = Math.max(0, currentVitals.systolic_bp - 30);
            currentVitals.diastolic_bp = Math.max(0, currentVitals.diastolic_bp - 20);
            currentVitals.respiratory_rate = Math.max(0, currentVitals.respiratory_rate - 6);
            currentVitals.temperature = Math.max(30.0, +(currentVitals.temperature - 0.2).toFixed(1));
        }

        updateDisplayAndChart(currentVitals, timeLabel);

        if (counter === 5) {
            const triageResult = await paramCheck(currentVitals);
            saveData(currentVitals.idPatient, currentVitals, triageResult.triage_category);

            if (triageResult.trigger_alarm && type === 'critical') {
                const patientName = document.getElementById("monitorName").innerText || "Pasien";
                triggerCriticalAlert(patientName);
            }

            counter = 0;
        }

        counter++;
    }, 800);
};

async function saveData(idPatient, vitals, triage) {
    if (!idPatient || !vitals) return;

    try {
        const response = await fetch("src/controllers/update_data-controller.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify ({
                patient_id: idPatient,
                temp: vitals.temperature,
                spo2: vitals.spo2,
                systolic_bp: vitals.systolic_bp,
                diastolic_bp: vitals.diastolic_bp,
                heart_rate: vitals.heart_rate,
                respiratory_rate: vitals.respiratory_rate,
                triage: triage
            })
        });
        const result = await response.json();
        console.log(`[DB SYNC - Success (3 Menit) (${new Date().toLocaleTimeString()})] - $${JSON.stringify(result, null, 2)}`);
    } catch (error) {
        console.log(`[DB SYNC - Error (3 Menit) (${new Date().toLocaleTimeString()}) - gagal menyimpan ke database_${JSON.stringify(error, null, 2)}`);
    }
}

async function paramCheck(vitals) {
    try {
        const response = await fetch("src/controllers/parameter-controller.php", {
            method: "POST",
            headers: {"Content-Type" : "application/json"},
            body: JSON.stringify ({
                patient_id: vitals.idPatient,
                age: vitals.age,
                spo2: vitals.spo2,
                nadi: vitals.heart_rate,
                suhu: vitals.temperature,
                sistolik: vitals.systolic_bp,
                diastolik: vitals.diastolic_bp,
                napas: vitals.respiratory_rate,

                problem: vitals.main_symptom,
                komorbid: vitals.comorbidities,
                first_predict: vitals.ai_prediction,
                first_recommend: vitals.first_aid_recommendation,
            })
        });

        const result = await response.json();
                console.log(`[DB UPDATE TRIASE - Success (${new Date().toLocaleDateString()}) - ${JSON.stringify(result, null, 2)}]`)
                return {
                    triage_category: result["triage_category"],
                    trigger_alarm: result["trigger_alarm"]
                };
    } catch(error) {
        console.log(`[DB UPDATE TRIASE - Error (${new Date().toLocaleDateString()}) - ${JSON.stringify(error, null, 2)}]`)
    }
}

function clearCharts() {
    stopSimulation();

    [chart1, chart2].forEach(chart => {
        if (!chart) return;
        chart.data.labels = [];
        chart.data.datasets.forEach(ds => ds.data = []);
        chart.update();
    });

    document.getElementById("monitorTemp").innerText = "-";
    document.getElementById("monitorSpo2").innerText = "-";
    document.getElementById("monitorBp").innerText = "-";
    document.getElementById("monitorHrRr").innerText = "-";
    document.getElementById("monitorName").innerText = "-";
}