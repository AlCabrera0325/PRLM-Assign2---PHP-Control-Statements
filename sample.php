<!-- Cabrera, Al Francis S. -->
<!-- WD-203 -->

<!DOCTYPE html>
<html>
<head>
    <title>Al's Gadget Store</title>
    <style>
        body {
            background:#c5cfd8;
            font-family: Arial, sans-serif;
            padding:20px;
        }
        table {
            width:70%;
            margin:auto;
            background:white;
            border-collapse:collapse;
        }
        th, td {
            border:1px solid #777;
            padding:10px;
            text-align:center;
        }
        th {
            background:#d5e2f4;
        }
    </style>
</head>

<body>

<?php
// bring header
include "header.php";

// variables
$strName = "Al's Gadget Spot";
$owner = "Al Cabrera";
$disc = 0.15;

echo "<p><b>Store:</b> $strName</p>";
echo "<p><b>Owner:</b> $owner</p>";
echo "<p>Today's discount: <b>" . ($disc * 100) . "%</b></p>";

// if / elseif / else
if ($disc > 0.20) {
    $ann = "Big sale today!";
} elseif ($disc > 0.10) {
    $ann = "Nice discount going on!";
} else {
    $ann = "Only a small discount.";
}
echo "<p>$ann</p>";

// switch statement
$rate = 4;
switch ($rate) {
    case 5:
        $txt = "Excellent store!";
        break;
    case 4:
        $txt = "Great shop!";
        break;
    case 3:
        $txt = "Okay store.";
        break;
    default:
        $txt = "Not rated.";
}
echo "<p><b>Rating:</b> $txt</p>";

// match
$day = "Friday";
$ann2 = match($day) {
    "Friday" => "Friday Deals!",
    "Sunday" => "Relax Shopping!",
    default => "Normal day"
};
echo "<p><b>Day Note:</b> $ann2</p>";

// product list
$items = [
    "USB Cable" => 120,
    "Wireless Mouse" => 450,
    "LED Keyboard" => 520,
    "Earbuds" => 300
];

echo "<table>";
echo "<tr><th>Item</th><th>Price</th><th>After Discount</th></tr>";

// foreach loop
foreach ($items as $name => $price) {
    $sale = $price - ($price * $disc);
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>₱$price</td>";
    echo "<td>₱$sale</td>";
    echo "</tr>";
}
echo "</table>";

// do-while sample
$count = 0;
do {
    echo "<p style='text-align:center; font-size:12px;'>Thanks for visiting!</p>";
    $count++;
} while ($count < 1);

// bring footer
include "footer.php";
?>

</body>
</html>
