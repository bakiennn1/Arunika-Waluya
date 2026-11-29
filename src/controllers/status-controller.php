<?php
header("Content-Type: application/json");

require "../../infra/auth.php";
auth_require_api();

$data = json_decode(file_get_contents("php://input"), true);

$id = (int)($data["patient_id"] ?? 0);
$status = trim($data["status"] ?? "");

$allowed = ["Waiting", "Proses", "Selesai", "Rujuk"];

if ($id <= 0 || !in_array($status, $allowed, true)) {
    echo json_encode(["status" => "gagal", "pesan" => "Data tidak valid."]);
    exit;
}

try {
    $stmt = mysqli_prepare($db_connect, "UPDATE examination SET status = ? WHERE id_patient = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo json_encode(["status" => "berhasil", "pesan" => "Status pasien diperbarui."]);
} catch (Throwable $e) {
    mysqli_stmt_close($stmt);
    echo json_encode(["status" => "gagal", "pesan" => "Gagal memperbarui status."]);
}
