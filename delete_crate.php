<?php 

include "check_login_status.php"; 
include "db.php"; 

if ( isset( $_POST["crate_id"] ) ) {

    $crate_id = htmlspecialchars($_POST["crate_id"]); 

    $query = "delete from crates where crate_id='".$crate_id."'";
    mysqli_query($conn, $query); 

    $query = "delete from crate_items where crate_id='".$crate_id."'";
    mysqli_query($conn, $query); 

    require "index.php";

} else {
    echo "<h1>ERROR ORDER ID WAS NOT SET HERE</h1>";
}

?>