<?php 
    session_start();

    require __DIR__ . "/connect/connect.php";

    function auth_no_cache()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
    }

    function auth_accounts()
    {
        global $db_connect;
        $stmt = mysqli_prepare($db_connect, "SELECT * FROM account");
        mysqli_stmt_execute($stmt);
        $data = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
        return $data;
    }

    function auth_check()
    {
        if (empty($_SESSION["user"])) {
            return false;
        }

        foreach (auth_accounts() as $account) {
            if ($account["name"] === $_SESSION["user"]["name"]) {
                return true;
            }
        }

        return false;
    }

    function auth_user()
    {
        return $_SESSION["user"] ?? null;
    }

    function auth_attempt($name, $password)
    {
        $hashed = hash("sha256", $password);

        foreach (auth_accounts() as $account) {
            if ($account["name"] === $name && hash_equals($account["password"], $hashed)) {
                $_SESSION["user"] = ["name" => $account["name"],
                                     "id"   => $account["id_account"]
                                    ];
                return true;
            }
        }

        return false;
    }

    function auth_require()
    {
        auth_no_cache();

        if (!auth_check()) {
            header("Location: login.php");
            exit;
        }
    }

    function auth_require_api()
    {
        auth_no_cache();

        if (auth_check()) {
            return;
        }

        http_response_code(401);
        header("Content-Type: application/json");
        echo json_encode(["status" => "gagal", "pesan" => "Sesi login berakhir."]);
        exit;
    }

    function auth_logout()
    {
        session_unset();
        session_destroy();

        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), "", time() - 3600, "/");
        }
    }
?>