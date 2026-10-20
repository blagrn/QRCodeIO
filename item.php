<?php

require_once "db.php";

$item_id = isset($_GET["item_id"]) ? (int)$_GET["item_id"] : 0;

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

$orders = [];

if (isset($_GET["show_orders"])) {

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

    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("i", $item_id);
    $order_stmt->execute();

    $order_result = $order_stmt->get_result();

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
                <button type="button" class="detailButtons"> Edit Description </button>
            </td>
        </tr>
        <tr>
            <td>
                <button type="button" class="detailButtons"
        onclick="window.location.href='item.php?item_id=<?php echo $item_id; ?>&show_orders=1'">
    View Related Orders
</button>
            </td>
        </tr>
        
<?php if (isset($_GET["show_orders"])) { ?>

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
                <button type="button" class="detailButtons"> Delete Item </button>
            </td>
        </tr>

    </table>

</body>

</html>