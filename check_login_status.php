<?php

if ( session_status() === PHP_SESSION_NONE && !isset($_SESSION["user_id"]) ) {
    include "login.php";
    exit(); 
}

?>