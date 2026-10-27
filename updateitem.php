<?php

// Connect to database
require_once "db.php";

// Check that the item ID and description were sent to this page
if (!isset($_POST["item_id"]) || !isset($_POST["description"])) {
    echo "<h1>ERROR: ITEM ID OR DESCRIPTION WAS NOT SET HERE</h1>";
    exit();
}

// Get the item ID and updated description
$item_id = (int)$_POST["item_id"];
$description = $_POST["description"];

// Update the item's description in the database
$sql = "
    UPDATE items
    SET description = ?
    WHERE item_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $description, $item_id);
$stmt->execute();

?>

<!-- Return to the updated item's details page -->
<form id="returnToItem" action="item.php" method="POST">
    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
</form>

<script>
    document.getElementById("returnToItem").submit();
</script>