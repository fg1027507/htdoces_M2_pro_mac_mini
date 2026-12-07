<?php
try {
    $inventory = new PDO(
        "mysql:host=localhost;dbname=cis239_parts;charset=utf8mb4",
        "root",
        ""
    );
    $inventory->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Database connection failed.");
}

// Write your PHP here. Name your prepared statement $statement.
$statement = $inventory->prepare("Select * from parts where part_number = :partnumber and version = :version");

$statement->execute([':partnumber' => $_GET["part_number"], ':version' => $_GET["version"]]);

$matches = $statement->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Replacement Parts Lookup</title>
</head>
<body>
    <h1>Replacement Parts Lookup</h1>
    <table>
        <thead>
            <tr>
                <th scope="col">Part Number</th>
                <th scope="col">Version</th>
                <th scope="col">Part Name</th>
                <th scope="col">In Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matches as $part): ?>
                <tr>
                    <td><?= htmlspecialchars($part['part_number']) ?></td>
                    <td><?= htmlspecialchars($part['version']) ?></td>
                    <td><?= htmlspecialchars($part['part_name']) ?></td>
                    <td><?= (int) $part['quantity'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>