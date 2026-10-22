<?php
    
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
                <button type='submit' name='order_id' value='".$row["order_id"]."'>..</button>
            </td>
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

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Orders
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
        <form action="orderdetails.php" method="GET">
            <?=$html?>
        </form>
    </table>

</body>

</html>