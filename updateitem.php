<?php

include "check_login_status.php"; 
// Connect to database
require_once "db.php";

// Check that the item information was sent to this page
if (!isset($_POST["item_id"]) || !isset($_POST["item_name"]) || !isset($_POST["description"])) {
    echo "<h1>ERROR: ITEM INFORMATION WAS NOT SET HERE</h1>";
    exit();
}

// Get the updated item information
$item_id = (int)$_POST["item_id"];
$item_name = $_POST["item_name"];
$description = $_POST["description"];

// Update the item's name and description in the database
$sql = "
    UPDATE items
    SET item_name = ?, description = ?
    WHERE item_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $item_name, $description, $item_id);
$stmt->execute();

?>

<!-- Return to the updated item's details page -->
<form id="returnToItem" action="item.php" method="POST">
    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
</form>

<script>
    document.getElementById("returnToItem").submit();
</script>