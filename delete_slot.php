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
    $stmt = $conn->prepare("SELECT slot_number FROM parking_slots WHERE slot_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $slot = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$slot) {
        set_flash('error', 'Slot not found.');
        header('Location: index.php');
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM parking_slots WHERE slot_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    set_flash('success', "Slot '{$slot['slot_number']}' deleted successfully.");
} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Database error: ' . $e->getMessage());
}

header('Location: index.php');
exit;
