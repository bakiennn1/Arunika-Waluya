<?php
    ini_set('display_errors', 0);
    error_reporting(0);

    require "../../infra/auth.php";
    auth_require_api();

    $counts = [
        "Red"    => 0,
        "Yellow" => 0,
        "Green"  => 0,
        "Black"  => 0,
    ];

    $stmt = mysqli_prepare($db_connect, "SELECT triage_category, COUNT(*) as total FROM examination GROUP BY triage_category");
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $category = $row['triage_category'];
            $total = (int)$row['total'];
            
            if (array_key_exists($category, $counts)) {
                $counts[$category] = $total;
            }
        }
    }

    header('Content-Type: application/json');
    echo json_encode($counts);
    exit;
?>