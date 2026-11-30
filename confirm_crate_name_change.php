<?php

    include "check_login_status.php"; 
    include "db.php"; 

    if (isset( $_POST["new_name"] ) && isset($_POST["crate_id"])) {

        $query = "update crates set crate_name='".$_POST["new_name"]."' where crate_id='".$_POST["crate_id"]."'"; 
        $stmt = mysqli_query($conn, $query); 

        require "index.php"; 

    } else {
        echo "<h1>NEW NAME OR CRATE ID NOT SET HERE</h1>";
        exit();
    }
?>
