<?php
    require "../../infra/auth.php";
    auth_require_api();
    

    $id = (int)$_GET['id'] ?? 0;

    $stmt = mysqli_prepare($db_connect, "SELECT *
             FROM examination e 
             JOIN patient p 
             ON e.id_patient = p.id_patient 
             WHERE e.id_patient = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $main_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($db_connect, "SELECT temperature, spo2, systolic_bp, diastolic_bp, heart_rate, respiratory_rate, triage_category, time
                FROM log
                WHERE id_patient = ?
                ORDER BY time DESC");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $log_data = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($db_connect, "SELECT name FROM account WHERE id_account = ?");
    mysqli_stmt_bind_param($stmt, "i", $main_data["id_account"]);
    mysqli_execute($stmt);
    $name = mysqli_fetch_all(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    header("Content-Type: application/json");
    echo json_encode([
        'main_data' => $main_data,
        'log_data' => $log_data,
        'name' => $name
    ]);

    exit;
?>