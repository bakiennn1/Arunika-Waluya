<?php
header("Content-Type: application/json");

require "../../infra/auth.php";
auth_require_api();

$data = json_decode(file_get_contents("php://input"), true);
$id = (int)($data["patient_id"] ?? 0);
$is_active = 0;

if ($id <= 0) {
    echo json_encode(["status" => "gagal", "pesan" => "ID pasien tidak valid."]);
    exit;
}

try {

    $stmt = mysqli_prepare($db_connect, "UPDATE examination SET is_active = ? WHERE id_patient = ?");
    mysqli_stmt_bind_param($stmt, "ii", $is_active, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo json_encode(["status" => "berhasil", "pesan" => "Data pasien berhasil dihapus."]);
} catch (Throwable $e) {
    echo json_encode(["status" => "gagal", "pesan" => "Gagal menghapus data pasien."]);
}
