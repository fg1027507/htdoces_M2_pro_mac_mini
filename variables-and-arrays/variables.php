<?php
$first_name="Hayden";
define("PI", 3.14);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>variables in php</title>
</head>
<body>
    <h1>Variables</h1>
    <h2>
        Hello
        <?php
        //This is a signle ling comment
        /*
        this is
        a multi-line
        comment
        */
         echo $first_name;
        ?> 
    </h2>
    <h2>
        <?php
        // Constant
        echo PI;
        ?>
    </h2>
    <h2>
        <?php
        // concatination
            $name = $first_name . " Gilbert";
            echo $name;
        ?>
    </h2>
    <h2>
        <?php
        echo "Hello again, $name";
        ?>
    </h2>
</body>
</html>