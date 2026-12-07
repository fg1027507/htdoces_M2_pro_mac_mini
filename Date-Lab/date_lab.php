<!DOCTYPE html>
<html>
<head>
    <title>Date Lab</title>
</head>
<body>
<h1>Date Lab</h1>

<?php
// time() gets the current timestamp. date() makes it readable.
function showNow()
{
    $now = time();

    echo "<h2>Current Date and Time</h2>";
    echo "Timestamp: " . $now . "<br>";
    echo "Date and time: " . date("m/d/Y g:i:s A T", $now) . "<br><br>";
}

// strtotime() changes a date string into a timestamp.
function showStringDate($str)
{
    $timestamp = strtotime($str);

    echo "<h2>Date from a String</h2>";
    echo "String: " . $str . "<br>";
    echo "Timestamp: " . $timestamp . "<br>";
    echo "Date and time: " . date("m/d/Y g:i:s A T", $timestamp) . "<br><br>";
}

// mktime() creates a timestamp for July 4, 2026 at 9 AM.
// The order is hour, minute, second, month, day, year.
function showFourthOfJuly()
{
    $julyFourth = mktime(9, 0, 0, 7, 4, 2026);

    echo "<h2>Fourth of July</h2>";
    echo "Timestamp: " . $julyFourth . "<br>";
    echo "Date and time: " . date("m/d/Y g:i:s A T", $julyFourth) . "<br><br>";
}

// Change 30 days into seconds, then add them to the current timestamp.
function addThirtyDaysBySeconds()
{
    $today = time();
    $seconds = 30 * 24 * 60 * 60;
    $newDate = $today + $seconds;

    echo "<h2>Adding 30 Days</h2>";
    echo "Seconds added: " . $seconds . "<br>";
    echo "Timestamp: " . $newDate . "<br>";
    echo "Date and time: " . date("m/d/Y g:i:s A T", $newDate) . "<br><br>";
}

// strtotime() can use '+1 year' to find the date one year from today.
function addOneYearRelative()
{
    $newDate = strtotime("+1 year");

    echo "<h2>Adding One Year</h2>";
    echo "Timestamp: " . $newDate . "<br>";
    echo "Date and time: " . date("m/d/Y g:i:s A T", $newDate) . "<br><br>";
}

// Show the time, change the timezone, and show the time again.
function showCentralTime()
{
    $now = time();

    echo "<h2>Central Time</h2>";
    echo "Timestamp: " . $now . "<br>";
    echo "Before: " . date("m/d/Y g:i:s A T", $now) . "<br>";

    date_default_timezone_set("America/Chicago");

    echo "After: " . date("m/d/Y g:i:s A T", $now) . "<br>";
    echo "We set the timezone so PHP shows the correct local time.<br>";
}

// Run the functions in order.
showNow();
showStringDate("next Friday");
showStringDate("2025-12-25");
showFourthOfJuly();
addThirtyDaysBySeconds();
addOneYearRelative();
showCentralTime();
?>

</body>
</html>
