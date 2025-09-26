<!-- admin.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Support Tickets</title>
    <link rel="stylesheet" href="style.css"> <!-- ✅ Use the same CSS -->
</head>
<body>

<h2>All Support Tickets</h2>

<?php
include 'config.php';

$result = $conn->query("SELECT * FROM tickets ORDER BY id DESC");

echo "<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Issue</th>
    <th>Status</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['issue']}</td>
        <td><span class='status {$row['status']}'>{$row['status']}</span></td>
    </tr>";
}

echo "</table>";
?>

</body>
</html>
