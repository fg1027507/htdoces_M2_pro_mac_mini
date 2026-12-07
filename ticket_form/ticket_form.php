<?php
        // Retrieve form data and calculate price
        $customerName = $_GET['customerName'] ?? "";
        $numberOfTickets = $_GET['numberOfTickets'] ?? "0";
        $numberOfTickets = (float)$numberOfTickets; // Ensure it's a float
        $priceOFfTickets = $numberOfTickets * 15;
        $coupon = $_GET['coupon'] ?? "";
        if (isset($_GET['coupon'])) {
            echo "Coupon code applied: " . $coupon . "<br>";
            $priceOFfTickets *= 0.9; // Apply 10% discount
        } else {
            echo "No coupon code applied.<br>";
        }
        $snackChoice = $_GET['snackChoice'] ?? "";
        if ($snackChoice === 'popcorn') {
            $priceOFfTickets += 5;
        } elseif ($snackChoice === 'nachos') {
            $priceOFfTickets += 4;
        } elseif ($snackChoice === 'candy') {
            $priceOFfTickets += 3;
        }
        if ($customerName !== '') {
            echo "Hello, " . $customerName . "!<br>";
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get" action="">
        <label for="customerName">Enter your name:</label>
        <input type="text" id="customerName" name="customerName" required>
        <br>
        <label for="numberOfTickets">Enter number of tickets:</label>
        <input type="number" id="numberOfTickets" name="numberOfTickets" required>
        <br>
        <label for="coupon">Enter coupon code:</label>
        <input type="checkbox" id="coupon" name="coupon"> Apply 10% discount
        <br>
        <label for="snackChoice">Choose your snack:</label>
        <select id="snackChoice" name="snackChoice">
            <option value="popcorn">Popcorn</option>
            <option value="nachos">Nachos</option>
            <option value="candy">Candy</option>
            <option value="no snack">No Snack</option>
        </select>
        <br>
        <button type="submit">Submit</button>
    </form>
    <?php
        //order summery
        echo "<p>Order Summary:</p>";
        echo "<p>Number of tickets: " . $numberOfTickets . "</p>";
        echo "<p>Snack choice: " . $snackChoice . "</p>";
        echo "<p>Price: $" . number_format($priceOFfTickets, 2) . "</p>";
    ?>
</body>
</html>