<?php
require "infra/auth.php";

auth_logout();

header("Location: login.php");
exit;
