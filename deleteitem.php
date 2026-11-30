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

// Delete the selected item from the database
$sql = "
    DELETE FROM items
    WHERE item_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();

// Return to the item list after deleting the item
header("Location: itemlist.php");
exit();

?>