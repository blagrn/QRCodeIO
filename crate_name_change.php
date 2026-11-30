<?php
    include "check_login_status.php"; 
    
    $crate_id = ""; 
    $crate_name = ""; 
    if (isset($_POST["crate_id"]) && isset ($_POST["crate_name"]) ) {

        $crate_id = htmlspecialchars( $_POST["crate_id"] ); 
        $crate_name = htmlspecialchars( $_POST["crate_name"] ); 
    } else {
        echo "<h1>ERROR CRATE ID AND CRATE NAME NOT SET HERE</h1>";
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
    $title = $crate_name; 
    include "header_top_bar.php"; 
    ?>

    <table class="listTable">
        <tr>
            <td>
                <div class="listItem">
                    <?=$crate_name?>
                </div>
            </td>
        </tr>

        <form action="confirm_crate_name_change.php" method="POST">
        <tr>
            <td>
                <Input type="text" class="detailButtons" name="new_name" value="New Name Here">
            </td>
        </tr>

        <tr>
            <td>
                <button type="submit" class="detailButtons" name="crate_id" value="<?= $crate_id ?>">Submit</button>
            </td>
        </tr>
        </form>

    </table>

</body>

</html>