<?php 

include "check_login_status.php"; 
include "db.php"; 

if ( isset($_POST["customer_name"]) && isset( $_POST["order_notes"] ) ) {

    $customer_name = htmlspecialchars( $_POST["customer_name"] ); 
    $order_notes = htmlspecialchars( $_POST["order_notes"] ); 

    $query = "insert into orders (customer_name, order_notes) values ('".$customer_name."', '".$order_notes."')"; 
    mysqli_query($conn, $query); 

    require "orders.php"; 

} else {
    echo "<h1>ERROR: CUSTOMER NAME AND ORDER NOTES NOT SET</h1>"; 
}

?>