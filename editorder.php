<?php

    $customername = ""; 
    $notes = ""; 
    if ( isset( $_GET["order_id"] ) ) {

        include "db.php"; 

        $query = "Select * from orders where order_id=".$_GET["order_id"].""; 
        $stmt = mysqli_query($conn, $query); 

        $row = $stmt->fetch_assoc();

        $customername = $row["customer_name"]; 
        $notes = $row["order_notes"];

    }

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v6">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Edit Order
            </td>
            <td class="IObuttons">
                <button type="button">I</button>
            </td>
            <td class="IObuttons">
                <button type="button">O</button>
            </td>
        </tr>
    </table>

    
    <form action="completeeditedorders.php" method="POST">
    <table class="listTable">
        <tr>
            <td>
                <div class="listItem">
                    Customer Name
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($customername) ?>">
            </td>
        </tr>
        <tr>
            <td>
                <div class="listItem">
                    Order Notes
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <textarea class="auto-grow" name="order_notes"><?= htmlspecialchars($notes) ?></textarea>
            </td>
        </tr>
        <tr>
            <td>
                <button type="submit" name="order_id" value="<?=$_GET["order_id"]?>" class="detailButtons">Submit</button>
            </td>
        </tr>
    </table>
    </form>

</body>

</html>