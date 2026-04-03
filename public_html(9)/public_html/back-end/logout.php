<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['path' => '/']);
    session_start();
}
session_unset();
session_destroy();

setcookie("admin_id", "", time() - 3600, "/");
setcookie("admin_username", "", time() - 3600, "/");
setcookie("admin_email", "", time() - 3600, "/");

header("Location: login.php");
exit;
