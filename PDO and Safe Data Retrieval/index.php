<?php
$severname = "localhost";
$username = "root";
$password = "";
$dbname = "cis239_farm";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection successful";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
$sql = "Select animal_id, animal, quote from farm_animals where animal_id = 5";

$result = $conn->query($sql);
$row = $result->fetch(PDO::FETCH_ASSOC);
echo "The " . $row["animal"] . " says " . $row["quote"];
$conn->close();
?>