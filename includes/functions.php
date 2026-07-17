<?php
/**
 * Helper functions: validation + flash messages
 */

// ---------- Flash messages ----------
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function display_flash() {
    if (!empty($_SESSION['flash'])) {
        $type = htmlspecialchars($_SESSION['flash']['type']);
        $msg  = htmlspecialchars($_SESSION['flash']['message']);
        echo "<div class='alert alert-{$type}'>{$msg}</div>";
        unset($_SESSION['flash']);
    }
}

// ---------- Validation ----------
function validate_slot_number($val) {
    return (bool) preg_match('/^[A-Za-z0-9]{1,10}$/', trim($val));
}

function validate_slot_type($val) {
    return in_array($val, ['Car', 'Bike', 'Truck'], true);
}

function validate_vehicle_number($val) {
    // e.g. MH12AB1234  (4-15 chars, letters/numbers/space/hyphen)
    return (bool) preg_match('/^[A-Za-z0-9\- ]{4,15}$/', trim($val));
}

function validate_owner_name($val) {
    return (bool) preg_match('/^[A-Za-z ]{2,50}$/', trim($val));
}

function validate_phone($val) {
    return (bool) preg_match('/^[0-9]{10}$/', trim($val));
}

function clean($conn, $val) {
    return $conn->real_escape_string(trim($val));
}
?>
