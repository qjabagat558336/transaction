<?php

$item = isset($_POST['item']) ? $_POST['item'] : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

function computeDiscount($subtotal) {
    if ($subtotal >= 1000) {
        return $subtotal * 0.10;
    }
    return  0;
}

function computeTax($amount) {
    return $amount * 0.12;
}

function computeFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}

function formatCurrency($amount) {
    return "$" . number_format($amount, 2); 
}

$subtotal = computeSubtotal($price, $quantity);
$discount = computeDiscount($subtotal);
$tax = computeTax($subtotal - $discount);
$finalAmount = computeFinalAmount($subtotal, $discount, $tax);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Summary</title>
</head>
<body>
    <h2>Transaction Summary</h2>
    <p><strong>Item Name:</strong> <?php echo strtoupper($item); ?></p>
    <p><strong>Price:</strong> <?php echo formatCurrency($price); ?></p>
    <p><strong>Quantity:</strong> <?php echo $quantity; ?></p>
    <p><strong>Subtotal:</strong> <?php echo formatCurrency($subtotal); ?></p>
    <p><strong>Discount:</strong> <?php echo formatCurrency($discount); ?></p>
    <p><strong>Tax:</strong> <?php echo formatCurrency($tax); ?></p>
    <p><strong>Final Amount to Pay:</strong> <?php echo formatCurrency($finalAmount); ?></p>

     <form action="index.php" method="get">
    <input type="submit" value="Back to Transaction Form">
    
</body>
</html>