<?php

include "db.php"; 

//check if a username or password was entered
if ( isset( $_POST["username"] ) && isset( $_POST["password"] ) ) {

    $username = $_POST["username"]; 
    $password_hash = password_hash( $_POST["password"]  ,  PASSWORD_DEFAULT);

    $query = "select * from users where username = ?";

    $stmt = mysqli_prepare($conn, $query);
    $stmt->bind_param("s", $username); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 

    $row = $result->fetch_assoc(); 

    //check if password is correct
    if (  $row && password_verify  ($_POST["password"],$row["password_hash"]) ){

        session_start(); 
        $_SESSION["user_id"] = $row["user_id"]; 
        $_SESSION["username"] = $row["username"]; 
        $_SESSION["isadmin"] = $row["is_admin"];

        if ( !empty($_POST["crate_id"]) ) {
            header("Location: crate_details.php?crate_id=".urlencode(  $_POST["crate_id"])  ); 
            exit(); 
        } else {
            header("Location: index.php");
            exit(); 
        }

    } else {
        
        $iserror = true; 
        include "login.php"; 

    }

} else {
    header("Location: login.php");
}

?>