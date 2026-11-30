<?php 

include "check_login_status.php"; 
include "db.php"; 
if ( isset( $_POST["crate_id"] ) && isset( $_POST["item_id"] ) ) {

    $crate_id = htmlspecialchars($_POST["crate_id"]);
    $item_id = htmlspecialchars($_POST["item_id"]); 

    $query = "insert into crate_items values (".$crate_id.", ".$item_id." , 1, '')"; 
    $stmt = mysqli_query($conn, $query); 

    require "index.php"; 

} else {
    exit(); 
}

?>