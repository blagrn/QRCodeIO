<?php

include "check_login_status.php"; 

if (isset($_SESSION["isadmin"]) && $_SESSION["isadmin"] === 1) {
    $content = '
    
    <form action="process_create_account.php" method="POST">
    <table class="listTable">

        <tr>
            <td>
                <div class="listItem">
                    New User Name
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="newusername">
            </td>
        </tr>
        <tr>
            <td>
                <div class="listItem">
                    New Password
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="newpassword">
            </td>
        </tr>
        <tr>
            <td>
                <button type="submit" class="detailButtons">Submit</button>
            </td>
        </tr>
    </table>
    </form>
    
    ';

} else {
    $content = '
    <table class="listTable">
        <tr>
            <td>
                <div>
                    Only Admin can create an account
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <a href="accounts.php">
                <button type="button" class="detailButtons">Accounts</button>
                </a>
            </td>
        </tr>
        <tr>
    </table>
    ';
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
    $title = "Create Account"; 
    include "header_top_bar.php"; 

    echo $content; 
    ?>
    
</body>

</html>