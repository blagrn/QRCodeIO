<?php
    
    include "check_login_status.php"; 
    include "db.php"; 
    //PHP WILL PROCESS DATABASE AND GENERATE listTable elements

    $query = "Select * from orders"; 
    $stmt = mysqli_query($conn, $query); 

    $html = ""; 
    while ($row = $stmt->fetch_assoc()) {
        $html .= "
        <tr>
            <td>
                <div class='listItem'>".$row["customer_name"]."</div> 
            </td>
            <td>
                <button type='submit' class='moreButton' name='order_id' value='".$row["order_id"]."'>...</button>            </td>
        </tr>
        "; 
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
    $title = "Orders"; 
    include "header_top_bar.php"; 
    ?>

    <table class="listTable">

        <form action="orderdetails.php" method="GET">
            <?=$html?>
        </form>

        <form action="new_orders.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons">Create Order</button>
            </td>
        </tr>
        </form>

    </table>

</body>

</html>