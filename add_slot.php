<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Add Slot';
$errors = [];
$old = ['slot_number' => '', 'slot_type' => 'Car'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_number = $_POST['slot_number'] ?? '';
    $slot_type   = $_POST['slot_type'] ?? '';

    $old['slot_number'] = $slot_number;
    $old['slot_type']   = $slot_type;

    // ---------- Validation ----------
    if (trim($slot_number) === '') {
        $errors[] = 'Slot number is required.';
    } elseif (!validate_slot_number($slot_number)) {
        $errors[] = 'Slot number must be 1-10 letters/digits only (e.g. A1, B12).';
    }

    if (!validate_slot_type($slot_type)) {
        $errors[] = 'Please select a valid slot type.';
    }

    // ---------- Insert ----------
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO parking_slots (slot_number, slot_type, status) VALUES (?, ?, 'Available')");
            $stmt->bind_param('ss', $slot_number, $slot_type);
            $stmt->execute();
            $stmt->close();

            set_flash('success', "Slot '{$slot_number}' added successfully.");
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { // duplicate entry
                $errors[] = "Slot number '{$slot_number}' already exists. Please choose another.";
            } else {
                $errors[] = 'Database error: ' . $e->getMessage();
            }
        }
    }
}

require_once 'includes/header.php';
?>

<h1>Add New Parking Slot</h1>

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
    <form method="POST" action="add_slot.php" novalidate>
        <div class="form-group">
            <label for="slot_number">Slot Number *</label>
            <input type="text" id="slot_number" name="slot_number" maxlength="10"
                   placeholder="e.g. A7" value="<?php echo htmlspecialchars($old['slot_number']); ?>" required>
        </div>

        <div class="form-group">
            <label for="slot_type">Slot Type *</label>
            <select id="slot_type" name="slot_type" required>
                <?php foreach (['Car', 'Bike', 'Truck'] as $type): ?>
                    <option value="<?php echo $type; ?>" <?php echo $old['slot_type'] === $type ? 'selected' : ''; ?>>
                        <?php echo $type; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Save Slot</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
