   <?php
    if ( !isset($title) ) {
        $title = ""; 
    }
   ?>
   <table class="headerTable">
    <tr>
        <td class="headerLeft">
            <a href="index.php">
                <button type="button">H</button>
            </a>
        </td>

        <td class="headerTitle">
            <?= $title ?>
        </td>

        <td class="headerRight">
            <a href="itemlist.php">
                <button type="button">I</button>
            </a>

            <a href="orders.php">
                <button type="button">O</button>
            </a>

            <a href="accounts.php">
                <button type="button">A</button>
            </a>
        </td>
    </tr>
</table>