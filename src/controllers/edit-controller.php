<?php
header("Content-Type: application/json");

require "../../infra/auth.php";
auth_require_api();

require_once "../../infra/triage.php";

$data = json_decode(file_get_contents("php://input"), true);

$id      = (int)($data["patient_id"] ?? 0);
$name    = trim($data["name"] ?? "");
$age     = (int)($data["age"] ?? 0);
$gender  = (int)($data["gender"] ?? 0);
$symptom = trim($data["main_symptom"] ?? "");
$comorbid = trim($data["comorbidities"] ?? "");
$temp    = (float)($data["temperature"] ?? 0);
$spo2    = (int)($data["spo2"] ?? 0);
$sys_bp  = (int)($data["systolic_bp"] ?? 0);
$dia_bp  = (int)($data["diastolic_bp"] ?? 0);
$hr      = (int)($data["heart_rate"] ?? 0);
$rr      = (int)($data["respiratory_rate"] ?? 0);

$errors = [];

if ($id <= 0) {
    $errors[] = "ID pasien tidak valid.";
}
if ($name === "") {
    $errors[] = "Nama pasien wajib diisi.";
}
if ($age < 0 || $age > 120) {
    $errors[] = "Usia tidak valid.";
}
if (!in_array($gender, [1, 2], true)) {
    $errors[] = "Jenis kelamin tidak valid.";
}
if ($spo2 < 0 || $spo2 > 100) {
    $errors[] = "Nilai SpO2 tidak valid.";
}
if ($sys_bp < 0 || $sys_bp > 300 || $dia_bp < 0 || $dia_bp > 200) {
    $errors[] = "Nilai tekanan darah tidak valid.";
}
if ($hr < 0 || $hr > 300 || $rr < 0 || $rr > 100) {
    $errors[] = "Nilai nadi atau napas tidak valid.";
}

if ($errors) {
    echo json_encode(["status" => "gagal", "pesan" => implode(" ", $errors)]);
    exit;
}

$triage = triage_from_vitals($spo2, $hr, $temp, $sys_bp, $rr);

mysqli_begin_transaction($db_connect);

try {
    $stmt = mysqli_prepare($db_connect, "UPDATE patient SET name = ?, age = ?, id_gender = ? WHERE id_patient = ?");
    mysqli_stmt_bind_param($stmt, "siii", $name, $age, $gender, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($db_connect, "UPDATE examination SET main_symptom = ?, comorbidities = ?, temperature = ?, spo2 = ?, systolic_bp = ?, diastolic_bp = ?, heart_rate = ?, respiratory_rate = ?, triage_category = ? WHERE id_patient = ?");
    mysqli_stmt_bind_param($stmt, "ssdiiiiisi", $symptom, $comorbid, $temp, $spo2, $sys_bp, $dia_bp, $hr, $rr, $triage, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($db_connect, "INSERT INTO log (id_patient, temperature, spo2, systolic_bp, diastolic_bp, heart_rate, respiratory_rate, triage_category)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "idiiiiis", $id, $temp, $spo2, $sys_bp, $dia_bp, $hr, $rr, $triage);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($db_connect);

    echo json_encode(["status" => "berhasil", "pesan" => "Data pasien berhasil diperbarui.", "triage_category" => $triage]);
} catch (Throwable $e) {
    mysqli_rollback($db_connect);
    echo json_encode(["status" => "gagal", "pesan" => "Gagal memperbarui data pasien."]);
}
