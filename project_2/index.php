<?php
    //superglobal variables $_get
    $message = "Not Subitted";
    $result = 0;
    if ($_GET) {
        $message = "Submitted";
        print_r($_GET);
        //  Reytieve data from the array
        $value1 = $_GET['testValue1'] ?? 0; // Use null coalescing operator to avoid undefined index notice 
        $value2 = $_GET['testValue2'] ?? 0; // Use null coalescing operator to avoid undefined index notice
        $value1 = floatval($value1); // Convert to float
        $value2 = floatval($value2); // Convert to float
        $result = $value1 + $value2;
        // ternary expression
        $message = isset($_GET['testCheckbox']) ? "Checkbox is checked" : "Checkbox is not checked";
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
    <?php echo $message; ?>
    <?php
    if ($_GET) {
        echo "$value1 and $value2";
        print("<h2> Result" . number_format($result, 2) . "</h2>");
    }
    ?>
    <form method="get">
        <input type="number" name="testValue1" step="any">
        <span>+</span>
        <input type="number" name="testValue2" step="any">

        <p>
            <label>
                <input
                    type="checkbox"
                    name="testCheckbox"
                    value="yes">
                Test checkbox
            </label>
        </p>

        <input type="submit" value="Submit">
    </form>
</body>

</html>