<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Form</title>
</head>
<body>
    <h2>Transaction Form</h2>
    <form action="process.php" method="POST">
        <label for="item">Item Name:</label>
        <input type="text" id="item" name="item" required><br><br>

        <label for="price">Price:</label>
        <input type="number" id="price" name="price" step="0.01" min="0" required><br><br>

        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" min="1" required><br><br>

        <button type="submit">Process Transaction</button>
    </form>
</body>
</html>