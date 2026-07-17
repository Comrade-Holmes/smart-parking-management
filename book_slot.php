<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Book Slot';
$errors = [];

$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['slot_id']) ? (int) $_POST['slot_id'] : 0);

if ($id <= 0) {
    set_flash('error', 'Invalid slot selected.');
    header('Location: index.php');
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM parking_slots WHERE slot_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $slot = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Database error: ' . $e->getMessage());
    header('Location: index.php');
    exit;
}

if (!$slot) {
    set_flash('error', 'Parking slot not found.');
    header('Location: index.php');
    exit;
}

if ($slot['status'] === 'Occupied') {
    set_flash('error', "Slot '{$slot['slot_number']}' is already occupied.");
    header('Location: index.php');
    exit;
}

$old = ['vehicle_number' => '', 'owner_name' => '', 'contact_number' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_number = trim($_POST['vehicle_number'] ?? '');
    $owner_name     = trim($_POST['owner_name'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $old = compact('vehicle_number', 'owner_name', 'contact_number');

    if (!validate_vehicle_number($vehicle_number)) {
        $errors[] = 'Vehicle number must be 4-15 characters (letters/digits/space/hyphen).';
    }
    if (!validate_owner_name($owner_name)) {
        $errors[] = 'Owner name must contain letters only (2-50 characters).';
    }
    if (!validate_phone($contact_number)) {
        $errors[] = 'Contact number must be exactly 10 digits.';
    }

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare(
                "UPDATE parking_slots
                 SET status = 'Occupied', vehicle_number = ?, owner_name = ?, contact_number = ?, entry_time = NOW()
                 WHERE slot_id = ?"
            );
            $stmt->bind_param('sssi', $vehicle_number, $owner_name, $contact_number, $id);
            $stmt->execute();
            $stmt->close();

            set_flash('success', "Slot '{$slot['slot_number']}' booked successfully for {$vehicle_number}.");
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<h1>Book Slot: <?php echo htmlspecialchars($slot['slot_number']); ?> (<?php echo htmlspecialchars($slot['slot_type']); ?>)</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?php echo htmlspecialchars($err); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="book_slot.php?id=<?php echo $id; ?>" novalidate>
        <div class="form-group">
            <label for="vehicle_number">Vehicle Number *</label>
            <input type="text" id="vehicle_number" name="vehicle_number" maxlength="15"
                   placeholder="e.g. MH12AB1234" value="<?php echo htmlspecialchars($old['vehicle_number']); ?>" required>
        </div>

        <div class="form-group">
            <label for="owner_name">Owner Name *</label>
            <input type="text" id="owner_name" name="owner_name" maxlength="50"
                   placeholder="e.g. Rahul Sharma" value="<?php echo htmlspecialchars($old['owner_name']); ?>" required>
        </div>

        <div class="form-group">
            <label for="contact_number">Contact Number *</label>
            <input type="text" id="contact_number" name="contact_number" maxlength="10"
                   placeholder="10-digit mobile number" value="<?php echo htmlspecialchars($old['contact_number']); ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-book">Confirm Booking</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
