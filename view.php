<?php
require_once 'config.php';

// Read the ID from the link and make sure it is a positive integer
$id = 0;
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$record = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, guest_name, room_number, check_in, check_out FROM bookings WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Booking Details</h1>

    <?php if (!$record) { ?>
        <p>Record not found</p>
        <p><a href="index.php">Back</a></p>
    <?php } else { ?>
        <table>
            <tr><th>ID</th><td><?php echo htmlspecialchars($record['id'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Guest Name</th><td><?php echo htmlspecialchars($record['guest_name'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Room Number</th><td><?php echo htmlspecialchars($record['room_number'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Check-in</th><td><?php echo htmlspecialchars($record['check_in'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><th>Check-out</th><td><?php echo htmlspecialchars($record['check_out'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
        </table>

        <p><a href="index.php">Back</a></p>
    <?php } ?>
</body>
</html>
