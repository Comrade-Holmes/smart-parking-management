<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['slot_id']) ? (int) $_POST['slot_id'] : 0;

if ($id <= 0) {
    set_flash('error', 'Invalid slot selected.');
    header('Location: index.php');
    exit;
}

try {
    $stmt = $conn->prepare(
        "UPDATE parking_slots
         SET status = 'Available', vehicle_number = NULL, owner_name = NULL,
             contact_number = NULL, entry_time = NULL
         WHERE slot_id = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        set_flash('success', 'Slot released successfully.');
    } else {
        set_flash('error', 'Slot not found or already available.');
    }
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Database error: ' . $e->getMessage());
}

header('Location: index.php');
exit;
