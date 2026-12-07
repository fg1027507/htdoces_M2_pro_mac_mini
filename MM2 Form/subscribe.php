<?php
// Code to determine whether the form has been submitted
if ($_SERVER){
// Code to obtain the data from the form
$email = htmlspecialchars($_POST['email']);
// Code if nothing was entered (empty string)
if (filter_var($email, FILTER_VALIDATE_EMAIL)){
    $message = "Thank you. Garden updates will be sent to " . $email;
} else {
    $message = $email . " is not a valid email address.";
}
// Code to check if the data is valid (the use of a filter is expected)

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Garden Newsletter Signup</title>
</head>
<body>
    <h1>Garden Newsletter Signup</h1>

    <?php echo $message ;// Code to display the message safely ?>

    <form method="POST">
        <label for="email">Email address:</label>
        <input type="text" name="email">
        <button type="submit">Subscribe</button>
    </form>
</body>
</html>