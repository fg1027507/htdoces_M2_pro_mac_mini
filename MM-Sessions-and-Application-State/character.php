<?php
// Set $message for the page here.
session_start();
if (!isset($_SESSION['name']) || $_SESSION['name'] == null) {
    $message = "No character name saved.";
}
else {
    $message = "Your character is " . $_SESSION['name'] . ".";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Character</title>
</head>
<body>
    <h1>Your Character</h1>
    <p><?php echo $message; ?></p>
</body>
</html>