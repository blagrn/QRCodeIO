<?php
    
    //this fils is the page that allows a User to view all items. 

    include "db.php"; 

    //check if the user is saerching for an item or looking for a list of all of them
    if ( isset( $_POST["order_id"] ) ) {

        $order_id = htmlspecialchars($_POST["order_id"]);

        $query = "select * from items where item_id in (select item_id from order_items where order_id=".$order_id.")"; 
        $stmt = mysqli_query($conn, $query); 

        $html = ""; 
        while ($row = $stmt->fetch_assoc()) {

            $item_name = htmlspecialchars($row["item_name"]); 
            $item_id = htmlspecialchars($row["item_id"]);

            $html .= "
                <tr>
                    <td>
                        <div class='listItem'>".$item_name."</div> 
                    </td>
                    <td>
                        <button type='submit' name='item_id' value='"."$item_id"."'>...</button>
                    </td>
                </tr>
            ";
        }
    } else {
        exit();
    }

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?v=3">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Linked Items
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
        <!--
        <form action="linkitemstoorders.php" method="POST">
            <tr>
                <td style="padding-bottom: 3vh;">
                    <input type="text" name="search_value" placeholder="Search Here">
                </td>
                <td style="padding-bottom: 3vh;">
                    <button type="submit" class="detailButtons" name="order_id" value="<?=$order_id?>">Search</button>
                </td>
            </tr>
        </form> 
        -->
        <!-- ------------------------------------------------------------------------------------ -->
        <!-- I DONT THINK A SEARCH HERE IS NECESSARY HOWEVER LEAVE THIS PART ABOVE JUST TO BE SAFE.-->
        <!-- ------------------------------------------------------------------------------------ -->
        <!-- ------------------------------------------------------------------------------------ -->

        <?= $html ?>

    </table>

</body>

</html>