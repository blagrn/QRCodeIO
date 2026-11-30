<?php 

include "check_login_status.php"; 
include "db.php"; 
if ( isset( $_POST["order_id"] ) && isset( $_POST["item_id"] ) ) {

    $order_id = htmlspecialchars($_POST["order_id"]);
    $item_id = htmlspecialchars($_POST["item_id"]); 

    $query = "insert into order_items values (".$order_id.", ".$item_id." , 1)"; 
    $stmt = mysqli_query($conn, $query); 

    require "orders.php"; 

} else {
    exit(); 
}

?>