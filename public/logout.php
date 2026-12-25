<?php
require_once __DIR__ . "../../utilities/sessionManager.php";
require_once __DIR__ . "../../utilities/redirect.php";

deleteSession();
redirect("login.php");


?>