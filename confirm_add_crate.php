<?php

    include "check_login_status.php"; 
    include "db.php"; 

    if ( isset($_POST["crate_name"]) ) {

        $crate_name = htmlspecialchars($_POST["crate_name"]); 

        $query = "insert into crates (crate_name) values ('".$crate_name."')"; 
        mysqli_query($conn, $query); 

        include "index.php"; 

    } else {
        echo "<h1>ERROR: CRATE NAME NOT SET HERE</h1>";
    }

?>