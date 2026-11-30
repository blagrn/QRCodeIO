<?php

    include "check_login_status.php"; 
    include "db.php"; 

    if ( isset($_POST["order_id"]) && isset($_POST["customer_name"]) && isset($_POST["order_notes"]) ) {

        $query = "update orders set customer_name='".$_POST["customer_name"]."', order_notes='".$_POST["order_notes"]."' where order_id=".$_POST["order_id"].""; 
        $stmt = mysqli_query($conn, $query); 

        require "orders.php"; 
    }

?>