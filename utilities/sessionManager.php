<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function createSession($name, $value)
{

    $_SESSION[$name] = $value;
}


function deleteSession($name = null)
{
    if ($name == null) {
        session_destroy();
    } else {
        unset($_SESSION[$name]);
    }
}


function getSession($name)
{
    if (isset($_SESSION[$name]) == false) {
        throw new Error("failed to get " . $name);
    };

    return $_SESSION[$name];
}
