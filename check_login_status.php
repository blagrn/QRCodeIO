<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"])  || !isset($_SESSION["isadmin"])  ) {

    if (isset($_GET["crate_id"])) {
        header("Location: login.php?crate_id=".$_GET["crate_id"]); 
    } else {
        header("Location: login.php"); 
    }
    exit(); 
}

?>