<?php
    $myServices = array(
        array("netflix", "titanic"),
        array("disney", "stitch"),
        array("hulu", "the handmaid's tale")
    );
    $Student2 = [
        "name" => "Hayden",
        "id" => 699601,
        "grade" => "A"
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays in php</title>
</head>
<body>
    <h1>Arrays</h1>
    <h2>
        <?php
            echo $myServices[0][0] . " - " . $myServices[0][1];
            echo "<br>";
            echo $myServices[1][0] . " - " . $myServices[1][1];
            echo "<br>";
            echo $myServices[2][0] . " - " . $myServices[2][1];
        ?>
        <?php
            echo "<br>";
            var_dump($Student2);
            echo "<br>";
            print_r($Student2);
            echo "<br>";
            echo $Student2["name"];
            echo "<br>";
            echo $Student2["grade"];
            ?>
    </h2>
</body>
</html>