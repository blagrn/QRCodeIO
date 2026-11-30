<?php

include "check_login_status.php"; 
// Connect to database
require_once "db.php";

// Check that the order ID and item ID were sent to this page
if (!isset($_POST["order_id"]) || !isset($_POST["item_id"])) {
    echo "<h1>ERROR: ORDER ID OR ITEM ID WAS NOT SET HERE</h1>";
    exit();
}

// Get the selected order and item IDs
$order_id = (int)$_POST["order_id"];
$item_id = (int)$_POST["item_id"];

// Remove the item from the selected order
$sql = "
    DELETE FROM order_items
    WHERE order_id = ? AND item_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $item_id);
$stmt->execute();

?>

<!-- Return to the items linked to this order -->
<form id="returnToItems" action="show_items_linked_to_order.php" method="POST">
    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
</form>

<script>
    document.getElementById("returnToItems").submit();
</script>