<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? $page_title . ' | Smart Parking' : 'Smart Parking Slot Management'; ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="nav-content">
        <a href="index.php" class="brand">&#128663; Smart Parking</a>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="add_slot.php">+ Add Slot</a>
        </nav>
    </div>
</header>

<main class="container">
    <?php display_flash(); ?>
