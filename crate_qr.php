<?php
    include "check_login_status.php";
    include "db.php";
    include "phpqrcode/phpqrcode.php";

    if (isset($_GET["crate_id"])) {
        $crate_id = htmlspecialchars($_GET["crate_id"]);
    } else {
        echo "<h1>CRATE ID WAS NOT SET</h1>";
        exit();
    }

    // Gets the crate name to display on the printed QR label
    $query = "SELECT crate_name FROM crates WHERE crate_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $crate_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $crate_name = htmlspecialchars($row["crate_name"]);

    // Creates the live URL that the QR code will open
    $crate_url = "https://qrcodeio.page.gd/crateitems.php?crate_id=" . $crate_id;

    // Creates the QR code folder if it does not already exist
if (!is_dir("qrcodes")) {
    mkdir("qrcodes");
}

// Sets where the QR code image will be saved
$qr_file = "qrcodes/crate_" . $crate_id . ".png";

    // Creates the QR code if one has not already been made for this crate
    if (!file_exists($qr_file)) {
        QRcode::png($crate_url, $qr_file, QR_ECLEVEL_L, 6);
    }
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styling.css?v=7">
</head>

<body>

    <?php
    $title = "Crate QR Code";
    include "header_top_bar.php";
    ?>

    <!-- Displays and centers the saved QR code image -->
    <div class="qrContainer">

        <img class="qrImage" src="<?= $qr_file ?>" alt="QR Code for Crate <?= $crate_id ?>">

        <!-- Displays the crate name on the printed QR label -->
        <div class="qrCrateName">
            <?= $crate_name ?>
        </div>

        <!-- Holds the print and download buttons under the QR code -->
        <div class="qrButtons">

            <!-- Opens the browser print window for the QR code -->
            <button class="printQRButton" onclick="window.print()">Print</button>

            <!-- Downloads the QR code image -->
            <a class="downloadQRButton" href="<?= $qr_file ?>" download="crate_<?= $crate_id ?>_QR.png">Download</a>

        </div>

    </div>

</body>
</html>