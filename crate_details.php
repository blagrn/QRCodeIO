<?php
    include "check_login_status.php"; 
    $cratename = ""; 
    if (isset ( $_GET["crate_id"] ) ) {

        include "db.php"; 

        $crate_id = htmlspecialchars($_GET["crate_id"]); 
        $query = "Select * from crates where crate_id=".$crate_id.""; 
        $stmt = mysqli_query($conn, $query); 

        $row = $stmt->fetch_assoc(); 
        $cratename =  htmlspecialchars(  $row["crate_name"]  );

    }  else {
        echo "<h1>CRATE ID WAS NOT SET HERE</h1>"; 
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
    $title = $cratename; 
    include "header_top_bar.php"; 
    ?>

    <table class="listTable">
        <tr>
            <td>
                <div class="listItem">
                    <?=$cratename?>
                </div>
            </td>
        </tr>

        <form action="crate_name_change.php" method="POST">
        <tr>
            <td>
                <input type="hidden" value="<?= $cratename ?>" name="crate_name">
                <button type="submit" class="detailButtons" name="crate_id" value="<?= $crate_id ?>">Edit Crate Name</button>
            </td>
        </tr>
        </form>

        <form action="show_items_linked_to_crate.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="crate_id" value="<?= $crate_id ?>">Show Items</button>
            </td>
        </tr>
        </form>
        
        <form action="link_items_to_crate.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="crate_id" value="<?= $crate_id ?>">Link Items</button>
            </td>
        </tr>
        </form>

                <!-- Opens the QR code page for this crate -->
        <form action="crate_qr.php" method="GET">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="crate_id" value="<?= $crate_id ?>">View QR Code</button>
            </td>
        </tr>
        </form>

        <form action="delete_crate.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons" name="crate_id" value="<?= $crate_id ?>">Delete Crate</button>
            </td>
        </tr>
        </form>

    </table>

</body>

</html>