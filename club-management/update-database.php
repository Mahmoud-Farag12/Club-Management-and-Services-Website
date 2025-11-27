<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit();
}

global $connect;

// SQL to add playground_id column
$sql = "ALTER TABLE `activity_bookings` 
        ADD COLUMN `playground_id` int(11) NOT NULL AFTER `activity_id`,
        ADD KEY `playground_id` (`playground_id`),
        ADD CONSTRAINT `activity_bookings_ibfk_3` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE";

$success = true;
$message = '';

try {
    if (!mysqli_query($connect, $sql)) {
        throw new Exception("Error updating database: " . mysqli_error($connect));
    }
    $message = '<div class="alert alert-success">Database updated successfully! The playground_id column has been added to the activity_bookings table.</div>';
} catch (Exception $e) {
    $success = false;
    $message = '<div class="alert alert-danger">' . $e->getMessage() . '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h2>Update Database</h2>
                <?= $message ?>
                
                <?php if ($success): ?>
                    <div class="mt-3">
                        <a href="activities.php" class="btn btn-primary">Return to Activities</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html> 