<?php
    
    //PHP WILL PROCESS DATABASE AND GENERATE listTable elements for items

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?v=3">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button">H</button>
            </td>
            <td>
                Items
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
            <td style="padding-bottom: 3vh;">
                <input type="text" placeholder="Search Here">
            </td>
            <td style="padding-bottom: 3vh;">
                <button type="button" class="detailButtons">Search</button>
            </td>
        </tr>
        <tr>
            <td>
                <div class="listItem">Item Name</div> 
            </td>
            <td>
                <button type="button">..</button>
            </td>
        </tr>
        <tr>
            <td>
                <div class="listItem">Item Name</div> 
            </td>
            <td>
                <button type="button" type="button">..</button>
            </td>
        </tr>
    </table>

</body>

</html>