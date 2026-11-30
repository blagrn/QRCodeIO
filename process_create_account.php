<?php

include "check_login_status.php"; 
include "db.php"; 

if ( isset($_POST["newusername"]) && isset( $_POST["newpassword"] ) ) {

    $password_hash = password_hash($_POST["newpassword"], PASSWORD_DEFAULT); 

    $query = "insert into users (username, password_hash, is_admin) values (?, ?, 0)";
    
    $stmt = mysqli_prepare($conn, $query); 
    $stmt->bind_param("ss", $_POST["newusername"], $password_hash);
    $stmt->execute(); 

    header("Location: accounts.php");
} else {
    header("Location: accounts.php"); 
    exit(); 
}


?>