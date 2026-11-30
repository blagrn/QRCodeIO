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

// Get the selected item's information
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
    $title = "Delete Item";
    include "header_top_bar.php";
    ?>

    <table class="listTable">

        <tr>
            <td>
                <div class="listItem">
                    Are you sure you want to delete
                    <?php echo htmlspecialchars($item["item_name"]); ?>?
                </div>
            </td>
        </tr>

        <tr>
            <td>
                <div class="itemDescription">
                    <?php echo htmlspecialchars($item["description"]); ?>
                </div>
            </td>
        </tr>

        <tr>
            <td>
                <!-- Return to the item without deleting it -->
                <form action="item.php" method="POST">
                    <button type="submit" name="item_id" value="<?php echo $item_id; ?>" class="detailButtons">
                        Cancel
                    </button>
                </form>
            </td>
        </tr>

        <tr>
            <td>
                <!-- Send the item ID to the page that will delete it -->
                <form action="deleteitem.php" method="POST">
                    <button type="submit" name="item_id" value="<?php echo $item_id; ?>" class="detailButtons">
                        Confirm Delete
                    </button>
                </form>
            </td>
        </tr>

    </table>

</body>
</html>