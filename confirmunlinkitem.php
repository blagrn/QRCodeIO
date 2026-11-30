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

// Get the selected item's information
$sql = "
    SELECT item_name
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
    $title = "Remove Item";
    include "header_top_bar.php";
    ?>

    <table class="listTable">

        <tr>
            <td>
                <div class="listItem">
                    Are you sure you want to remove
                    <?php echo htmlspecialchars($item["item_name"]); ?>
                    from this order?
                </div>
            </td>
        </tr>

        <tr>
            <td>
                <!-- Return to the linked items without removing anything -->
                <form action="show_items_linked_to_order.php" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    <button type="submit" class="detailButtons">
                        Cancel
                    </button>
                </form>
            </td>
        </tr>

        <tr>
            <td>
                <!-- Send the IDs to the page that will remove the item -->
                <form action="unlinkitem.php" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    <button type="submit" name="item_id" value="<?php echo $item_id; ?>" class="detailButtons">
                        Confirm Remove
                    </button>
                </form>
            </td>
        </tr>

    </table>

</body>
</html>