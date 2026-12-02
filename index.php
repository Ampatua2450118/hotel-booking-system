<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT id, guest_name, room_number, check_in, check_out FROM bookings ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking Information System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotel Booking Information System</h1>

    <p><a class="btn" href="create.php">Add New</a></p>

    <?php if (count($records) == 0) { ?>
        <p>No records found.</p>
    <?php } else { ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Guest Name</th>
                <th>Room Number</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($records as $record) { ?>
            <tr>
                <td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['guest_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['room_number'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['check_in'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($record['check_out'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="view.php?id=<?php echo (int) $record['id']; ?>">View</a> |
                    <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>
