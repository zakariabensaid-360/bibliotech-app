<?php
require_once __DIR__ . "../../utilities/sessionManager.php";

function isAdmin() {
    $role = getSession("role");
    if($role == "admin") return true;
    return false;
}