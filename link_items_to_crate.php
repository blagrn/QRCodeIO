<?php
    
    include "check_login_status.php"; 

    //this fils is the page that allows a User to view all items. 
    include "db.php"; 

    //check if the user is saerching for an item or looking for a list of all of them
    if ( isset( $_POST["crate_id"] ) ) {

        $query = ""; 
        if (isset($_POST["search_value"])) {
            $search_value = htmlspecialchars($_POST["search_value"]); 

            $query = "select * 
                        from items 
                        where description like '%".$search_value."%' 
                        or item_name like '%".$search_value."%'"; 
        } else {
            $query="select * from items"; 
        }

        $crate_id = htmlspecialchars($_POST["crate_id"]);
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
                        <button type='submit' name='item_id' value='"."$item_id"."'>+</button>
                    </td>
                </tr>
            ";
        }
    } else {
        echo "<h1>SOMETHING NOT SET</h1>";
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
    $title = "Link Items to Crate"; 
    include "header_top_bar.php"; 
    ?>

    
    
    <table class="listTable">
        <form action="link_items_to_crate.php" method="POST">
            <tr>
                <td style="padding-bottom: 3vh;">
                    <input type="text" name="search_value" placeholder="Search Here">
                </td>
                <td style="padding-bottom: 3vh;">
                    <button type="submit" class="detailButtons" name="crate_id" value="<?=$crate_id?>">Search</button>
                </td>
            </tr>
        </form> 

        <form action="confirm_link_items_to_crate.php" method="POST">
        <?= $html ?>
        <input type="hidden" name="crate_id" value="<?=$crate_id?>">
        </form>

    </table>

</body>

</html>