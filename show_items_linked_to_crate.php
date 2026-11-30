<?php
    
    include "check_login_status.php"; 
    //this fils is the page that allows a User to view all items in a crate. 
    include "db.php"; 

    //check if the user is saerching for an item or looking for a list of all of them
    if ( isset( $_POST["crate_id"] ) ) {

        $crate_id = htmlspecialchars($_POST["crate_id"]);

        $query = "select * from items where item_id in (select item_id from crate_items where crate_id=".$crate_id.")"; 
        $stmt = mysqli_query($conn, $query); 

        $html = ""; 
        while ($row = $stmt->fetch_assoc()) {

            $item_name = htmlspecialchars($row["item_name"]); 
            $item_id = htmlspecialchars($row["item_id"]);

            // Display each linked item with an option to remove it
            $html .= "
                <tr>
                    <td>
                        <div class='listItem'>".$item_name."</div> 
                    </td>
                    <td>
                        <form action='remove_item_from_crate.php' method='POST'>
                            <input type='hidden' name='crate_id' value='".$crate_id."'>
                            <button type='submit' name='item_id' value='".$item_id."'>-</button>
                        </form>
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

    <?php 
    //Right here you must set what the title is before including the header table
    $title = "Items in Crate"; 
    include "header_top_bar.php"; 
    ?>
    
    <table class="listTable">

        <?= $html ?>

    </table>

</body>

</html>