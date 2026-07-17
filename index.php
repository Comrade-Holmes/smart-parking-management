<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Dashboard';

// ---------- Search & Filter (Read with conditions) ----------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

$sql = "SELECT * FROM parking_slots WHERE 1=1";
$params = [];
$types  = '';

if ($search !== '') {
    $sql .= " AND (slot_number LIKE ? OR vehicle_number LIKE ? OR owner_name LIKE ?)";
    $like = "%{$search}%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}

if ($filter_status !== '' && in_array($filter_status, ['Available', 'Occupied'], true)) {
    $sql .= " AND status = ?";
    $params[] = $filter_status;
    $types .= 's';
}

$sql .= " ORDER BY slot_number ASC";

$slots = [];
try {
    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $slots[] = $row;
    }
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    set_flash('error', 'Failed to fetch parking slots: ' . $e->getMessage());
}

// ---------- Stats ----------
$total = count($slots);
try {
    $countRes = $conn->query("SELECT status, COUNT(*) AS cnt FROM parking_slots GROUP BY status");
    $stats = ['Available' => 0, 'Occupied' => 0];
    while ($r = $countRes->fetch_assoc()) {
        $stats[$r['status']] = (int) $r['cnt'];
    }
    $grandTotal = $stats['Available'] + $stats['Occupied'];
} catch (mysqli_sql_exception $e) {
    $stats = ['Available' => 0, 'Occupied' => 0];
    $grandTotal = 0;
}

require_once 'includes/header.php';
?>

<h1>Parking Dashboard</h1>

<section class="stats-grid">
    <div class="stat-card total">
        <span class="stat-number"><?php echo $grandTotal; ?></span>
        <span class="stat-label">Total Slots</span>
    </div>
    <div class="stat-card available">
        <span class="stat-number"><?php echo $stats['Available']; ?></span>
        <span class="stat-label">Available</span>
    </div>
    <div class="stat-card occupied">
        <span class="stat-number"><?php echo $stats['Occupied']; ?></span>
        <span class="stat-label">Occupied</span>
    </div>
</section>

<section class="toolbar">
    <form method="GET" action="index.php" class="search-form">
        <input type="text" name="search" placeholder="Search by slot / vehicle no. / owner"
               value="<?php echo htmlspecialchars($search); ?>">
        <select name="status">
            <option value="">All Status</option>
            <option value="Available" <?php echo $filter_status === 'Available' ? 'selected' : ''; ?>>Available</option>
            <option value="Occupied" <?php echo $filter_status === 'Occupied' ? 'selected' : ''; ?>>Occupied</option>
        </select>
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </form>
    <a href="add_slot.php" class="btn btn-success">+ Add New Slot</a>
</section>

<section class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Slot No.</th>
                <th>Type</th>
                <th>Status</th>
                <th>Vehicle No.</th>
                <th>Owner</th>
                <th>Contact</th>
                <th>Entry Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($slots)): ?>
            <tr>
                <td colspan="8" class="empty-row">No parking slots found.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($slots as $slot): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($slot['slot_number']); ?></strong></td>
                    <td><?php echo htmlspecialchars($slot['slot_type']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo strtolower($slot['status']); ?>">
                            <?php echo htmlspecialchars($slot['status']); ?>
                        </span>
                    </td>
                    <td><?php echo $slot['vehicle_number'] ? htmlspecialchars($slot['vehicle_number']) : '&mdash;'; ?></td>
                    <td><?php echo $slot['owner_name'] ? htmlspecialchars($slot['owner_name']) : '&mdash;'; ?></td>
                    <td><?php echo $slot['contact_number'] ? htmlspecialchars($slot['contact_number']) : '&mdash;'; ?></td>
                    <td><?php echo $slot['entry_time'] ? htmlspecialchars($slot['entry_time']) : '&mdash;'; ?></td>
                    <td class="actions">
                        <?php if ($slot['status'] === 'Available'): ?>
                            <a href="book_slot.php?id=<?php echo $slot['slot_id']; ?>" class="btn btn-sm btn-book">Book</a>
                        <?php else: ?>
                            <form method="POST" action="release_slot.php" class="inline-form"
                                  onsubmit="return confirm('Release this slot?');">
                                <input type="hidden" name="slot_id" value="<?php echo $slot['slot_id']; ?>">
                                <button type="submit" class="btn btn-sm btn-release">Release</button>
                            </form>
                        <?php endif; ?>
                        <a href="edit_slot.php?id=<?php echo $slot['slot_id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                        <form method="POST" action="delete_slot.php" class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete slot <?php echo htmlspecialchars($slot['slot_number']); ?>? This cannot be undone.');">
                            <input type="hidden" name="slot_id" value="<?php echo $slot['slot_id']; ?>">
                            <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once 'includes/footer.php'; ?>
