<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function createSession($name, $value)
{

    $_SESSION[$name] = $value;
}


function deleteSession($name)
{
    unset($_SESSION[$name]);
}


function getSession($name)
{
    if ($_SESSION[$name] == null) {
        throw new Error("failed to get " . $name);
    };

    return $_SESSION[$name];
}
