<?php 

    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "arunika_waluya";

    $db_connect = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($db_connect, "utf8mb4");

?>