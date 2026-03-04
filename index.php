<?php
// NAME:mwiseneza kelly|25/3031000, mbitse bruce REG NO:25/30968 | ROLE:3
require_once "config.php";

// $message = "";s

if (isset($_POST['save'])) {
    $client   = $_POST['client'];
    $service  = $_POST['service'];
    $quantity = $_POST['quantity'];
    $price    = $_POST['price'];
    $total    = $quantity * $price;

    mysqli_query($conn, "INSERT INTO requests (client, service, quantity, price, total) 
                         VALUES ('$client', '$service', '$quantity', '$price', '$total')");
    $message = "Record saved successfully!";
}

$records = mysqli_query($conn, "SELECT * FROM requests");
?>
<!--ISHIMWE Marie Grace  |REG NO:25/32492|ROLE:2-->
<!DOCTYPE html>
<html>
<head>
    <title>Musanze Service Desk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Musanze Digital Service Desk</h2>

    <form method="POST">

        <label>Service:</label>
        <select name="service">
            <option>Potato Order</option>
            <option>Event Ticket</option>
            <option>Home-stay Booking</option>
        </select>

        <label>Client Name:</label>
        <input type="text" name="client" required>

        <label>Quantity:</label>
        <input type="number" name="quantity" id="qty" oninput="calcTotal()" required>

        <label>Price (RWF):</label>
        <input type="number" name="price" id="price" oninput="calcTotal()" required>

        <label>Total:</label>
        <div class="total" id="total">0 RWF</div>

        <button name="save">Save Record</button>

    </form>

<input type="number" name="quantity" id="qty" oninput="calcTotal()" required>
<input type="number" name="price" id="price" required>
    <?php if ($message): ?>
        <div class="success"><?= $message ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Client</th>
            <th>Service</th>
            <th>Total</th>
            <th>Date</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($records)): ?>
        <tr>
            <td><?= $row['client'] ?></td>
            <td><?= $row['service'] ?></td>
            <td><?= $row['total'] ?> RWF</td>
            <td><?= $row['created_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

<script src="app.js"></script>
</body>
</html>
