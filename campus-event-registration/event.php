<?php
define("MEAL_PRICE", 8.00);

$sessions = [
    "Opening Presentation" => "Room 101",
    "Web Development Workshop" => "Computer Lab",
    "Career Panel" => "Auditorium"
];

$attendeeName = "";
$attendeeType = "student";
$registrations = 1;
$eventDay = "Friday";
$mealTicket = "No";
$pricePerRegistration = 0;
$scheduleMessage = "";
$mealCost = 0;
$subtotal = 0;
$total = 0;

if ($_GET) {
    $attendeeName = $_GET["attendeeName"] ?? "";
    $attendeeType = $_GET["attendeeType"] ?? "student";
    $registrations = (int) ($_GET["registrations"] ?? 1);
    $eventDay = $_GET["eventDay"] ?? "Friday";
    $mealTicket = isset($_GET["mealTicket"]) ? "Yes" : "No";

    $pricePerRegistration = match ($attendeeType) {
        "student" => 10.00,
        "employee" => 15.00,
        "guest" => 20.00,
        default => 20.00
    };

    switch ($eventDay) {
        case "Friday":
            $scheduleMessage = "Friday check-in begins at 4:00 PM.";
            break;

        case "Saturday":
            $scheduleMessage = "Saturday sessions begin at 9:00 AM.";
            break;

        case "Sunday":
            $scheduleMessage = "Sunday sessions begin at 10:00 AM.";
            break;

        default:
            $scheduleMessage = "Please select a valid event day.";
            break;
    }

    $mealCost = isset($_GET["mealTicket"])
        ? MEAL_PRICE * $registrations
        : 0;

    $subtotal = $pricePerRegistration * $registrations;
    $total = $subtotal + $mealCost;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
</head>
<body>
    <h1>Event Registration</h1>
    <form method="get">
        <label for="attendeeName">Attendee's Name:</label>
        <input type="text" name="attendeeName" id="attendeeName" required>
        <br><br>
        <label for="attendeeType">Attendee Type:</label>
        <select name="attendeeType" id="attendeeType">
            <option value="student">Student</option>
            <option value="employee">Employee</option>
            <option value="guest">Guest</option>
        </select>
        <br><br>
        <label for="registrations">Number of Registrations:</label>
        <input type="number" id="registrations" name="registrations"
               min="1" step="1" value="1" required>
        <br><br>
        <label for="eventDay">Event Day:</label>
        <select name="eventDay" id="eventDay">
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
            <option value="Sunday">Sunday</option>
        </select>
        <br><br>
        <label for="mealTicket">Add a meal ticket for each registration:</label>
        <input type="checkbox" name="mealTicket"
               id="mealTicket" value="1">
        <br><br>
        <button type="submit">Register</button>
    </form>

    <?php
    if ($_GET) {
        echo "<h2>Registration Summary</h2>";
        echo "<p>Attendee's Name: " . htmlspecialchars($attendeeName) . "</p>";
        echo "<p>Attendee Type: " . htmlspecialchars($attendeeType) . "</p>";
        echo "<p>Number of Registrations: $registrations</p>";
        echo "<p>Event Day: " . htmlspecialchars($eventDay) . "</p>";
        echo "<p>Schedule: $scheduleMessage</p>";
        echo "<p>Meal Ticket: $mealTicket</p>";
        echo "<p>Price per Registration: $" . number_format($pricePerRegistration, 2) . "</p>";
        echo "<p>Subtotal: $" . number_format($subtotal, 2) . "</p>";
        echo "<p>Meal Cost: $" . number_format($mealCost, 2) . "</p>";
        echo "<p>Total: $" . number_format($total, 2) . "</p>";
    } else {
        echo "<p>Complete the form to register.</p>";
    }
    ?>

    <h2>Event Sessions</h2>

    <table>
        <thead>
            <tr>
                <th>Session</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($sessions as $session => $location) {
                echo "<tr>";
                echo "<td>$session</td>";
                echo "<td>$location</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>