<?php
require_once 'config.php';

$errors = [];
$guest_name = '';
$room_number = '';
$check_in = '';
$check_out = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guest_name = trim($_POST['guest_name']);
    $room_number = trim($_POST['room_number']);
    $check_in = trim($_POST['check_in']);
    $check_out = trim($_POST['check_out']);

    if ($guest_name == '' || strlen($guest_name) > 100) {
        $errors[] = 'Guest Name is required (maximum 100 characters).';
    }
    if ($room_number == '' || strlen($room_number) > 20) {
        $errors[] = 'Room Number is required (maximum 20 characters).';
    }
    $check_in_ok = false;
    $date = DateTime::createFromFormat('Y-m-d', $check_in);
    if ($date && $date->format('Y-m-d') == $check_in) {
        $check_in_ok = true;
    } else {
        $errors[] = 'Check-in must be a valid date (YYYY-MM-DD).';
    }
    $check_out_ok = false;
    $date = DateTime::createFromFormat('Y-m-d', $check_out);
    if ($date && $date->format('Y-m-d') == $check_out) {
        $check_out_ok = true;
    } else {
        $errors[] = 'Check-out must be a valid date (YYYY-MM-DD).';
    }

    // Check-out must be later than check-in (YYYY-MM-DD dates compare correctly as text)
    if ($check_in_ok && $check_out_ok && $check_out <= $check_in) {
        $errors[] = 'Check-out must be later than check-in.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('INSERT INTO bookings (guest_name, room_number, check_in, check_out) VALUES (:guest_name, :room_number, :check_in, :check_out)');
        $stmt->execute([':guest_name' => $guest_name, ':room_number' => $room_number, ':check_in' => $check_in, ':check_out' => $check_out]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Booking</h1>

    <?php if (count($errors) > 0) { ?>
        <ul>
            <?php foreach ($errors as $error) { ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <!-- novalidate lets PHP do the checking, so you can test invalid values -->
    <form method="post" action="create.php" novalidate>
        <p>
            <label>Guest Name:
                <input type="text" name="guest_name" maxlength="100" required value="<?php echo htmlspecialchars($guest_name, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Room Number:
                <input type="text" name="room_number" maxlength="20" required value="<?php echo htmlspecialchars($room_number, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Check-in:
                <input type="date" name="check_in" required value="<?php echo htmlspecialchars($check_in, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p>
            <label>Check-out:
                <input type="date" name="check_out" required value="<?php echo htmlspecialchars($check_out, ENT_QUOTES, 'UTF-8'); ?>">
            </label>
        </p>
        <p><button type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
