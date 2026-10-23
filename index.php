<?php
    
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

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Crates
            </td>
            <td class="IObuttons">
                <button type="button">I</button>
            </td>
            <td class="IObuttons">
                <button type="button">O</button>
            </td>
        </tr>
    </table>

    

    <table class="listTable">
        <form action="crateitems.php" method="GET">
            <?= $html ?>
        </form>
    </table>

</body>

</html>