<?php 

include "check_login_status.php"; 
include "db.php"; 

if ( isset( $_POST["order_id"] ) ) {

    $order_id = htmlspecialchars($_POST["order_id"]); 

    $query = "delete from orders where order_id='".$order_id."'";
    mysqli_query($conn, $query); 

    $query = "delete from order_items where order_id='".$order_id."'";
    mysqli_query($conn, $query); 

    require "orders.php";

} else {
    echo "<h1>ERROR ORDER ID WAS NOT SET HERE</h1>";
}



?>