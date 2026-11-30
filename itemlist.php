<?php
    
    include "check_login_status.php"; 

    //this fils is the page that allows a User to view all items. 
    include "db.php"; 

    //check if the user is saerching for an item or looking for a list of all of them
    $query = ""; 
    if ( isset( $_POST["search_value"] ) ) {
        $search_value = htmlspecialchars($_POST["search_value"]); 
        $search_value = "%".$search_value."%"; 

        /*
        $query = "select * 
                    from items 
                    where description like '%".$search_value."%' 
                    or item_name like '%".$search_value."%'"; 
        */

        $stmt = mysqli_prepare($conn, "select * from items where description like ? or item_name like ? " ); 
        mysqli_stmt_bind_param($stmt, 'ss', $search_value, $search_value); 
        $stmt->execute(); 

        $result = $stmt->get_result(); 
        

    } else {

        $query = "select * from items"; 
        $result = mysqli_query($conn, $query); 

    }

    $html = ""; 
    while ($row = $result->fetch_assoc()) {

        $item_name = htmlspecialchars($row["item_name"]); 
        $item_id = htmlspecialchars($row["item_id"]);

        $html .= "
            <tr>
                <td>
                    <div class='listItem'>".$item_name."</div> 
                </td>
                <td>
                    <button type='submit' class='moreButton' name='item_id' value='"."$item_id"."'>...</button>  
                </td>
            </tr>
        ";
    }

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?v=3">

</head>
<body>

    <?php
// Set the page title before loading the header
$title = "Items";
include "header_top_bar.php";
?>    
    
    <table class="listTable">
        <form action="itemlist.php" method="POST">
            <tr>
                <td style="padding-bottom: 3vh;">
                    <input type="text" name="search_value" placeholder="Search Here">
                </td>
                <td style="padding-bottom: 3vh;">
                    <button type="submit" class="detailButtons">Search</button>
                </td>
            </tr>
        </form> 

        <!-- Send the selected item ID to the item details page -->
<form action="item.php" method="POST">
    <?= $html ?>
</form>

    </table>

</body>

</html>