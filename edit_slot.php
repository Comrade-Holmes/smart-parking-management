<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Edit Slot';
$errors = [];

$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['slot_id']) ? (int) $_POST['slot_id'] : 0);

if ($id <= 0) {
    set_flash('error', 'Invalid slot selected.');
    header('Location: index.php');
    exit;
}

// ---------- Fetch existing record ----------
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

// ---------- Handle update ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_type       = $_POST['slot_type'] ?? '';
    $status          = $_POST['status'] ?? '';
    $vehicle_number  = trim($_POST['vehicle_number'] ?? '');
    $owner_name      = trim($_POST['owner_name'] ?? '');
    $contact_number  = trim($_POST['contact_number'] ?? '');

    // overwrite for redisplay on error
    $slot = array_merge($slot, compact('slot_type', 'status', 'vehicle_number', 'owner_name', 'contact_number'));

    // ---------- Validation ----------
    if (!validate_slot_type($slot_type)) {
        $errors[] = 'Please select a valid slot type.';
    }
    if (!in_array($status, ['Available', 'Occupied'], true)) {
        $errors[] = 'Please select a valid status.';
    }

    if ($status === 'Occupied') {
        if ($vehicle_number === '' || !validate_vehicle_number($vehicle_number)) {
            $errors[] = 'Vehicle number is required and must be 4-15 characters (letters/digits/space/hyphen).';
        }
        if ($owner_name === '' || !validate_owner_name($owner_name)) {
            $errors[] = 'Owner name is required and must contain letters only (2-50 chars).';
        }
        if ($contact_number === '' || !validate_phone($contact_number)) {
            $errors[] = 'Contact number is required and must be exactly 10 digits.';
        }
    }

    if (empty($errors)) {
        try {
            if ($status === 'Available') {
                // Clear vehicle details when marking as available
                $stmt = $conn->prepare(
                    "UPDATE parking_slots
                     SET slot_type = ?, status = ?, vehicle_number = NULL, owner_name = NULL,
                         contact_number = NULL, entry_time = NULL
                     WHERE slot_id = ?"
                );
                $stmt->bind_param('ssi', $slot_type, $status, $id);
            } else {
                $entry_time = $slot['entry_time'] ?: date('Y-m-d H:i:s');
                $stmt = $conn->prepare(
                    "UPDATE parking_slots
                     SET slot_type = ?, status = ?, vehicle_number = ?, owner_name = ?,
                         contact_number = ?, entry_time = ?
                     WHERE slot_id = ?"
                );
                $stmt->bind_param('ssssssi', $slot_type, $status, $vehicle_number, $owner_name, $contact_number, $entry_time, $id);
            }
            $stmt->execute();
            $stmt->close();

            set_flash('success', "Slot '{$slot['slot_number']}' updated successfully.");
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<h1>Edit Slot: <?php echo htmlspecialchars($slot['slot_number']); ?></h1>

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
    <form method="POST" action="edit_slot.php?id=<?php echo $id; ?>" novalidate>
        <input type="hidden" name="slot_id" value="<?php echo $id; ?>">

        <div class="form-group">
            <label>Slot Number</label>
            <input type="text" value="<?php echo htmlspecialchars($slot['slot_number']); ?>" disabled>
        </div>

        <div class="form-group">
            <label for="slot_type">Slot Type *</label>
            <select id="slot_type" name="slot_type" required>
                <?php foreach (['Car', 'Bike', 'Truck'] as $type): ?>
                    <option value="<?php echo $type; ?>" <?php echo $slot['slot_type'] === $type ? 'selected' : ''; ?>>
                        <?php echo $type; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status *</label>
            <select id="status" name="status" required onchange="toggleVehicleFields()">
                <?php foreach (['Available', 'Occupied'] as $st): ?>
                    <option value="<?php echo $st; ?>" <?php echo $slot['status'] === $st ? 'selected' : ''; ?>>
                        <?php echo $st; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="vehicle-fields">
            <div class="form-group">
                <label for="vehicle_number">Vehicle Number</label>
                <input type="text" id="vehicle_number" name="vehicle_number" maxlength="15"
                       placeholder="e.g. MH12AB1234"
                       value="<?php echo htmlspecialchars($slot['vehicle_number'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="owner_name">Owner Name</label>
                <input type="text" id="owner_name" name="owner_name" maxlength="50"
                       placeholder="e.g. Rahul Sharma"
                       value="<?php echo htmlspecialchars($slot['owner_name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" maxlength="10"
                       placeholder="10-digit mobile number"
                       value="<?php echo htmlspecialchars($slot['contact_number'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Update Slot</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
function toggleVehicleFields() {
    var status = document.getElementById('status').value;
    var fields = document.getElementById('vehicle-fields');
    fields.style.display = (status === 'Occupied') ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleVehicleFields);
</script>

<?php require_once 'includes/footer.php'; ?>
