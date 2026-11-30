<?php

include "check_login_status.php"; 
//Connects to the database
require_once "db.php";

//Gets the crate id from the typed URL
$crate_id = isset($_GET["crate_id"]) ? (int)$_GET["crate_id"] : 1;

//Gets the items and quantities that are store in selected crate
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

//Prepare the query and uses crate id to find correct crate
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $crate_id);
$stmt->execute();

//Gets the result returned from database
$result = $stmt->get_result();

$items = [];
$crate_name = "Crate";

//Stores the results so they display on the page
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

            <!-- Return to home page button -->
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

        <!-- Display each item found in the crate -->
        <?php foreach ($items as $item) { ?>
    <tr>
        <td>
            <div class="listItem">
                <?php echo htmlspecialchars($item["item_name"]); ?>
                - Quantity: <?php echo $item["quantity"]; ?>
            </div>
        </td>
        <td>

            <!-- Open the item page using this items id -->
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