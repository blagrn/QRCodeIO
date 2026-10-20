<?php

require_once "db.php";

$crate_id = isset($_GET["crate_id"]) ? (int)$_GET["crate_id"] : 1;

$sql = "
    SELECT
        crates.crate_name,
        items.item_id,
        items.item_name,
        crate_items.quantity,
        crate_items.notes
    FROM crate_items
    JOIN crates
        ON crate_items.crate_id = crates.crate_id
    JOIN items
        ON crate_items.item_id = items.item_id
    WHERE crates.crate_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $crate_id);
$stmt->execute();

$result = $stmt->get_result();

$items = [];
$crate_name = "Crate";

while ($row = $result->fetch_assoc()) {
    $crate_name = $row["crate_name"];
    $items[] = $row;
}

?>
<!DOCTYPE html>
<html >
<head>

    <link rel="stylesheet" href="styling.css?=1">

</head>
<body>

    <table class="headerTable">
        <tr>
            <td class="IObuttons">
                <button type="button" onclick="window.location.href='index.php'">H</button>
            </td>
            <td>
                <?php echo htmlspecialchars($crate_name); ?> Items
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
        <?php foreach ($items as $item) { ?>
    <tr>
        <td>
            <div class="listItem">
                <?php echo htmlspecialchars($item["item_name"]); ?>
                - Quantity: <?php echo $item["quantity"]; ?>
            </div>
        </td>
        <td>
         <button type="button"
        onclick="window.location.href='item.php?item_id=<?php echo $item["item_id"]; ?>'">
    ..
</button>
        </td>
    </tr>
<?php } ?>
    </table>

</body>

</html>