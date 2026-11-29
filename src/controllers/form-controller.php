<?php
    require "../../infra/auth.php";
    auth_require_api();

    $envpath = __DIR__ . "/../../.env";
    $env = file_exists($envpath) ? parse_ini_file($envpath) : [];

    $status = "berhasil";

    $id_account = 0;
    if (isset($_SESSION["user"])) {
        $user = $_SESSION["user"];
        $id_account = $user["id"];
    }

    $name       = $_POST['inputNama'] ?? '';
    $age        = (int)($_POST['inputUsia'] ?? 0);
    $gender     = $_POST['inputGender'] ?? 1;
    $symptom    = $_POST['inputKeluhan'] ?? '';
    $temp       = (float)($_POST['inputSuhu'] ?? 0);
    $spo2       = (int)($_POST['inputSpO2'] ?? 0);
    $sys_bp     = (int)($_POST['inputSistolik'] ?? 0);
    $dia_bp     = (int)($_POST['inputDiastolik'] ?? 0);
    $hr         = (int)($_POST['inputNadi'] ?? 0);
    $rr         = (int)($_POST['inputNapas'] ?? 0);
    $comorbid   = $_POST['inputKomorbid'] ?? 'Tidak ada';

    $name_safe     = mysqli_real_escape_string($db_connect, $name);
    $symptom_safe  = mysqli_real_escape_string($db_connect, $symptom);
    $comorbid_safe = mysqli_real_escape_string($db_connect, $comorbid);

    $api_key_groq = $env["API_KEY_GROQ"]; 
    $prompt = "Anda adalah seorang Dokter Spesialis Emergensi (UGD) dan Asisten Triase Medis Profesional. Tugas Anda adalah menganalisis kondisi pasien berdasarkan data tanda-tanda vital (TTV) dan gejala klinis yang diberikan.

    Data Pasien:
    - Usia: {$age} tahun
    - Suhu Tubuh: {$temp} °C
    - Saturasi Oksigen (SpO2): {$spo2} %
    - Tekanan Darah: {$sys_bp}/{$dia_bp} mmHg
    - Frekuensi Nadi (HR): {$hr} bpm
    - Frekuensi Napas (RR): {$rr} x/menit
    - Gejala Utama: {$symptom}
    - Riwayat Komorbid: {$comorbid}

    Lakukan analisis klinis berdasarkan parameter di atas, lalu tentukan:
    1. triage_category: Pilih HANYA SATU dari 4 kategori (Red/Darurat, Yellow/Mendesak, Green/Tidak Darurat, Black/Meninggal). Pertimbangkan nilai abnormal pada TTV (misal: SpO2 < 90% = Red, Tensi drop = Red, Suhu > 39 = Yellow/Red).
    2. ai_prediction: Singkat, padat, dan jelas (maksimal 2-3 kalimat). Sebutkan dugaan diagnosis utama DITAMBAH alasan medisnya (WHY): parameter TTV/gejala mana yang abnormal dan mengapa berbahaya bagi pasien.
    3. first_aid_recommendation: Instruksi tindakan pertolongan pertama yang singkat dan spesifik dalam bentuk POIN-POIN BERNOMOR (1., 2., 3., dst.) yang masing-masing dipisahkan dengan baris baru (\\n) agar mudah dibaca perawat.

    Balas HANYA dengan format JSON valid tanpa teks pembuka atau penutup, sesuai struktur ini:
    {
    \"triage_category\": \"Red\",
    \"ai_prediction\": \"Dugaan penyakit singkat beserta alasan medis (why) parameter abnormalnya berbahaya\",
    \"first_aid_recommendation\": \"1. Tindakan pertama\\n2. Tindakan kedua\\n3. Tindakan ketiga\"
    }";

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
        'Authorization: Bearer ' . $api_key_groq
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $hasil_ai = json_decode($response, true);
    $teks_balasan_ai = $hasil_ai['choices'][0]['message']['content'] ?? '{}';
    $analisis = json_decode($teks_balasan_ai, true);

    $triage_raw     = strtolower(trim((string)($analisis['triage_category'] ?? 'Yellow')));
    if (str_contains($triage_raw, 'red') || str_contains($triage_raw, 'merah') || str_contains($triage_raw, 'darurat')) {
        $triage_final = 'Red';
    } elseif (str_contains($triage_raw, 'green') || str_contains($triage_raw, 'hijau')) {
        $triage_final = 'Green';
    } elseif (str_contains($triage_raw, 'black') || str_contains($triage_raw, 'hitam') || str_contains($triage_raw, 'meninggal')) {
        $triage_final = 'Black';
    } else {
        $triage_final = 'Yellow';
    }
    $prediksi_final = $analisis['ai_prediction'] ?? 'AI gagal menganalisis.';
    $tindakan_final = $analisis['first_aid_recommendation'] ?? 'Ikuti SOP medis.';

    $triage_safe   = mysqli_real_escape_string($db_connect, $triage_final);
    $prediksi_safe = mysqli_real_escape_string($db_connect, $prediksi_final);
    $tindakan_safe = mysqli_real_escape_string($db_connect, $tindakan_final);

    mysqli_begin_transaction($db_connect);
    try {
        $stmt = mysqli_prepare(
            $db_connect,
            "INSERT INTO patient (name, age, id_gender) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sii", $name, $age, $gender);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    
        $id_patient_baru = mysqli_insert_id($db_connect);

    } catch (Throwable $e) {
        echo "Terjadi Kesalahan Sistem: " . $e->getMessage();
        $status = "gagal";
        die();
    }

    try {
        $stmt = mysqli_prepare($db_connect, "INSERT INTO examination
                (id_account, id_patient, main_symptom, temperature, spo2, systolic_bp, diastolic_bp, heart_rate, respiratory_rate, comorbidities, triage_category, last_triage_category, ai_prediction, first_aid_recommendation, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Waiting')");
        mysqli_stmt_bind_param($stmt, "iisdiiiiisssss",
            $id_account, $id_patient_baru, $symptom, $temp, $spo2, $sys_bp, $dia_bp, $hr, $rr,
            $comorbid, $triage_final, $triage_final, $prediksi_final, $tindakan_final);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($db_connect, "INSERT INTO log
                (id_patient, temperature, spo2, systolic_bp, diastolic_bp, heart_rate, respiratory_rate, triage_category)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "idiiiiis",
            $id_patient_baru, $temp, $spo2, $sys_bp, $dia_bp, $hr, $rr, $triage_final);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_commit($db_connect);
    } catch (Throwable $e) {
        mysqli_rollback($db_connect);
        $status = "gagal";
        die("Gagal simpan data pemeriksaan (tabel examination/log): " . $e->getMessage());  
    }

    header("Content-Type: application/json");
    echo json_encode(["status" => $status]);

?>