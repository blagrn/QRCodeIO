<?php
    
    include "check_login_status.php"; 

    include "db.php"; 
    //PHP WILL PROCESS DATABASE AND GENERATE listTable elements

    $query = "Select * from crates"; 
    $stmt = mysqli_query($conn, $query); 

    $html = ""; 
    while ($row = $stmt->fetch_assoc()) {

        $crate_name = htmlspecialchars($row["crate_name"]); 
        $crate_id = htmlspecialchars($row["crate_id"]); 

        $html .= "
        <tr>
            <td>
                <div class='listItem'>".$crate_name."</div> 
            </td>
            <td>
                <button type='submit' name='crate_id' value='".$crate_id."'>..</button>
            </td>
        </tr>

        "; 
    }

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=v5">

</head>
<body>

    <?php 
    $title = "Crates"; 
    include "header_top_bar.php"; 
    ?>

    <table class="listTable">
        <form action="crate_details.php" method="GET">
            <?= $html ?>
        </form>

        <tr>
            <td>
                <a href="add_crate.php">
                    <button type="submit" class="detailButtons">Add Crate</button>
                </a>
            </td>
        </tr>

    </table>

    

</body>

</html>