<?php

    require_once __DIR__ . "/../../infra/connect/connect.php";

    $envpath = __DIR__ . "/../../.env";
    $env = file_exists($envpath) ? parse_ini_file($envpath) : [];
    $api = $env["API_KEY_GROQ"] ?? "";

    function checkCondition_ai($id, $age, $tmp, $spo2, $sys, $dys, $hr, $rr, $comorbid, $problem, $first_ai_reccomend, $first_ai_predict) {
        global $api;

        $prompt = <<<PROMPT
        Anda adalah seorang Dokter Spesialis Emergensi (UGD/IGD) dan Asisten Triase Medis Profesional. Tugas Anda adalah melakukan evaluasi lanjutan terhadap kondisi terbaru pasien berdasarkan DATA ANALISIS & REKOMENDASI AI SEBELUMNYA yang sudah ada, bukan membuat analisis baru dari nol.

        Data Pasien Terkini:
        - Usia: {$age} tahun
        - Suhu Tubuh: {$tmp} °C
        - Saturasi Oksigen (SpO2): {$spo2} %
        - Tekanan Darah: {$sys}/{$dys} mmHg
        - Frekuensi Nadi (HR): {$hr} bpm
        - Frekuensi Napas (RR): {$rr} x/menit
        - Gejala Utama: {$problem}
        - Riwayat Komorbid: {$comorbid}

        Data Analisis & Rekomendasi AI Sebelumnya:
        - Prediksi/Analisis AI Sebelumnya: {$first_ai_predict}
        - Rekomendasi Tindakan AI Sebelumnya: {$first_ai_reccomend}

        Aturan Analisis Lanjutan:
        Bandingkan TTV terbaru dengan analisis AI sebelumnya. Gunakan pola evaluasi seperti: "Dari dugaan/rekomendasi AI sebelumnya (...), dengan kondisi TTV saat ini (...) menunjukkan kondisi pasien tetap kritis / memburuk / berubah sehingga tetap membutuhkan ..." — JANGAN mengulang dari awal seolah belum pernah dianalisis.

        Tentukan dalam format JSON:
        1. triage_category: Pilih HANYA SATU dari 4 kategori (Red, Yellow, Green, Black) sesuai kondisi terkini.
        2. ai_prediction: Singkat, padat, dan jelas (maksimal 2-3 kalimat). Jelaskan kelanjutan dari analisis AI sebelumnya ditambah alasan medisnya (WHY): parameter TTV terbaru mana yang masih/semakin abnormal dan mengapa berbahaya bagi pasien.
        3. first_aid_recommendation: Instruksi tindakan lanjutan yang singkat dan spesifik dalam bentuk POIN-POIN BERNOMOR (1., 2., 3., dst.) yang masing-masing dipisahkan dengan baris baru (\\n) agar mudah dibaca perawat.

        Balas HANYA dengan format JSON valid tanpa teks pembuka, penutup, atau blok markdown (json), sesuai struktur ini:
        {
            "triage_category": "Red",
            "ai_prediction": "Ringkasan lanjutan dari analisis AI sebelumnya + alasan medis singkat kenapa kondisi saat ini berbahaya.",
            "first_aid_recommendation": "1. Tindakan pertama\\n2. Tindakan kedua\\n3. Tindakan ketiga"
        }
PROMPT;

        $data_ai = [
            'model' => 'qwen/qwen3.8-27b', 
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.1, 
            'response_format' => ['type' => 'json_object'] 
        ];

        $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_ai));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        if ($response === false) {
            return;
        }

        $hasil_ai = json_decode($response, true);
        $teks_balasan_ai = $hasil_ai['choices'][0]['message']['content'] ?? '';
        $analisis = json_decode($teks_balasan_ai, true);

        if (!is_array($analisis)) {
            return;
        }

        $predict   = $analisis["ai_prediction"] ?? null;
        $recommend = $analisis["first_aid_recommendation"] ?? null;

        if ($predict && $recommend) {
            saveData($predict, $recommend, $id);
        }
    }   

    function saveData($predict, $recommend, $id) {
        global $db_connect;
        $stmt = mysqli_prepare($db_connect, "UPDATE examination SET ai_prediction = ?, first_aid_recommendation = ? WHERE id_patient = ? ");
        mysqli_stmt_bind_param($stmt, "ssi", $predict, $recommend, $id);
        if (!mysqli_stmt_execute($stmt)) {
            error_log("error saat menyimpan data (ai-controller.php) - " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return;
        } 
        mysqli_stmt_close($stmt);
    }

?>