<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chapter 3</title>
</head>
<body>
    <?php
        //ternary page 76
        $age = 21;
        if ($age < 16) {
            $price = 5;
        } else {
            $price = 10;
        }

        //can be written as
        $price = ($age < 16) ? 5 : 10;
        echo $price, "<br>";
        
        //switch page 79
        $day ='Monday';
        switch ($day) {
            case 'Monday':
                echo 'Wash is Monday';
                break;
            case 'Tuesday':
                echo 'Iron on Tuesday';
                break;
            default:
                echo 'I am not doing any more laundry';
                break;
        }
        echo "<br>";

        //match page 80
        //match uses strict comparison (===), returns a value, and does not need break.
        $letterGrade = 'B';
        $message = match ($letterGrade) {
            'A' => 'Excellent work!',
            'B' => 'Good job!',
            'C' => 'Your making progress.',  
            'D' => 'More practice is needed.',
            'F' => 'Please meet with our instructor.',
            default => 'This is not a valid letter grade.',
        };
        echo $message, "<br>";

        //match can have multiple values
        $statusCode = 404;

        $message = match ($statusCode) {
            200, 201, 202 => 'The request was successful.',
            300, 301, 302 => 'The request has been redirected.',
            400, 401, 403, 404 => 'The request contains bad syntax or cannot be fulfilled.',
            500, 501, 502 => 'The server encountered an error.',
            default => 'Unknown status code.',
        };
        echo $message, "<br>";

        // For loop page 86
        for ($i = 1; $i <= 10; $i++) {
            echo $i, "<br>";
        }

        // foreach loop page 90
        $animals = ['Dog' => 'Bark', 'Cat' => 'Meow', 'Cow' => 'Moo'];
        foreach ($animals as $animal => $sound) {
            echo "$animal says $sound<br>";
        }
        // or page 92 value only
        foreach ($animals as $sound) {
            echo "$sound<br>";
        }
    ?>
</body>
</html>
