<?php
    require "../../infra/auth.php";
    auth_require_api();

    require_once "../../infra/triage.php";
    require_once "ai-controller.php";

    $raw_json = file_get_contents("php://input");
    $data     = json_decode($raw_json, true);

    $id = (int)($data["patient_id"] ?? 0);

    header("Content-Type: application/json");

    if ($id <= 0) {
        echo json_encode(["status" => "gagal", "pesan" => "ID pasien tidak valid."]);
        exit;
    }

    $current = triage_from_vitals($data["spo2"], $data["nadi"], $data["suhu"], $data["sistolik"], $data["napas"]);

    $last = null;
    $stmt = mysqli_prepare($db_connect, "SELECT last_triage_category FROM examination WHERE id_patient = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $last = $row["last_triage_category"];
    }
    mysqli_stmt_close($stmt);

    $callAI = ($current === "Red" && $last !== "Red");

    $trigger_alarm = ($current === "Red" && $last !== "Red");

    try {
        $stmt = mysqli_prepare($db_connect, "UPDATE examination SET triage_category = ?, last_triage_category = ? WHERE id_patient = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $current, $current, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } catch (Throwable $e) {
        echo json_encode(["status" => "gagal", "pesan" => "Gagal mengupdate triage_category."]);
        exit;
    }

    if ($callAI) {
        checkCondition_ai(
            $id,
            $data["age"] ?? 0,
            $data["suhu"],
            $data["spo2"],
            $data["sistolik"],
            $data["diastolik"] ?? 0,
            $data["nadi"],
            $data["napas"],
            $data["komorbid"] ?? "",
            $data["problem"] ?? "",
            $data["first_recommend"] ?? "",
            $data["first_predict"] ?? ""
        );
    }

    echo json_encode([
        "status" => "berhasil",
        "pesan" => "Berhasil mengupdate triage_category.",
        "triage_category" => $current,
        "trigger_alarm" => $trigger_alarm
    ]);
?>
