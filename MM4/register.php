<?php
if ($_SERVER['REQUEST_METHOD']) {
$email = htmlspecialchars( $_GET['email']);
if ($email == "" or $email === null) {
    echo "Nothing was submitted.";
} elseif ($email == "sam@") {
    echo "sam@ is not a valid email address";
} else {
    echo "?Thank you. A confirmation will be sent to {$email}";
}
}