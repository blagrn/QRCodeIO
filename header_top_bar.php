   <?php
    if ( !isset($title) ) {
        $title = ""; 
    }
   ?>
   <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <a href="index.php">
                    <button type="button">H</button>
                </a>
            </td>
            <td>
                <?= $title ?>
            </td>
            <td class="IObuttons">
                <a href="itemlist.php">
                    <button type="button">I</button>
                </a>
            </td>
            <td class="IObuttons">
                <a href = "orders.php">
                    <button type="button">O</button>
                </a>
            </td>
        </tr>
    </table>