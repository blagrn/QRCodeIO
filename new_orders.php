<?php
include "check_login_status.php"; 
?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v6">

</head>
<body>

    <?php 
    //Right here you must set what the title is before including the header table
    $title = "Create New Order"; 
    include "header_top_bar.php"; 
    ?>

    
    <form action="create_new_order.php" method="POST">
    <table class="listTable">
        <tr>
            <td>
                <div class="listItem">
                    Customer/Order Name
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="customer_name" value="Customer/Order Name Here">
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
                <textarea class="auto-grow" name="order_notes">Order Notes Here</textarea>
            </td>
        </tr>
        <tr>
            <td>
                <button type="submit" class="detailButtons">Submit</button>
            </td>
        </tr>
    </table>
    </form>

</body>

</html>