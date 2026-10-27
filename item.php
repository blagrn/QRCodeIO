<?php

// Connect to database
require_once "db.php";

// Check that an item ID was sent to this page
if (!isset($_POST["item_id"])) {
    echo "<h1>ERROR: ITEM ID WAS NOT SET HERE</h1>";
    exit();
}

// Get the selected item ID
$item_id = (int)$_POST["item_id"];

//Get the selected item information
$sql = "
    SELECT item_id, item_name, description
    FROM items
    WHERE item_id = ?
";

//Prepare the query and uses item id to find the correct item
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();

//Get the item returned from database
$result = $stmt->get_result();
$item = $result->fetch_assoc();

$orders = [];

// Get related orders when you click View Related Orders
if (isset($_POST["show_orders"])) {

    $order_sql = "
        SELECT
            orders.order_id,
            orders.customer_name,
            orders.order_notes,
            order_items.quantity
        FROM order_items
        JOIN orders
            ON order_items.order_id = orders.order_id
        WHERE order_items.item_id = ?
    ";

    //Run the order query using the current items id
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("i", $item_id);
    $order_stmt->execute();

    $order_result = $order_stmt->get_result();

    //Store related orders so it can display on page
    while ($row = $order_result->fetch_assoc()) {
        $orders[] = $row;
    }
}

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?v=4">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                
                <!-- Returns to home page button -->
               <button type="button" onclick="window.location.href='index.php'">H</button>
            </td>
            <td>
                Item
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
            <td>
                <div class="listItem">
    <?php echo htmlspecialchars($item["item_name"]); ?>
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
                <!-- Send the current item ID to the edit item page -->
<form action="edititem.php" method="POST">
    <button type="submit" name="item_id" value="<?php echo $item_id; ?>" class="detailButtons">
        Edit Description
    </button>
</form>
</td>
        </tr>
        <tr>
            <td>

              <!-- Show or hide the orders related to this item -->
<form action="item.php" method="POST">
    <?php if (isset($_POST["show_orders"])) { ?>

        <button type="submit" class="detailButtons">
            Hide Related Orders
        </button>

    <?php } else { ?>

        <button type="submit" class="detailButtons" name="show_orders" value="1">
            View Related Orders
        </button>

    <?php } ?>

    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
</form>

            </td>
        </tr>
        
<?php if (isset($_POST["show_orders"])) { ?>

    <?php if (count($orders) > 0) { ?>

        <?php foreach ($orders as $order) { ?>
            <tr>
                <td>
                    <div class="itemDescription">
                        Order #<?php echo $order["order_id"]; ?><br>
                        Customer: <?php echo htmlspecialchars($order["customer_name"]); ?><br>
                        Quantity: <?php echo $order["quantity"]; ?><br>
                        Notes: <?php echo htmlspecialchars($order["order_notes"] ?? "None"); ?>
                    </div>
                </td>
            </tr>
        <?php } ?>

    <?php } else { ?>

        <tr>
            <td>
                <div class="itemDescription">
                    No related orders.
                </div>
            </td>
        </tr>

    <?php } ?>

<?php } ?>

 <tr>
            <td>
                <!-- Send the selected item to the delete confirmation page -->
<form action="confirmdeleteitem.php" method="POST">
    <button type="submit" name="item_id" value="<?php echo $item_id; ?>" class="detailButtons">
        Delete Item
    </button>
</form>
            </td>
        </tr>

    </table>

</body>

</html>