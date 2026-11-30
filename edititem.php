<?php

include "check_login_status.php"; 
// Connect to database
require_once "db.php";

// Check that an item ID was sent to this page
if (!isset($_POST["item_id"])) {
    echo "<h1>ERROR: ITEM ID WAS NOT SET HERE</h1>";
    exit();
}

// Get the selected item ID
$item_id = (int)$_POST["item_id"];

// Get the selected item's current information
$sql = "
    SELECT item_id, item_name, description
    FROM items
    WHERE item_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();

$result = $stmt->get_result();
$item = $result->fetch_assoc();

// Stop if the selected item does not exist
if (!$item) {
    echo "<h1>ERROR: ITEM NOT FOUND</h1>";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styling.css?v=4">
</head>
<body>

    <?php
    // Set the page title before loading the header
    $title = "Edit Item";
    include "header_top_bar.php";
    ?>

    <form action="updateitem.php" method="POST">
        <table class="listTable">

            <tr>
    <td>
       <!-- Allow the item's name to be changed -->
<input type="text" class="editItemName" name="item_name" value="<?php echo htmlspecialchars($item["item_name"]); ?>">
 </td>
</tr>

<tr>
    <td>
        <!-- Allow the item's description to be changed -->
        <textarea class="auto-grow" name="description"><?php echo htmlspecialchars($item["description"]); ?></textarea>
    </td>
</tr>
            <tr>
                <td>
                   <!-- Send the item ID with the updated information -->
                    <button type="submit" name="item_id" value="<?php echo $item_id; ?>" class="detailButtons">
                        Save Changes
                    </button>
                </td>
            </tr>

        </table>
    </form>

</body>
</html>