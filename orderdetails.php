<?php
    
    include "check_login_status.php"; 

    $customername = ""; 
    $ordernotes = ""; 
    if (isset ( $_GET["order_id"] ) ) {

        include "db.php"; 

        $order_id = htmlspecialchars($_GET["order_id"]); 
        $query = "Select * from orders where order_id=".$order_id.""; 
        $stmt = mysqli_query($conn, $query); 

        $row = $stmt->fetch_assoc(); 
        $customername = $row["customer_name"];
        $ordernodes = $row["order_notes"]; 

    }  else {
        echo "<h1>ORDER ID WAS NOT SET HERE</h1>"; 
        exit(); 
    }

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v5">

</head>
<body>

    <?php 
    //Right here you must set what the title is before including the header table
    $title = "Order Details"; 
    include "header_top_bar.php"; 
    ?>

    <table class="listTable">
        <tr>
            <td>
                <div class="listItem">
                    <?=$customername?>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="itemDescription">
                    <?=$ordernodes?>
                </div>
            </td>
        </tr>

        <form action="editorder.php" method="GET">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="order_id" value="<?=$order_id?>">Edit Order</button>
            </td>
        </tr>
        </form>

        <form action="linkitemstoorders.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="order_id" value="<?=$order_id?>">Link Items</button>
            </td>
        </tr>
        </form>
        
        <form action="show_items_linked_to_order.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="order_id" value="<?=$order_id?>">Show Items</button>
            </td>
        </tr>
        </form>

        <form action="delete_orders.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="order_id" value="<?=$order_id?>">Delete Order</button>
            </td>
        </tr>
        </form>

    </table>

</body>

</html>