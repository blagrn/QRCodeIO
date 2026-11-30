<?php
include "check_login_status.php"; 

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v5">

</head>
<body>

    <?php 
    //Right here you must set what the title is before including the header table
    $title = htmlspecialchars($_SESSION["username"]); 
    include "header_top_bar.php"; 
    ?>

    <table class="listTable">

        <tr>
            <td class="listItem">
                <?= "User: ".htmlspecialchars($_SESSION["username"]) ?>
            </td>
        </tr>

        <form action="create_account.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons">Create Account</button>
            </td>
        </tr>
        </form>

        <form action="logout.php" method="POST">
        <tr>
            <td>
                <button type="submit" class="detailButtons">Log Out</button>
            </td>
        </tr>
        </form>

    </table>

</body>

</html>