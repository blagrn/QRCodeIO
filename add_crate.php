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
    //
    //
    $title = "Add Crate"; 
    include "header_top_bar.php"; 
    ?>
    
    <form action="confirm_add_crate.php" method="POST">
    <table class="listTable">
        <tr>
            <td>
                <div class="listItem">
                    Crate Name
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="crate_name" value="Crate Name Here">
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