<?php

//Check if there was an error from a previous login attempt. 
if ( isset($iserror) ) {
    $error = "
            <tr>
                <td class='itemDescription' style='background-color: red;'>
                    INVALID LOGIN
                </td>
            </tr>
        ";
} else {
    $error = ""; 
}

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v6">

</head>
<body>

    <?php 
    //Right here you must set what the title is before including the header table
    $title = "Login"; 
    include "header_top_bar.php"; 
    ?>
    
    <form action="process_login.php" method="POST">
    <table class="listTable">

        <!-- SHOW AN ERROR HERE IF THE PERSON FAILED TO LOG IN PREVIOUSLY -->
        <?= $error ?>

        <tr>
            <td>
                <div class="listItem">
                    User Name
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="username">
            </td>
        </tr>
        <tr>
            <td>
                <div class="listItem">
                    Password
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="password" name="password">
            </td>
        </tr>
        <tr>
            <td>
                <?php 
                if ( isset($_GET["crate_id"]) ) {
                    echo '<button type="submit" class="detailButtons" name="crate_id" value="'.htmlspecialchars(  $_GET["crate_id"]  ).'">Submit</button>';
                } else {
                    echo '<button type="submit" class="detailButtons">Submit</button>';
                }
                ?>
            </td>
        </tr>
    </table>
    </form>

</body>

</html>