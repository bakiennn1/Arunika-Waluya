<?php
    require "../../infra/auth.php";
    auth_require_api();

    $limit = 4;
    $all = isset($_GET['all']);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;
    $limit_sql = $all ? "" : "LIMIT $limit OFFSET $offset";

    $is_active = 1;

    $stmt = mysqli_prepare($db_connect, "SELECT COUNT(*) as total FROM examination WHERE is_active = ?");
    mysqli_stmt_bind_param($stmt, "i", $is_active);
    mysqli_execute($stmt);
    $total_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    $total_pages = ceil($total_data["total"] / $limit);

    $stmt = mysqli_prepare($db_connect, "SELECT * FROM examination e 
            JOIN patient p ON e.id_patient = p.id_patient 
            WHERE is_active = ?
            ORDER BY FIELD(e.triage_category, 'Red', 'Yellow', 'Green', 'Black'), e.created_at DESC
            $limit_sql");
    mysqli_stmt_bind_param($stmt, "i", $is_active);
    mysqli_stmt_execute($stmt);
    $raw = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    $patients = [];

    if ($raw) {
        while ($row = mysqli_fetch_assoc($raw)) {
            $patients[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode([
        'data' => $patients,
        'total_pages' => $total_pages,
        'current_page' => $page
    ]);
    exit;
?>