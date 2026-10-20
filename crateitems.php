<?php
    
    //PHP WILL PROCESS DATABASE AND GENERATE list table items that contain the specific items located in each crate

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=1">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Crate # Items <!-- CHANGE NUMBER TO BY DYNAMIC HERE WHEN DATABASE IS DONE -->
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
        <tr>
            <td>
                <div class="listItem">Item Name 1</div> 
            </td>
            <td>
                <button type="button">..</button>
            </td>
        </tr>
        <tr>
            <td>
                <div class="listItem">Item Name 2</div> 
            </td>
            <td>
                <button type="button">..</button>
            </td>
        </tr>
    </table>

</body>

</html>