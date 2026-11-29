<?php
    require __DIR__ . "/auth.php";

    auth_no_cache();
    header("Content-Type: application/json");

    echo json_encode(["logged_in" => auth_check()]);
?>
