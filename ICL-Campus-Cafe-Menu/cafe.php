<?php
$customerType = "employee";
$mealPeriod = "dinner";

$menu = [
    "Burger" => 6.50,
    "Salad" => 5.75,
    "Pizza" => 4.50,
    "Soup" => 3.25
];
    if ( $customerType === "student" ) {
        $discountMessage = "As a student, you receive a 10% discount on all meals!";
    } else {
        $discountMessage = "Welcome! Enjoy our delicious meals.";
    }
    
    switch ($mealPeriod) {
        case "breakfast":
            $mealMessage = "<p>Breakfast is served until 10:30 AM.</p>";
            break;
        case "lunch":
            $mealMessage = "<p>Lunch is now being served.</p>";
            break;
        case "dinner":
            $mealMessage = "<p>Dinner begins at 5:00 PM </p>";
            break;
        default:
            $mealMessage = "<p>Sorry, we are closed at this time.</p>";
            break;
    }
    match ($customerType) {
        'student' => $discountRate = 0.10,
        'faculty' => $discountRate = 0.15,
        'guest' => $discountRate = 0.00,
        default => $discountRate = 0.00,
    };
    $discountPercent = $discountRate * 100;
    $menuTotal = 0;
    foreach ($menu as $item => $price) {
        $menuTotal += $price;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Cafe</title>
</head>
<body>
    <h1>Campus Cafe</h1>
    <table>
    <thead>
        <tr>
            <th>Menu Item</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($menu as $item => $price) {
            echo "<tr>";
            echo "<td>$item</td>";
            echo "<td>$" . number_format($price, 2) . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
    <?php
    echo "<p>$discountMessage</p>";
    echo "<p>$mealMessage</p>";
    echo "<p>Discount Rate: " . $discountPercent . "%</p>";
    echo "<p>Menu Total: $" . number_format($menuTotal, 2) . "</p>";
    ?>
</body>
</html>