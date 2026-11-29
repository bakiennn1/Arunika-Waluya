<?php

    header("Content-Type: application/json");

    require "../../infra/auth.php";
    auth_require_api();

    $raw_json = file_get_contents("php://input");
    $data     = json_decode($raw_json, true);

    if ($data) {
        $id = intval($data['patient_id']);
        $temp = floatval($data['temp']);
        $spo2 = intval($data['spo2']);
        $sb = intval($data['systolic_bp']);
        $db = intval($data['diastolic_bp']);
        $hr = intval($data['heart_rate']);
        $rr = intval($data['respiratory_rate']);
        $tr = (string)$data["triage"];

        mysqli_begin_transaction($db_connect);

        $stmt = mysqli_prepare($db_connect, "UPDATE examination SET
                  temperature = ?,
                  spo2 = ?,
                  systolic_bp = ?,
                  diastolic_bp = ?,
                  heart_rate = ?,
                  respiratory_rate = ?
                  WHERE id_patient = ? ");
        mysqli_stmt_bind_param($stmt, "diiiiii", $temp, $spo2, $sb, $db, $hr, $rr, $id);
        if (!mysqli_stmt_execute($stmt)) {
            echo json_encode(["status" => "error", "message" => "terdapat masalah, gagal menambahkan data!" . mysqli_error($db_connect)]);
            exit;
        }
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($db_connect, "INSERT INTO log (id_patient, temperature, spo2, systolic_bp, diastolic_bp, heart_rate, respiratory_rate, triage_category)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "idiiiiis", $id, $temp, $spo2, $sb, $db, $hr, $rr, $tr);
        if (!mysqli_stmt_execute($stmt)) {
            mysqli_rollback($db_connect);
            echo json_encode(["status" => "error", "message" => "terdapat masalah, gagal menambahkan data log!" . mysqli_error($db_connect)]);
            exit;
        }
        mysqli_stmt_close($stmt);

        mysqli_commit($db_connect);

        echo json_encode(["status" => "good", "message" => "berhasil menambahkan data"]);


    } else {
        echo json_encode(["status" => "error", "message" => "data kosong, tidak valid!"]);
    }

?>
