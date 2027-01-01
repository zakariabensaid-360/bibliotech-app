<?php
require_once __DIR__ . "../../utilities/redirect.php";
require_once __DIR__ . "../../utilities/sessionManager.php";

function authentication()
{
    $currentfile = $_SERVER['SCRIPT_NAME'];
    try {
        $password = getSession("password");
        $email = getSession("email");
        if ($currentfile != "/dashboard.php") {
            redirect("dashboard.php");
        }
    } catch (\Throwable $th) {
        if ($currentfile != "/login.php") {
            redirect("login.php");
        }
    }
}
