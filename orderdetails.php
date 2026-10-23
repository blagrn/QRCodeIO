<?php
    
    $customername = ""; 
    $ordernotes = ""; 
    if (isset ( $_GET["order_id"] ) ) {

        include "db.php"; 
        $query = "Select * from orders where order_id=".$_GET["order_id"].""; 
        $stmt = mysqli_query($conn, $query); 

        $row = $stmt->fetch_assoc(); 
        $customername = $row["customer_name"];
        $ordernodes = $row["order_notes"]; 

    }  

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v5">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Order Details
            </td>
            <td class="IObuttons">
                <button type="button">I</button>
            </td>
            <td class="IObuttons">
                <button type="button">O</button>
            </td>
        </tr>
    </table>

    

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
                <button type="submit" class="detailButtons" name="order_id" value="<?=$_GET["order_id"]?>">Edit Order</button>
            </td>
        </tr>
        </form>

        <form action="linkitemstoorders.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="order_id" value="<?=$_GET["order_id"]?>">Link Items</button>
            </td>
        </tr>
        </form>
        
        <form action="show_items_linked_to_order.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="order_id" value="<?=$_GET["order_id"]?>">Show Items</button>
            </td>
        </tr>
        </form>

    </table>

</body>

</html>